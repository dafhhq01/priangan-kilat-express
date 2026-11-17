<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\GantiPasswordRequest;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kurir;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function halamanLogin() 
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request) 
    {

        $identitas = $request->identitas;
        $user = null;

        // Cek email atau kode kurir
        if (str_contains($identitas, '@')) {
            $user = User::where('email', $identitas)->first();
        } else {
            $kurir = Kurir::Where('kode', $identitas)->first();

            // Cek kurir aktif dan ada
            if ($kurir && $kurir->aktif) {
                $user = $kurir->user;
            }
        }

        // Kalo kurir nonaktif atau ga ada atau password salah
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'identitas' => 'Identitas atau password salah'
            ])->onlyInput('identitas');
        } 

        Auth::login($user);
        $request->session()->regenerate();

        $peran = is_object($user->peran) ? $user->peran->value : $user->peran;

        if ($peran === 'admin') {
            return redirect()->route('admin.dashboard');
        }elseif ($peran === 'manajer') {
            return redirect()->route('manajer.dashboard');
        }elseif ($peran === 'kurir') {
            return redirect()->route('kurir.tugas.index');
        }

        return redirect('/');

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function halamanGantiPassword()
    {
        return view('auth.ganti-password');
    }

    public function gantiPassword(GantiPasswordRequest $request)
    {
        $user = $request->user();

        $user->update([
            'password' => Hash::make($request->password),
            'wajib_ganti_password' => false,
        ]);

        $peran = is_object($user->peran) ? $user->peran->value : $user->peran;

        if ($peran === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Password berhasil diganti');
        } elseif ($peran === 'manajer') {
            return redirect()->route('manajer.dashboard')->with('success', 'Password berhasil diubah');
        } elseif ($peran === 'kurir') {
            return redirect()->route('kurir.tugas.index')->with('success', 'Password berhasil diubah');
        }

        return redirect('/')->with('success', 'Password berhasil diganti');
    }

}
