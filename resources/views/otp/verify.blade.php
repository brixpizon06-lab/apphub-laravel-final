@extends('layouts.app', ['title' => 'Verify OTP'])

@section('content')
<main class="center-shell">
    <section class="compact-card">
        <a class="back-link" href="{{ route('otp.request', ['method' => $otp['method']]) }}">Change method</a>
        <p class="eyebrow">OTP validation</p>
        <h1>Enter your 6-digit code</h1>
        <p class="muted">A code was sent to <strong>{{ $otp['target'] }}</strong>.</p>

        <div class="demo-code">
            <span>Demo OTP</span>
            <strong>{{ $otp['code'] }}</strong>
        </div>

        <form method="POST" action="{{ route('otp.check') }}">
            @csrf
            <label for="otp">Verification code</label>
            <input id="otp" class="otp-input" name="otp" inputmode="numeric" maxlength="6" value="{{ old('otp') }}" placeholder="123456" required>
            @error('otp') <p class="field-error">{{ $message }}</p> @enderror

            <button class="btn primary" type="submit">Validate OTP</button>
        </form>
    </section>
</main>
@endsection
