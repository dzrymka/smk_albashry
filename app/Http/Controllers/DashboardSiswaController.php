<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Siswa;

class DashboardSiswaController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function dataDiri()
    {
        return view('user.data_diri');
    }
    public function updateDataDiri(Request $request)
    {
        $request->validate([

            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'agama' => 'required',
            'nama_ayah' => 'required',
            'nama_ibu' => 'required',
            'nomor_kk' => 'required',
            'nomor_akta' => 'required',
            'asal_sekolah' => 'required',
        ]);

        $user = Auth::user();

        /*
    |--------------------------------------------------------------------------
    | AMBIL DATA SISWA
    |--------------------------------------------------------------------------
    */

        $siswa = Siswa::firstOrNew([
            'user_id' => $user->id
        ]);

        if ($request->hasFile('photo')) {

            if ($siswa->photo) {

                Storage::delete($siswa->photo);
            }

            $photo = $request
                ->file('photo')
                ->store('photo-user');

            $siswa->photo = $photo;
        }
        $siswa->user_id = $user->id;

        $siswa->tempat_lahir = $request->tempat_lahir;
        $siswa->tanggal_lahir = $request->tanggal_lahir;
        $siswa->jenis_kelamin = $request->jenis_kelamin;
        $siswa->alamat = $request->alamat;
        $siswa->agama = $request->agama;
        $siswa->nama_ayah = $request->nama_ayah;
        $siswa->nama_ibu = $request->nama_ibu;
        $siswa->nomor_kk = $request->nomor_kk;
        $siswa->nomor_akta = $request->nomor_akta;
        $siswa->asal_sekolah = $request->asal_sekolah;

        $siswa->save();

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Data diri berhasil disimpan'
            );
    }

    public function keluhan()
    {
        return view('user.keluhan');
    }

    public function pengaturan()
    {
        return view('user.pengaturan');
    }
}
