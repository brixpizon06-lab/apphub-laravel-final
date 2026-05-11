<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLanding(): View
    {
        return view('auth.landing');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
        ]);

        session([
            'pending_user' => [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'provider' => 'email',
            ],
        ]);

        return redirect()
            ->route('otp.request', ['method' => 'email'])
            ->with('status', 'Account details saved. Choose where to send your OTP.');
    }

    public function googleLogin(): RedirectResponse
    {
        session([
            'auth_user' => [
                'name' => 'Google User',
                'email' => 'google.user@gmail.com',
                'provider' => 'google',
                'verified_at' => now()->toDateTimeString(),
            ],
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Google login simulated successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['auth_user', 'pending_user', 'otp']);

        return redirect()
            ->route('home')
            ->with('status', 'You have been signed out.');
    }
}
