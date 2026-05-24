<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ResetPasswordController extends Controller
{
    /**
     * Tampilkan form reset password
     */
    public function showResetForm($token)
    {
        $user = User::where('reset_token', $token)->first();

        if (!$user) {

            return redirect()
                ->route('password.request')
                ->withErrors([
                    'token' => 'Token tidak valid.'
                ]);
        }

        // Cek token expired 60 menit
        if (
            $user->reset_token_created_at &&
            Carbon::parse($user->reset_token_created_at)
                ->addMinutes(60)
                ->isPast()
        ) {

            return redirect()
                ->route('password.request')
                ->withErrors([
                    'token' => 'Token sudah kadaluarsa.'
                ]);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    /**
     * Proses reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::where('reset_token', $request->token)
            ->where('email', $request->email)
            ->first();

        if (!$user) {

            return back()->withErrors([
                'token' => 'Token tidak valid.'
            ]);
        }

        // cek expired
        if (
            $user->reset_token_created_at &&
            Carbon::parse($user->reset_token_created_at)
                ->addMinutes(60)
                ->isPast()
        ) {

            return back()->withErrors([
                'token' => 'Token sudah kadaluarsa.'
            ]);
        }

        // Update password
        $user->password = Hash::make($request->password);

        // Hapus token
        $user->reset_token = null;
        $user->reset_token_created_at = null;

        $user->save();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Password berhasil direset. Silakan login.'
            );
    }
}