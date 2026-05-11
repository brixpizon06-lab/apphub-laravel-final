<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OtpController extends Controller
{
    public function showRequest(string $method): View|RedirectResponse
    {
        if (! in_array($method, ['email', 'phone'], true)) {
            abort(404);
        }

        return view('otp.request', [
            'method' => $method,
            'pendingUser' => session('pending_user'),
        ]);
    }

    public function send(Request $request, string $method): RedirectResponse
    {
        if (! in_array($method, ['email', 'phone'], true)) {
            abort(404);
        }

        $validated = $request->validate([
            'target' => $method === 'email'
                ? ['required', 'email', 'max:120']
                : ['required', 'string', 'max:120'],
        ]);

        $code = (string) random_int(100000, 999999);

        session([
            'otp' => [
                'method' => $method,
                'target' => $validated['target'],
                'code' => $code,
                'created_at' => now()->toDateTimeString(),
            ],
            'pending_user' => session('pending_user', [
                'name' => 'Demo User',
                'email' => $method === 'email' ? $validated['target'] : 'demo.user@apphub.test',
                'provider' => $method,
            ]),
        ]);

        return redirect()
            ->route('otp.verify')
            ->with('status', 'Demo OTP sent. Use the displayed code during presentation.');
    }

    public function showVerify(): View|RedirectResponse
    {
        if (! session()->has('otp')) {
            return redirect()
                ->route('home')
                ->with('status', 'Please request an OTP first.');
        }

        return view('otp.verify', [
            'otp' => session('otp'),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $otp = session('otp');

        if (! $otp || $validated['otp'] !== $otp['code']) {
            return back()
                ->withInput()
                ->withErrors(['otp' => 'Invalid OTP. Please check the code and try again.']);
        }

        $pendingUser = session('pending_user', [
            'name' => 'Verified User',
            'email' => $otp['target'],
            'provider' => $otp['method'],
        ]);

        $pendingUser['verified_at'] = now()->toDateTimeString();

        session([
            'auth_user' => $pendingUser,
        ]);

        session()->forget(['pending_user', 'otp']);

        return redirect()
            ->route('dashboard')
            ->with('status', 'OTP verified. Welcome to App Hub.');
    }
}
