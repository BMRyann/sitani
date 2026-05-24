<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {

            return back()->withErrors([
                'email' => 'Email tidak ditemukan.'
            ]);
        }

        // buat token
        $token = Str::random(64);

        // simpan token
        $user->reset_token = $token;
        $user->reset_token_created_at = Carbon::now();
        $user->save();

        // link reset
        $resetLink = url('/reset-password/' . $token);

        // kirim email
        Mail::send(
            'emails.reset-password',
            [
                'user' => $user,
                'resetLink' => $resetLink
            ],
            function ($message) use ($user) {

                $message->to($user->email)
                    ->subject('Reset Password Sitani Digital');
            }
        );

        return back()->with(
            'status',
            'Link reset berhasil dikirim. Silakan cek email Anda.'
        );
    }
}