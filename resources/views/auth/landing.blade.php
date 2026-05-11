@extends('layouts.app', ['title' => 'App Hub Login'])

@section('content')
<main class="auth-shell">
    <section class="auth-panel">
        <div class="brand-row">
            <span class="brand-mark">AH</span>
            <span>App Hub</span>
        </div>

        <div class="auth-grid">
            <div class="hero-copy">
                <p class="eyebrow">Secure student workspace</p>
                <h1>Verify once, then manage mail and AI tools in one dashboard.</h1>
                <p class="muted">A Laravel conversion of the prototype with authentication, OTP verification, mailbox, and AI chatbot modules.</p>

                <div class="feature-list">
                    <span>Login and OTP flow</span>
                    <span>Mailbox with compose</span>
                    <span>Interactive AI assistant</span>
                </div>
            </div>

            <form class="login-card" method="POST" action="{{ route('login') }}">
                @csrf
                <h2>Start verification</h2>
                <p class="muted small">Enter your details, then choose email or phone OTP.</p>

                <label for="name">Full name</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="Juan Dela Cruz" required>
                @error('name') <p class="field-error">{{ $message }}</p> @enderror

                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="juan@example.com" required>
                @error('email') <p class="field-error">{{ $message }}</p> @enderror

                <button class="btn primary" type="submit">Continue to OTP</button>
                <div class="split-actions">
                    <a class="btn secondary" href="{{ route('otp.request', ['method' => 'phone']) }}">Use Phone OTP</a>
                    <a class="btn secondary" href="{{ route('otp.request', ['method' => 'email']) }}">Use Email OTP</a>
                </div>
            </form>

            <form method="POST" action="{{ route('login.google') }}" class="google-card">
                @csrf
                <button class="btn google" type="submit">
                    <span class="google-dot">G</span>
                    Simulate Google Login
                </button>
            </form>
        </div>
    </section>
</main>
@endsection
