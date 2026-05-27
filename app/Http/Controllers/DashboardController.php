<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function permission()
    {
        return view('admin.permission');
    }

    public function manajemenAkun()
    {
        $users = User::latest()->get();

        return view(
            'admin.manajemen_akun',
            compact('users')
        );
    }
    public function buatAkun(Request $request)
    {
        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:6',

            'role' => 'required',
        ]);

        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'password' => Hash::make($request->password),

            'role' => $request->role,
        ]);

        /*
    |--------------------------------------------------------------------------
    | JIKA GURU
    |--------------------------------------------------------------------------
    */

        if ($request->role == 'guru') {

            Guru::create([

                'user_id' => $user->id,

                'nama' => $request->name,

                'email' => $request->email,

                'phone' => $request->phone,
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | JIKA SISWA
    |--------------------------------------------------------------------------
    */

        if ($request->role == 'calon_siswa') {

            Siswa::create([

                'user_id' => $user->id,
            ]);
        }

        return back()->with(
            'success',
            'Akun berhasil dibuat'
        );
    }

    public function dataSiswa()
    {
        $siswas = Siswa::with('user')->latest()->get();

        return view('admin.data_siswa', compact('siswas'));
    }

    public function updateSiswa(Request $request, $id)
    {
        $request->validate([

            'nis' => 'required',
            'nisn' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);

        $siswa->nis = $request->nis;
        $siswa->nisn = $request->nisn;

        $siswa->save();

        return back()->with(
            'success',
            'Data siswa berhasil diupdate'
        );
    }

    public function dataGuru()
    {
        $gurus = Guru::latest()->get();

        return view('admin.data_guru', compact('gurus'));
    }

    public function storeGuru(Request $request)
    {
        $request->validate([

            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([

            'name' => $request->nama,

            'email' => $request->email,

            'phone' => $request->phone,

            'password' => Hash::make($request->password),

            'role' => 'guru',
        ]);

        Guru::create([

            'user_id' => $user->id,

            'nama' => $request->nama,

            'nip' => $request->nip,

            'email' => $request->email,

            'phone' => $request->phone,

            'mapel' => $request->mapel,
        ]);

        return back()->with(
            'success',
            'Akun guru berhasil ditambahkan'
        );
    }
}
