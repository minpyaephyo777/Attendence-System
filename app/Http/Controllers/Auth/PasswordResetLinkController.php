<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetOtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'No user found with this email address.']);
        }

        $otp = rand(100000, 999999);

        // ===== ဒီကုဒ်က အရေးအကြီးဆုံးပါ =====
        $user->update([
            'reset_otp' => Hash::make($otp),
            'reset_otp_expires_at' => now()->addMinutes(15),
        ]);

        try {
            Mail::to($user->email)->send(new ResetOtpMail($otp, $user->name));
        } catch (\Exception $e) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Failed to send email: ' . $e->getMessage()]);
        }

        session(['reset_email' => $user->email]);

        return redirect()->route('password.verify.form')
            ->with('status', 'OTP code has been sent to your email (valid for 15 minutes).');
    }
}