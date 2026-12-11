<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'min:9', 'max:9', 'confirmed'],
        ]);

        $email = session('reset_verified_email');
        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Please verify OTP first.']);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('password.request');
        }

        $user->forceFill([
            'password' => Hash::make($request->password),
            'reset_otp' => null,
            'reset_otp_expires_at' => null,
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));

        session()->forget(['reset_email', 'reset_verified_email']);

        return redirect()->route('login')
            ->with('status', 'Password changed successfully. Please login again.');
    }
}