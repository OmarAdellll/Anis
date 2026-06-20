@if (Auth::guard('web')->check() && !Auth::user()->isAdmin())
    @php
        $globalChatbotSession = \App\Models\ChatbotSession::where('user_id', Auth::id())->first();
        $globalChatHistory    = $globalChatbotSession ? ($globalChatbotSession->messages ?? []) : [];
    @endphp

    {{-- Chatbot assets (CSS, fonts, marked.js) --}}
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

    <div class="anis-chatbot-scope">
        <button id="chatbot-toggler">
            <span class="material-symbols-rounded chat-icon">chat_bubble</span>
            <span class="material-symbols-rounded close-icon">close</span>
        </button>

        <div class="chatbot-popup">
            <div class="chat-header">
                <div class="header-info">
                    <svg class="chatbot-logo" xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1024 1024">
                        <path d="M738.3 287.6H285.7c-59 0-106.8 47.8-106.8 106.8v303.1c0 59 47.8 106.8 106.8 106.8h81.5v111.1c0 .7.8 1.1 1.4.7l166.9-110.6 41.8-.8h117.4l43.6-.4c59 0 106.8-47.8 106.8-106.8V394.5c0-59-47.8-106.9-106.8-106.9zM351.7 448.2c0-29.5 23.9-53.5 53.5-53.5s53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5-53.5-23.9-53.5-53.5zm157.9 267.1c-67.8 0-123.8-47.5-132.3-109h264.6c-8.6 61.5-64.5 109-132.3 109zm110-213.7c-29.5 0-53.5-23.9-53.5-53.5s23.9-53.5 53.5-53.5 53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5z"></path>
                    </svg>
                    <h2 class="logo-text">Anis Chatbot</h2>
                </div>
                <div class="chat-header-buttons">
                    <button class="material-symbols-rounded" id="clear-chat" title="Clear chat">delete</button>
                    <button class="material-symbols-rounded" id="close-chatbot" title="Close">keyboard_arrow_down</button>
                </div>
            </div>

            <div class="chat-body">
                @if (empty($globalChatHistory))
                    <div class="message bot-message">
                        <div class="message-text">Hey there 🖐️ <br /> How can I help you today?</div>
                    </div>
                @else
                    @foreach ($globalChatHistory as $msg)
                        @if ($msg['role'] === 'user')
                            <div class="message user-message">
                                <div class="message-text">{{ $msg['content'] }}</div>
                            </div>
                        @else
                            <div class="message bot-message">
                                <div class="message-text">{!! nl2br(e($msg['content'])) !!}</div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <div class="chat-footer">
                <form action="#" class="chat-form" onsubmit="return false;">
                    <textarea placeholder="Message..." class="message-input" required></textarea>
                    <div class="chat-controls">
                        <button type="submit" id="send-message" class="material-symbols-rounded">arrow_upward</button>
                    </div>
                </form>
            </div>
        </div>
    </div>{{-- /.anis-chatbot-scope --}}

    <script>
        // Guard so the script never runs twice on the same page
        (function () {
            if (window.__anisChatbotInit) return;
            window.__anisChatbotInit = true;

            const scope = document.querySelector(".anis-chatbot-scope");
            if (!scope) return;

            const chatBody          = scope.querySelector(".chat-body");
            const messageInput      = scope.querySelector(".message-input");
            const sendMessageButton = scope.querySelector("#send-message");
            const chatbotToggler    = scope.querySelector("#chatbot-toggler");
            const closeChatbot      = scope.querySelector("#close-chatbot");
            const clearChatBtn      = scope.querySelector("#clear-chat");

            // Abort gracefully if any required piece is missing
            if (!chatBody || !messageInput || !sendMessageButton || !chatbotToggler) {
                console.warn("Anis chatbot: required elements missing, skipping init");
                return;
            }

            // CSRF token may be missing on some pages — handle gracefully
            const csrfMeta  = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.content : "";

            const CHAT_URL  = "{{ route('chatbot.send') }}";
            const CLEAR_URL = "{{ route('chatbot.clear') }}";
            const initialInputHeight = messageInput.scrollHeight || 47;

            // ── Toggle handlers — attached FIRST so opening always works ─────
            chatbotToggler.addEventListener("click", function () {
                document.body.classList.toggle("show-chatbot");
            });
            if (closeChatbot) {
                closeChatbot.addEventListener("click", function () {
                    document.body.classList.remove("show-chatbot");
                });
            }

            // ── Helpers ──────────────────────────────────────────────────────
            function createMessageElement(htmlContent, ...classes) {
                const div = document.createElement("div");
                div.classList.add("message", ...classes);
                div.innerHTML = htmlContent;
                return div;
            }
            function scrollToBottom() {
                chatBody.scrollTop = chatBody.scrollHeight;
            }

            async function generateBotResponse(incomingMessageDiv, userMessage) {
                try {
                    const response = await fetch(CHAT_URL, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                            "Accept": "application/json"
                        },
                        body: JSON.stringify({ message: userMessage })
                    });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.error || "API Error");

                    const botReply = data.reply || "مفيش رد من البوت 😅";
                    const htmlReply = (typeof marked !== "undefined") ? marked.parse(botReply) : botReply;
                    incomingMessageDiv.querySelector(".message-text").innerHTML = htmlReply;
                } catch (error) {
                    console.error("Chatbot error:", error);
                    incomingMessageDiv.querySelector(".message-text").textContent =
                        "حصل مشكلة 😢 تأكد أن السيرفر يعمل.";
                } finally {
                    incomingMessageDiv.classList.remove("thinking");
                    scrollToBottom();
                }
            }

            function handleOutgoingMessage(e) {
                if (e) e.preventDefault();
                const msg = messageInput.value.trim();
                if (!msg) return;

                messageInput.value = "";
                messageInput.style.height = initialInputHeight + "px";

                const userMsgDiv = createMessageElement('<div class="message-text"></div>', "user-message");
                userMsgDiv.querySelector(".message-text").textContent = msg;
                chatBody.appendChild(userMsgDiv);

                const thinkingHtml =
                    '<div class="message-text">' +
                        '<div class="thinking-indicator">' +
                            '<div class="dot"></div><div class="dot"></div><div class="dot"></div>' +
                        '</div>' +
                    '</div>';
                const botThinkingDiv = createMessageElement(thinkingHtml, "bot-message", "thinking");
                chatBody.appendChild(botThinkingDiv);
                scrollToBottom();

                generateBotResponse(botThinkingDiv, msg);
            }

            sendMessageButton.addEventListener("click", handleOutgoingMessage);

            messageInput.addEventListener("keydown", function (e) {
                if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault();
                    handleOutgoingMessage(e);
                }
            });

            messageInput.addEventListener("input", function () {
                messageInput.style.height = initialInputHeight + "px";
                messageInput.style.height = messageInput.scrollHeight + "px";
            });

            if (clearChatBtn) {
                clearChatBtn.addEventListener("click", async function () {
                    if (!confirm("Are you sure you want to clear your chat history?")) return;
                    try {
                        const response = await fetch(CLEAR_URL, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": csrfToken,
                                "Accept": "application/json"
                            }
                        });
                        if (response.ok) {
                            chatBody.innerHTML =
                                '<div class="message bot-message">' +
                                    '<div class="message-text">Hey there 🖐️ <br> How can I help you today?</div>' +
                                '</div>';
                        } else {
                            alert("Could not clear chat. Try again.");
                        }
                    } catch (err) {
                        console.error("Clear error:", err);
                        alert("Error clearing chat.");
                    }
                });
            }

            scrollToBottom();
        })();
    </script>
@endif