<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatbotController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (! session()->has('auth_user')) {
            return redirect()->route('home')->with('status', 'Please log in before opening the AI chatbot.');
        }

        return view('chatbot.index', [
            'user' => session('auth_user'),
        ]);
    }

    public function reply(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $message = strtolower($validated['message']);

        $reply = match (true) {
            str_contains($message, 'otp') => 'OTP verification confirms that the user owns the selected phone number or email before opening protected tools.',
            str_contains($message, 'mail') || str_contains($message, 'email') => 'Your mailbox keeps account updates, security notices, and composed messages in one organized workspace.',
            str_contains($message, 'compose') => 'For a clear email, use a short subject, a direct message, and a polite closing.',
            str_contains($message, 'dashboard') => 'The dashboard summarizes verification status, mailbox activity, and quick access to the AI assistant.',
            str_contains($message, 'hci') => 'This interface applies clear feedback, consistency, error prevention, and simple navigation to improve usability.',
            default => 'I can help with OTP guidance, mailbox summaries, email drafting, dashboard navigation, and HCI explanations.',
        };

        return response()->json(['reply' => $reply]);
    }
}
