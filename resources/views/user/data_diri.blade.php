@extends('user.layout')

@section('content')
    <div class="card-box">

        <div class="data-header">

            <h2>Data Diri Siswa</h2>

            @if (Auth::user()->siswa)
                <a href="{{ route('data.diri', ['edit' => 'true']) }}" class="edit-btn">

                    Edit Data

                </a>
            @endif

        </div>

        {{-- ========================================= --}}
        {{-- DATA SUDAH ADA --}}
        {{-- ========================================= --}}

        @if (Auth::user()->siswa && !request('edit'))
            @php
                $siswa = Auth::user()->siswa;
            @endphp

            <div class="profile-preview">

                <img src="{{ $siswa->photo ? asset('storage/' . $siswa->photo) : 'https://ui-avatars.com/api/?name=' . Auth::user()->name }}"
                    class="preview-photo">

            </div>

            <div class="data-grid">

                <div>
                    <label>Nama Lengkap</label>
                    <p>{{ Auth::user()->name }}</p>
                </div>

                <div>
                    <label>Email</label>
                    <p>{{ Auth::user()->email }}</p>
                </div>

                <div>
                    <label>No Handphone</label>
                    <p>{{ Auth::user()->phone }}</p>
                </div>

                <div>
                    <label>NIS</label>
                    <p>{{ $siswa->nis ?? '-' }}</p>
                </div>

                <div>
                    <label>NISN</label>
                    <p>{{ $siswa->nisn ?? '-' }}</p>
                </div>

                <div>
                    <label>Tempat Lahir</label>
                    <p>{{ $siswa->tempat_lahir }}</p>
                </div>

                <div>
                    <label>Tanggal Lahir</label>
                    <p>{{ $siswa->tanggal_lahir }}</p>
                </div>

                <div>
                    <label>Jenis Kelamin</label>
                    <p>{{ $siswa->jenis_kelamin }}</p>
                </div>

                <div>
                    <label>Agama</label>
                    <p>{{ $siswa->agama }}</p>
                </div>

                <div>
                    <label>Nama Ayah</label>
                    <p>{{ $siswa->nama_ayah }}</p>
                </div>

                <div>
                    <label>Nama Ibu</label>
                    <p>{{ $siswa->nama_ibu }}</p>
                </div>

                <div>
                    <label>Nomor KK</label>
                    <p>{{ $siswa->nomor_kk }}</p>
                </div>

                <div>
                    <label>Nomor Akta</label>
                    <p>{{ $siswa->nomor_akta }}</p>
                </div>

                <div>
                    <label>Asal Sekolah</label>
                    <p>{{ $siswa->asal_sekolah }}</p>
                </div>

                <div class="full-width">
                    <label>Alamat Lengkap</label>
                    <p>{{ $siswa->alamat }}</p>
                </div>

            </div>

            {{-- ========================================= --}}
            {{-- FORM INPUT --}}
            {{-- ========================================= --}}
        @else
            <form action="{{ route('data.diri.update') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="form-grid">

                    <div class="form-group full-width">

                        <label>Foto Diri</label>

                        <input type="file" name="photo">

                    </div>

                    <div class="form-group">

                        <label>Tempat Lahir</label>

                        <input type="text" name="tempat_lahir">

                    </div>

                    <div class="form-group">

                        <label>Tanggal Lahir</label>

                        <input type="date" name="tanggal_lahir">

                    </div>

                    <div class="form-group">

                        <label>Jenis Kelamin</label>

                        <select name="jenis_kelamin">

                            <option value="">
                                Pilih Jenis Kelamin
                            </option>

                            <option value="Laki-laki">
                                Laki-laki
                            </option>

                            <option value="Perempuan">
                                Perempuan
                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Agama</label>

                        <input type="text" name="agama">

                    </div>

                    <div class="form-group">

                        <label>Nama Ayah</label>

                        <input type="text" name="nama_ayah">

                    </div>

                    <div class="form-group">

                        <label>Nama Ibu</label>

                        <input type="text" name="nama_ibu">

                    </div>

                    <div class="form-group">

                        <label>Nomor KK</label>

                        <input type="text" name="nomor_kk">

                    </div>

                    <div class="form-group">

                        <label>Nomor Akta Kelahiran</label>

                        <input type="text" name="nomor_akta">

                    </div>

                    <div class="form-group full-width">

                        <label>Alamat Lengkap</label>

                        <textarea name="alamat" rows="5"></textarea>

                    </div>

                    <div class="form-group full-width">

                        <label>Asal Sekolah</label>

                        <input type="text" name="asal_sekolah">

                    </div>

                </div>

                <button class="save-btn">

                    Simpan Data

                </button>

            </form>
        @endif

    </div>
@endsection
