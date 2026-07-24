<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    // Mengarahkan user ke halaman login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Menangani balasan/callback setelah user sukses login di Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Cek apakah email user sudah terdaftar di database
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Jika sudah ada, update google_id-nya
                $user->update([
                    'google_id' => $googleUser->getId(),
                ]);
            } else {
                // Jika belum ada, buat akun baru otomatis
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(24)), // Password acak yang aman
                ]);
            }

            // Login-kan user ke dalam aplikasi
            Auth::login($user);

            // Arahkan ke halaman utama setelah berhasil login
            return redirect()->intended('/');
            
        } catch (\Exception $e) {
            // Kembali ke halaman utama jika ada kendala
            return redirect('/')->with('error', 'Terjadi kesalahan saat login dengan Google.');
        }
    }
}