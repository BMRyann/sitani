<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    /*
    |----------------------------------------------------------
    | FORM UBAH PASSWORD
    |----------------------------------------------------------
    */
    public function showChangeForm()
    {
        return view('auth.ubah-password');
    }

    /*
    |----------------------------------------------------------
    | PROSES UBAH PASSWORD
    |----------------------------------------------------------
    */
public function changePassword(Request $request)
{
    $request->validate([
        'old_password' => 'required',
        'password' => 'required|min:6|confirmed'
    ]);

    $user = auth()->user();

    // Ambil jumlah percobaan dari session
    $attempts = session('password_attempts', 0);

    // ❌ Jika password lama SALAH
    if (!Hash::check($request->old_password, $user->password)) {

        $attempts++;

        session(['password_attempts' => $attempts]);

        // 🚨 Jika sudah 3x gagal
        if ($attempts >= 3) {

            session()->forget('password_attempts');

            return redirect()->route('password.request')
                ->withErrors([
                    'old_password' => 'Terlalu banyak percobaan gagal. Silakan reset password melalui fitur lupa password.'
                ]);
        }

        return back()->withErrors([
            'old_password' => 'Password lama salah (' . $attempts . '/3)'
        ]);
    }

    // ✅ Jika password benar → reset counter
    session()->forget('password_attempts');

    // Update password
    $user->update([
        'password' => Hash::make($request->password)
    ]);

    return back()->with('success', 'Password berhasil diubah');
}
}