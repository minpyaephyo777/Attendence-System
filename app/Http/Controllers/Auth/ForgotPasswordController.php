<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showEmailForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'ဒီ email နဲ့ user မရှိပါ']);
        }

        $otp = rand(100000, 999999);

        $user->update([
            'reset_otp' => Hash::make($otp),
            'reset_otp_expires_at' => now()->addMinutes(15),
        ]);

        try {
            Mail::to($user->email)->send(new ResetOtpMail($otp, $user->name));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Email ပို့၍ မရပါ: ' . $e->getMessage()]);
        }

        session(['reset_email' => $user->email]);
        return redirect()->route('password.verify.form')
            ->with('success', 'OTP ကို သင့် email ဆီ ပို့ပြီးပါပြီ');
    }

    public function showVerifyForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $email = session('reset_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'User မတွေ့ပါ']);
        }

        if (!$user->reset_otp_expires_at || now()->gt($user->reset_otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP သက်တမ်း ကုန်သွားပါပြီ']);
        }

        if (!Hash::check($request->otp, $user->reset_otp)) {
            return back()->withErrors(['otp' => 'OTP မှားနေပါတယ်']);
        }

        session(['reset_verified' => $user->id]);
        return redirect()->route('password.reset.form');
    }

    public function showResetForm()
    {
        if (!session('reset_verified')) {
            return redirect()->route('password.request');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:9|max:9|confirmed',
        ]);

        $userId = session('reset_verified');
        if (!$userId) {
            return redirect()->route('password.request');
        }

        $user = User::find($userId);
        $user->update([
            'password' => Hash::make($request->password),
            'reset_otp' => null,
            'reset_otp_expires_at' => null,
        ]);

        session()->forget(['reset_email', 'reset_verified']);
        return redirect('/')->with('success', 'Password ပြောင်းပြီးပါပြီ။ Login ပြန်ဝင်ပါ');
    }
}