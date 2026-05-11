@extends('layouts.app', ['title' => 'AI Chatbot'])

@section('content')
<main class="app-layout">
    @include('partials.sidebar', ['active' => 'chatbot'])

    <section class="workspace chat-workspace">
        <header class="page-header">
            <div>
                <p class="eyebrow">AI assistant</p>
                <h1>Ask App Hub</h1>
                <p class="muted">Interactive chatbot for OTP, mailbox, dashboard, and HCI guidance.</p>
            </div>
            <a class="btn ghost" href="{{ route('dashboard') }}">Dashboard</a>
        </header>

        <div class="chat-panel">
            <div id="chatWindow" class="chat-window">
                <div class="chat-message bot">
                    <div class="avatar">AI</div>
                    <div class="bubble">Hi {{ $user['name'] }}. Ask me about OTP, mailbox, composing emails, or HCI principles.</div>
                </div>
            </div>

            <div class="quick-prompts">
                <button type="button" data-prompt="Explain OTP verification">OTP help</button>
                <button type="button" data-prompt="Summarize my mailbox">Mailbox summary</button>
                <button type="button" data-prompt="What HCI principles are used?">HCI principles</button>
            </div>

            <form class="chat-input-bar" data-chat-form>
                <input id="chatInput" name="message" autocomplete="off" placeholder="Type your message..." required>
                <button type="submit">Send</button>
            </form>
        </div>
    </section>
</main>
@endsection
