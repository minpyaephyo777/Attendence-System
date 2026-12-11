<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        try {
            Mail::raw(
                "From: {$request->name} ({$request->email})\n\nMessage:\n{$request->message}",
                function ($msg) use ($request) {
                    $msg->to('minyaephyo777@gmail.com')
                        ->subject('SAS - Contact from ' . $request->name);
                }
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Message ပို့၍ မရပါ: ' . $e->getMessage());
        }

        return back()->with('success', 'Message ပို့ပြီးပါပြီ။ မကြာမီ ပြန်လည်ဆက်သွယ်ပါမယ်။');
    }
}