<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    // ==========================================
    // A. GANTI PASSWORD (MAHASISWA & DOSEN)
    // ==========================================
    public function showChangeForm()
    {
        $user = Auth::user();
        $layout = $user->role === 'dosen' ? 'layouts.dosen' : 'layouts.mahasiswa';

        return view('auth.ganti_password', compact('user', 'layout'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:6|confirmed',
        ], [
            'new_password.min'       => 'Password baru minimal terdiri dari 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);
        
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Verifikasi password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini yang Anda masukkan salah.']);
        }

        // Update password di tabel users
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Bersihkan/perbarui plain_password di tabel profil agar privasi pengguna terjaga
        if ($user->role === 'mahasiswa') {
            Mahasiswa::where('user_id', $user->id)->update(['plain_password' => '(Diubah Mandiri)']);
        } elseif ($user->role === 'dosen') {
            Dosen::where('user_id', $user->id)->update(['plain_password' => '(Diubah Mandiri)']);
        }

        return back()->with('success', 'Password akun Anda berhasil diperbarui! Gunakan password baru ini untuk login berikutnya.');
    }

    // ==========================================
    // B. LUPA PASSWORD (VERIFIKASI IDENTITAS)
    // ==========================================
    public function showForgotForm()
    {
        return view('auth.lupa_password');
    }

    public function resetDirectPassword(Request $request)
    {
        $request->validate([
            'username'     => 'required|string',
            'verifikasi'   => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'new_password.min'       => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || $user->role === 'admin') {
            return back()->withInput()->with('error', 'NIM / NIP tidak ditemukan atau tidak valid untuk reset mandiri.');
        }

        $terverifikasi = false;

        // Cek kecocokan No HP (Mahasiswa) atau Email (Dosen)
        if ($user->role === 'mahasiswa') {
            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            if ($mhs && !empty($mhs->no_hp) && trim($mhs->no_hp) === trim($request->verifikasi)) {
                $terverifikasi = true;
            }
        } elseif ($user->role === 'dosen') {
            $dosen = Dosen::where('user_id', $user->id)->first();
            if ($dosen && !empty($dosen->email) && strtolower(trim($dosen->email)) === strtolower(trim($request->verifikasi))) {
                $terverifikasi = true;
            }
        }

        if (!$terverifikasi) {
            return back()->withInput()->with('error', 'Data verifikasi (No. WhatsApp untuk Mahasiswa / Email untuk Dosen) tidak cocok dengan data yang terdaftar!');
        }

        // Simpan password baru
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        if ($user->role === 'mahasiswa') {
            Mahasiswa::where('user_id', $user->id)->update(['plain_password' => '(Direset Mandiri)']);
        } elseif ($user->role === 'dosen') {
            Dosen::where('user_id', $user->id)->update(['plain_password' => '(Direset Mandiri)']);
        }

        return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login menggunakan password baru Anda.');
    }
}