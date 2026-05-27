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
            'agama' => 'required',
            'kewarganegaraan' => 'required',

            'alamat' => 'required',
            'rt_rw' => 'required',
            'kelurahan' => 'required',
            'kecamatan' => 'required',
            'kabupaten' => 'required',

            'nama_ayah' => 'required',
            'pekerjaan_ayah' => 'required',
            'hp_ayah' => 'required',

            'nama_ibu' => 'required',
            'pekerjaan_ibu' => 'required',
            'hp_ibu' => 'required',

            'asal_sekolah' => 'required',
            'tahun_lulus' => 'required',

            'jurusan' => 'required',
        ]);

        $user = Auth::user();

        $siswa = Siswa::firstOrNew([
            'user_id' => $user->id
        ]);


        if ($request->hasFile('photo')) {

            if ($siswa->photo) {

                Storage::disk('private')->delete($siswa->photo);
            }

            $photo = $request
                ->file('photo')
                ->store('photo-user', 'private');

            $siswa->photo = $photo;
        }

        $siswa->user_id = $user->id;

        $siswa->tempat_lahir = $request->tempat_lahir;
        $siswa->tanggal_lahir = $request->tanggal_lahir;
        $siswa->jenis_kelamin = $request->jenis_kelamin;
        $siswa->agama = $request->agama;
        $siswa->kewarganegaraan = $request->kewarganegaraan;

        $siswa->alamat = $request->alamat;
        $siswa->rt_rw = $request->rt_rw;
        $siswa->kelurahan = $request->kelurahan;
        $siswa->kecamatan = $request->kecamatan;
        $siswa->kabupaten = $request->kabupaten;
        $siswa->nama_ayah = $request->nama_ayah;
        $siswa->pekerjaan_ayah = $request->pekerjaan_ayah;
        $siswa->hp_ayah = $request->hp_ayah;

        $siswa->nama_ibu = $request->nama_ibu;
        $siswa->pekerjaan_ibu = $request->pekerjaan_ibu;
        $siswa->hp_ibu = $request->hp_ibu;
        $siswa->asal_sekolah = $request->asal_sekolah;
        $siswa->tahun_lulus = $request->tahun_lulus;

        $siswa->jurusan = $request->jurusan;

        $siswa->save();

        return redirect()
            ->route('data.diri')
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
