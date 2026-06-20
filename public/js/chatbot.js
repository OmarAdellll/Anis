const chatBody = document.querySelector(".chat-body");
const messageInput = document.querySelector(".message-input");
const sendMessageButton = document.querySelector("#send-message");

let userMessage = "";
const initialInputHeight = messageInput.scrollHeight;

const API_URL = "http://127.0.0.1:5000/chat"; 

function createMessageElement(htmlContent, ...classes) {
    const div = document.createElement("div");
    div.classList.add("message", ...classes);
    div.innerHTML = htmlContent;
    return div;
}

function scrollToBottom() {
    chatBody.scrollTop = chatBody.scrollHeight;
}

async function generateBotResponse(incomingMessageDiv) {
    try {
        const response = await fetch(API_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ message: userMessage }) 
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || "API Error");
        }

        const botReply = data.reply || "مفيش رد من البوت 😅";

        let htmlReply;
        if (typeof marked !== "undefined") {
            htmlReply = marked.parse(botReply);
        } else {
            htmlReply = botReply;
        }

        incomingMessageDiv.querySelector(".message-text").innerHTML = htmlReply;

    } catch (error) {
        console.error("Error:", error);
        incomingMessageDiv.querySelector(".message-text").textContent = "حصل مشكلة 😢 تأكدي أن سيرفر البايثون يعمل.";
    } finally {
        incomingMessageDiv.classList.remove("thinking");
        scrollToBottom();
    }
}

function handleOutgoingMessage(e) {
    if(e) e.preventDefault();

    const msg = messageInput.value.trim();
    if (!msg) return;

    userMessage = msg;
    messageInput.value = "";
    messageInput.style.height = `${initialInputHeight}px`; // إعادة ضبط الحجم

    const userMsgDiv = createMessageElement(
        `<div class="message-text">${userMessage}</div>`,
        "user-message"
    );
    chatBody.appendChild(userMsgDiv);

    const thinkingHtml = `
        <div class="message-text">
            <div class="thinking-indicator">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>`;

    const botThinkingDiv = createMessageElement(thinkingHtml, "bot-message", "thinking");
    chatBody.appendChild(botThinkingDiv);
    scrollToBottom();

    generateBotResponse(botThinkingDiv);
}

sendMessageButton.addEventListener("click", handleOutgoingMessage);

messageInput.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault();
        handleOutgoingMessage(e);
    }
});

const chatbotToggler = document.getElementById("chatbot-toggler");
if (chatbotToggler) {
    chatbotToggler.addEventListener("click", () => {
        document.body.classList.toggle("show-chatbot");
    });
}

messageInput.addEventListener("input", () => {
    messageInput.style.height = `${initialInputHeight}px`;
    messageInput.style.height = `${messageInput.scrollHeight}px`;
});