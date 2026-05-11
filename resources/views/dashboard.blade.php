@extends('layouts.app', ['title' => 'App Hub Dashboard'])

@section('content')
<main class="app-layout">
    @include('partials.sidebar', ['active' => 'dashboard'])

    <section class="workspace">
        <header class="page-header">
            <div>
                <p class="eyebrow">Main dashboard</p>
                <h1>Welcome, {{ $user['name'] }}</h1>
                <p class="muted">Your account is verified and ready for mailbox and AI assistant access.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn ghost" type="submit">Logout</button>
            </form>
        </header>

        <section class="stats-grid">
            <article class="stat-card">
                <span>Verification</span>
                <strong>Active</strong>
                <p>Verified through {{ ucfirst($user['provider']) }}</p>
            </article>
            <article class="stat-card">
                <span>Inbox</span>
                <strong>{{ count($inbox) }}</strong>
                <p>System and workspace updates</p>
            </article>
            <article class="stat-card">
                <span>Sent</span>
                <strong>{{ count($sent) }}</strong>
                <p>Composed mailbox messages</p>
            </article>
        </section>

        <section class="tool-grid">
            <a class="tool-card" href="{{ route('mailbox') }}">
                <span>Mailbox</span>
                <h2>Review inbox and compose messages</h2>
                <p>Search messages, open previews, and save sent emails in the session.</p>
            </a>
            <a class="tool-card" href="{{ route('chatbot') }}">
                <span>AI Chatbot</span>
                <h2>Ask for OTP, mail, or HCI guidance</h2>
                <p>Interactive assistant with backend-generated replies for demo use.</p>
            </a>
        </section>
    </section>
</main>
@endsection
