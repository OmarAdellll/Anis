<?php

namespace App\Http\Controllers;

use App\Models\ChatbotSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * The system prompt for the Anis chatbot (Arabic).
     */
    private const SYSTEM_PROMPT = "أنت أنيس، مساعد ودّي على الموقع. تحب الحديث عن الحيوانات الأليفة مثل الكلاب والقطط والطيور والأسماك. جاوب دائمًا عن أي سؤال يخص الحيوانات بالعربي بطريقة ودّيّة ومفيدة.";

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $userId      = Auth::id();
        $userMessage = $request->input('message');

        // Load existing history for this user
        $session  = ChatbotSession::firstOrNew(['user_id' => $userId]);
        $messages = $session->messages ?? [];

        // Build the conversation to send to HuggingFace:
        // system prompt + last 10 messages + new user message
        $conversation = [
            ['role' => 'system', 'content' => self::SYSTEM_PROMPT],
        ];

        $recentHistory = array_slice($messages, -10);
        foreach ($recentHistory as $m) {
            $conversation[] = [
                'role'    => $m['role']    ?? 'user',
                'content' => $m['content'] ?? '',
            ];
        }

        $conversation[] = [
            'role'    => 'user',
            'content' => $userMessage,
        ];

        // Call HuggingFace router (OpenAI-compatible endpoint)
        try {
            $token = config('services.huggingface.token');
            $model = config('services.huggingface.model', 'meta-llama/Meta-Llama-3-8B-Instruct');

            if (empty($token)) {
                Log::error('HuggingFace token is missing in .env (HF_TOKEN)');
                return response()->json([
                    'error' => 'Chatbot is not configured. Please contact admin.',
                ], 500);
            }

            $response = Http::withToken($token)
                ->timeout(60)
                ->post('https://router.huggingface.co/v1/chat/completions', [
                    'model'      => $model,
                    'messages'   => $conversation,
                    'max_tokens' => 1000,
                ]);

            if (! $response->successful()) {
                Log::error('HuggingFace API error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return response()->json([
                    'error' => 'Chatbot service unavailable. Please try again.',
                ], 502);
            }

            $botReply = $response->json('choices.0.message.content') ?? 'مفيش رد من البوت 😅';
        } catch (\Throwable $e) {
            Log::error('Chatbot connection failed: ' . $e->getMessage());
            return response()->json([
                'error' => 'Could not reach the chatbot service.',
            ], 502);
        }

        // Save the new exchange to history
        $messages[] = [
            'role'      => 'user',
            'content'   => $userMessage,
            'timestamp' => now()->toIso8601String(),
        ];
        $messages[] = [
            'role'      => 'assistant',
            'content'   => $botReply,
            'timestamp' => now()->toIso8601String(),
        ];

        $session->messages = $messages;
        $session->save();

        return response()->json([
            'reply' => $botReply,
        ]);
    }

    public function clear()
    {
        ChatbotSession::where('user_id', Auth::id())->delete();
        return response()->json(['status' => 'cleared']);
    }
}