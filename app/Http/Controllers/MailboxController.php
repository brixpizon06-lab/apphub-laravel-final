<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MailboxController extends Controller
{
    public function dashboard(): View|RedirectResponse
    {
        if (! session()->has('auth_user')) {
            return redirect()->route('home')->with('status', 'Please log in before opening the dashboard.');
        }

        return view('dashboard', [
            'user' => session('auth_user'),
            'inbox' => $this->inboxMessages(),
            'sent' => session('sent_mail', []),
        ]);
    }

    public function index(Request $request): View|RedirectResponse
    {
        if (! session()->has('auth_user')) {
            return redirect()->route('home')->with('status', 'Please log in before opening the mailbox.');
        }

        $box = $request->query('box', 'inbox');
        $messages = $box === 'sent' ? session('sent_mail', []) : $this->inboxMessages();

        return view('mailbox.index', [
            'user' => session('auth_user'),
            'box' => $box,
            'messages' => $messages,
            'inboxCount' => count($this->inboxMessages()),
            'sentCount' => count(session('sent_mail', [])),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        if (! session()->has('auth_user')) {
            return redirect()->route('home')->with('status', 'Please log in before sending mail.');
        }

        $validated = $request->validate([
            'to' => ['required', 'email', 'max:120'],
            'subject' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $sent = session('sent_mail', []);

        array_unshift($sent, [
            'title' => $validated['subject'],
            'from' => session('auth_user.email', 'me@apphub.test'),
            'to' => $validated['to'],
            'body' => $validated['body'],
            'date' => now()->format('M d, Y h:i A'),
        ]);

        session(['sent_mail' => $sent]);

        return redirect()
            ->route('mailbox', ['box' => 'sent'])
            ->with('status', 'Message sent and saved to Sent Mail.');
    }

    private function inboxMessages(): array
    {
        return [
            [
                'title' => 'Welcome to App Hub Mail',
                'from' => 'App Hub Team',
                'body' => 'Your secure mailbox is ready. You can receive account updates, OTP notices, and workspace messages here.',
                'date' => 'Today, 9:20 AM',
            ],
            [
                'title' => 'OTP Verification Successful',
                'from' => 'Security Center',
                'body' => 'Your account verification was completed successfully. This helps protect mailbox and chatbot access.',
                'date' => 'Today, 9:12 AM',
            ],
            [
                'title' => 'Project Workspace Invitation',
                'from' => 'Douglas Hill',
                'body' => 'You have been added to a project workspace. Open your dashboard to review tools, messages, and AI assistance.',
                'date' => 'Yesterday, 4:45 PM',
            ],
        ];
    }
}
