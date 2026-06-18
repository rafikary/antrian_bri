<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Tambahkan ini!

class PasswordController extends Controller
{
    /**
     * Menampilkan halaman ubah password.
     */
    public function edit()
    {
        return view('ubahpassword');
    }

    /**
     * Memproses perubahan password.
     */
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);

        $user = Auth::user();
        $user = User::find($user->id); // Pastikan ini ada!

        // Cek apakah password lama benar
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save(); // Gunakan save() agar lebih aman

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }
}
