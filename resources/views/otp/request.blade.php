@extends('layouts.app', ['title' => 'Request OTP'])

@section('content')
<main class="center-shell">
    <section class="compact-card">
        <a class="back-link" href="{{ route('home') }}">Back to login</a>
        <p class="eyebrow">{{ strtoupper($method) }} verification</p>
        <h1>Send OTP code</h1>
        <p class="muted">Choose a reachable {{ $method }}. For demo presentation, the generated code will be displayed on the next screen.</p>

        <form method="POST" action="{{ route('otp.send', ['method' => $method]) }}">
            @csrf
            @if ($method === 'email')
                <label for="target">Email address</label>
                <input id="target" type="email" name="target" value="{{ old('target', $pendingUser['email'] ?? '') }}" placeholder="student@example.com" required>
            @else
                <label for="target">Phone number</label>
                <input id="target" name="target" value="{{ old('target') }}" placeholder="09XXXXXXXXX" required>
            @endif

            @error('target') <p class="field-error">{{ $message }}</p> @enderror

            <button class="btn primary" type="submit">Send OTP</button>
        </form>

        <div class="switch-row">
            @if ($method === 'email')
                <a href="{{ route('otp.request', ['method' => 'phone']) }}">Use phone instead</a>
            @else
                <a href="{{ route('otp.request', ['method' => 'email']) }}">Use email instead</a>
            @endif
        </div>
    </section>
</main>
@endsection
