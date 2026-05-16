<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }


    public function register()
    {
        return view('auth.register');
    }

    public function registerProcess(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'calon_siswa'
        ]);

        return redirect()->route('login')
            ->with('success', 'Anda berhasil daftar akun');
    }

    public function loginProcess(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $login = $request->login;
        $password = $request->password;

        $user = User::where('email', $login)
            ->orWhere('nis', $login)
            ->first();

        if (!$user) {

            return back()->with(
                'error',
                'Akun tidak ditemukan'
            );
        }

        if ($user->nis && $user->nisn) {

            if (
                $user->nis == $login &&
                $user->nisn == $password
            ) {

                Auth::login($user);

                $request->session()->regenerate();

                if (
                    $user->role == 'admin' ||
                    $user->role == 'guru'
                ) {

                    return redirect()->route('admin.dashboard');
                } else {

                    return redirect()->route('dashboard');
                }
            }

            return back()->with(
                'error',
                'NIS atau NISN salah'
            );
        }

        if (
            Auth::attempt([
                'email' => $login,
                'password' => $password
            ])
        ) {

            $request->session()->regenerate();

            $user = Auth::user();

            if (
                $user->role == 'admin' ||
                $user->role == 'guru'
            ) {

                return redirect()->route('admin.dashboard');
            } else {

                return redirect()->route('dashboard');
            }
        }

        return back()->with(
            'error',
            'Email atau password salah'
        );
    }

    /* ================= LOGOUT ================= */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
