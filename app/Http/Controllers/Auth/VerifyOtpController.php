<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class VerifyOtpController extends Controller
{
    public function showForm(): View|RedirectResponse
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }
        return view('auth.verify-otp');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate(['otp' => 'required|digits:6']);

        $email = session('reset_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'User not found.']);
        }

        if (!$user->reset_otp_expires_at || now()->gt($user->reset_otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP has expired.']);
        }

        if (!Hash::check($request->otp, $user->reset_otp)) {
            return back()->withErrors(['otp' => 'Invalid OTP code.']);
        }

        session(['reset_verified_email' => $user->email]);

        return redirect()->route('password.reset', ['token' => 'otp-verified']);
    }
}