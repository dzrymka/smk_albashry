@extends('layout.profile_layout')

@section('title', 'PPDB')

@section('header', 'PPDB')

@section('subtitle', 'Penerimaan Peserta Didik Baru')

@section('content')

    <!-- ================= BANNER ================= -->

    <div class="ppdb-image mb-5">

        <img src="{{ asset('image/landing_3.jpeg') }}" class="img-fluid w-100 rounded-4 shadow-sm">

    </div>

    <!-- ================= INFORMASI ================= -->

    <h2 class="sarpras-title">
        Informasi PPDB
    </h2>

    <table class="sarpras-table">

        <tr>
            <th width="40%">Informasi</th>
            <th>Keterangan</th>
        </tr>

        <tr>
            <td>Tahun Ajaran</td>
            <td>2026 / 2027</td>
        </tr>

        <tr>
            <td>Status Pendaftaran</td>
            <td>Dibuka</td>
        </tr>

        <tr>
            <td>Gelombang</td>
            <td>Gelombang 1</td>
        </tr>

        <tr>
            <td>Waktu Pendaftaran</td>
            <td>01 Januari 2026 - 30 Juni 2026</td>
        </tr>

        <tr>
            <td>Contact Person</td>
            <td>0812-3456-7890</td>
        </tr>

    </table>

    <!-- ================= ALUR PPDB ================= -->

    <h2 class="sarpras-title">
        Alur Pendaftaran PPDB
    </h2>

    <ul class="sarpras-list">

        <li>Mengisi formulir pendaftaran online</li>
        <li>Melakukan konfirmasi data kepada panitia</li>
        <li>Masuk ke grup WhatsApp PPDB</li>
        <li>Melengkapi berkas persyaratan</li>
        <li>Mengikuti proses seleksi dan wawancara</li>
        <li>Pengumuman hasil seleksi</li>
        <li>Daftar ulang siswa baru</li>

    </ul>

    <!-- ================= DOWNLOAD ================= -->

    <h2 class="sarpras-title">
        Download Berkas PPDB
    </h2>

    <table class="sarpras-table">

        <tr>
            <th width="50%">Berkas</th>
            <th width="25%">Status</th>
            <th>Aksi</th>
        </tr>

        <tr>
            <td>Formulir Pendaftaran</td>
            <td>Tersedia</td>
            <td>
                <a href="{{ asset('file/ppdb/formulir_pendaftaran.pdf') }}" download class="ppdb-btn">

                    Download

                </a>
            </td>
        </tr>

        <tr>
            <td>Brosur PPDB</td>
            <td>Tersedia</td>
            <td>
                <a href="{{ asset('file/ppdb/brosur_pendaftaran.pdf') }}" download class="ppdb-btn">

                    Download

                </a>
            </td>
        </tr>

    </table>

    <!-- ================= WHATSAPP GROUP ================= -->

    <h2 class="sarpras-title">
        Grup WhatsApp PPDB
    </h2>

    <div class="ppdb-whatsapp">

        <p>
            Bergabunglah ke grup WhatsApp resmi PPDB untuk mendapatkan
            informasi terbaru mengenai jadwal, pengumuman, dan proses pendaftaran.
        </p>

        <a href="https://bit.ly/grup-ppdb-sekolah" target="_blank" class="ppdb-wa-btn">

            <i class="bi bi-whatsapp"></i>
            Gabung Grup WhatsApp

        </a>

    </div>

@endsection
