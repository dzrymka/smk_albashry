@extends('user.layout')

@php
    $isEdit = Auth::user()->siswa && request('edit');
    $siswa = Auth::user()->siswa;
@endphp

@section('content')

    <div class="card-box">

        <div class="data-header">

            <h2>Data Diri Siswa</h2>

            @if ($siswa && !$isEdit)
                <a href="{{ route('data.diri', ['edit' => 'true']) }}" class="edit-btn">

                    Edit Data

                </a>
            @endif

        </div>

        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div class="alert-error">

                <ul>

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>
        @endif

        {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div class="alert-success">

                {{ session('success') }}

            </div>
        @endif

        {{-- ====================================================== --}}
        {{-- VIEW DATA --}}
        {{-- ====================================================== --}}

        @if ($siswa && !$isEdit)
            <div class="profile-preview">

                <img src="{{ $siswa->photo
                    ? route('photo.user', basename($siswa->photo))
                    : 'https://ui-avatars.com/api/?name=' . Auth::user()->name }}"
                    class="preview-photo">

            </div>

            {{-- DATA SISWA --}}
            <div class="form-section">

                <h3>A. Data Calon Peserta Didik</h3>

                <div class="view-grid">

                    <div class="view-item">
                        <label>Nama Lengkap</label>
                        <p>{{ Auth::user()->name }}</p>
                    </div>

                    <div class="view-item">
                        <label>Email</label>
                        <p>{{ Auth::user()->email }}</p>
                    </div>

                    <div class="view-item">
                        <label>No Handphone</label>
                        <p>{{ Auth::user()->phone }}</p>
                    </div>

                    <div class="view-item">
                        <label>NIS</label>
                        <p>{{ $siswa->nis ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>NISN</label>
                        <p>{{ $siswa->nisn ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>Tempat Lahir</label>
                        <p>{{ $siswa->tempat_lahir }}</p>
                    </div>

                    <div class="view-item">
                        <label>Tanggal Lahir</label>
                        <p>{{ $siswa->tanggal_lahir }}</p>
                    </div>

                    <div class="view-item">
                        <label>Jenis Kelamin</label>
                        <p>{{ $siswa->jenis_kelamin }}</p>
                    </div>

                    <div class="view-item">
                        <label>Agama</label>
                        <p>{{ $siswa->agama }}</p>
                    </div>

                    <div class="view-item">
                        <label>Kewarganegaraan</label>
                        <p>{{ $siswa->kewarganegaraan ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>RT/RW</label>
                        <p>{{ $siswa->rt_rw ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>Kelurahan</label>
                        <p>{{ $siswa->kelurahan ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>Kecamatan</label>
                        <p>{{ $siswa->kecamatan ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>Kabupaten</label>
                        <p>{{ $siswa->kabupaten ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>Asal Sekolah</label>
                        <p>{{ $siswa->asal_sekolah }}</p>
                    </div>

                    <div class="view-item">
                        <label>Tahun Lulus</label>
                        <p>{{ $siswa->tahun_lulus ?? '-' }}</p>
                    </div>

                    <div class="view-item full-width">
                        <label>Alamat Lengkap</label>
                        <p>{{ $siswa->alamat }}</p>
                    </div>

                </div>

            </div>

            {{-- DATA ORANG TUA --}}
            <div class="form-section">

                <h3>B. Data Orang Tua / Wali</h3>

                <div class="view-grid">

                    <div class="view-item">
                        <label>Nama Ayah</label>
                        <p>{{ $siswa->nama_ayah }}</p>
                    </div>

                    <div class="view-item">
                        <label>Pekerjaan Ayah</label>
                        <p>{{ $siswa->pekerjaan_ayah ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>No HP Ayah</label>
                        <p>{{ $siswa->hp_ayah ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>Nama Ibu</label>
                        <p>{{ $siswa->nama_ibu }}</p>
                    </div>

                    <div class="view-item">
                        <label>Pekerjaan Ibu</label>
                        <p>{{ $siswa->pekerjaan_ibu ?? '-' }}</p>
                    </div>

                    <div class="view-item">
                        <label>No HP Ibu</label>
                        <p>{{ $siswa->hp_ibu ?? '-' }}</p>
                    </div>

                </div>

            </div>

            {{-- JURUSAN --}}
            <div class="form-section">

                <h3>C. Kompetensi Keahlian</h3>

                <div class="view-item">

                    <label>Jurusan Dipilih</label>

                    <p>{{ $siswa->jurusan ?? '-' }}</p>

                </div>

            </div>
        @else
            {{-- ====================================================== --}}
            {{-- FORM CREATE & EDIT --}}
            {{-- ====================================================== --}}

            <form action="{{ route('data.diri.update') }}" method="POST" enctype="multipart/form-data">

                @csrf

                {{-- DATA SISWA --}}
                <div class="form-section">

                    <h3>A. Data Calon Peserta Didik</h3>

                    <div class="form-grid">

                        <div class="form-group full-width">

                            <label>Foto Diri</label>

                            @if ($siswa && $siswa->photo)
                                <img src="{{ route('photo.user', ['filename' => basename($siswa->photo)]) }}"
                                    class="preview-photo">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
                                    class="preview-photo">
                            @endif

                            <input type="file" name="photo">

                        </div>

                        <div class="form-group">
                            <label>Tempat Lahir</label>

                            <input type="text" name="tempat_lahir"
                                value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Lahir</label>

                            <input type="date" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ?? '') }}">
                        </div>

                        <div class="form-group">

                            <label>Jenis Kelamin</label>

                            <select name="jenis_kelamin">

                                <option value="">Pilih</option>

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>

                        </div>

                        <div class="form-group">
                            <label>Agama</label>

                            <input type="text" name="agama" value="{{ old('agama', $siswa->agama ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Kewarganegaraan</label>

                            <input type="text" name="kewarganegaraan"
                                value="{{ old('kewarganegaraan', $siswa->kewarganegaraan ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>RT/RW</label>

                            <input type="text" name="rt_rw" value="{{ old('rt_rw', $siswa->rt_rw ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Kelurahan</label>

                            <input type="text" name="kelurahan" value="{{ old('kelurahan', $siswa->kelurahan ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Kecamatan</label>

                            <input type="text" name="kecamatan" value="{{ old('kecamatan', $siswa->kecamatan ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Kabupaten</label>

                            <input type="text" name="kabupaten" value="{{ old('kabupaten', $siswa->kabupaten ?? '') }}">
                        </div>

                        <div class="form-group full-width">

                            <label>Alamat Lengkap</label>

                            <textarea name="alamat">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>

                        </div>

                        <div class="form-group">
                            <label>Asal Sekolah</label>

                            <input type="text" name="asal_sekolah"
                                value="{{ old('asal_sekolah', $siswa->asal_sekolah ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Tahun Lulus</label>

                            <input type="number" name="tahun_lulus"
                                value="{{ old('tahun_lulus', $siswa->tahun_lulus ?? '') }}">
                        </div>

                    </div>

                </div>

                {{-- DATA ORANG TUA --}}
                <div class="form-section">

                    <h3>B. Data Orang Tua / Wali</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nama Ayah</label>

                            <input type="text" name="nama_ayah"
                                value="{{ old('nama_ayah', $siswa->nama_ayah ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan Ayah</label>

                            <input type="text" name="pekerjaan_ayah"
                                value="{{ old('pekerjaan_ayah', $siswa->pekerjaan_ayah ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>No HP Ayah</label>

                            <input type="text" name="hp_ayah" value="{{ old('hp_ayah', $siswa->hp_ayah ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Nama Ibu</label>

                            <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $siswa->nama_ibu ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan Ibu</label>

                            <input type="text" name="pekerjaan_ibu"
                                value="{{ old('pekerjaan_ibu', $siswa->pekerjaan_ibu ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>No HP Ibu</label>

                            <input type="text" name="hp_ibu" value="{{ old('hp_ibu', $siswa->hp_ibu ?? '') }}">
                        </div>

                    </div>

                </div>

                {{-- JURUSAN --}}
                <div class="form-section">

                    <h3>C. Pilihan Kompetensi Keahlian</h3>

                    <div class="radio-group">

                        <label>
                            <input type="radio" name="jurusan" value="TKI"
                                {{ old('jurusan', $siswa->jurusan ?? '') == 'TKI' ? 'checked' : '' }}>

                            Teknik Komputer & Informatika
                        </label>

                        <label>
                            <input type="radio" name="jurusan" value="TKJ"
                                {{ old('jurusan', $siswa->jurusan ?? '') == 'TKJ' ? 'checked' : '' }}>

                            Teknik Komputer & Jaringan
                        </label>

                        <label>
                            <input type="radio" name="jurusan" value="MM"
                                {{ old('jurusan', $siswa->jurusan ?? '') == 'MM' ? 'checked' : '' }}>

                            Multimedia
                        </label>

                        <label>
                            <input type="radio" name="jurusan" value="PPLG"
                                {{ old('jurusan', $siswa->jurusan ?? '') == 'PPLG' ? 'checked' : '' }}>

                            Pengembangan Perangkat Lunak & Game
                        </label>

                        <label>
                            <input type="radio" name="jurusan" value="DKV"
                                {{ old('jurusan', $siswa->jurusan ?? '') == 'DKV' ? 'checked' : '' }}>

                            Desain Komunikasi Visual
                        </label>

                    </div>

                </div>

                <button class="save-btn">

                    {{ $isEdit ? 'Update Data' : 'Simpan Data' }}

                </button>

            </form>
        @endif

    </div>

@endsection
