@extends('layout.profile_layout')

@section('title', 'Sarana Prasarana')

@section('header', 'Sarana Prasarana')

@section('subtitle', 'Data sarana dan prasarana sekolah')

@section('content')

    <div class="sarpras-image">

        <img src="{{ asset('image/profile/sarana_prasarana.png') }}" class="img-fluid w-100">

    </div>

    <h2 class="sarpras-title">
        Data Umum Sarana dan Prasarana
    </h2>

    <table class="sarpras-table">

        <tr>
            <th width="40%">Kategori</th>
            <th>Keterangan</th>
        </tr>

        <tr>
            <td>Status Kepemilikan</td>
            <td>Milik Yayasan dan Pemerintah</td>
        </tr>

        <tr>
            <td>Luas Tanah</td>
            <td>10.500 m²</td>
        </tr>

        <tr>
            <td>Luas Bangunan</td>
            <td>8.500 m²</td>
        </tr>

        <tr>
            <td>Jumlah Ruang</td>
            <td>32 Ruangan</td>
        </tr>

        <tr>
            <td>Daya Listrik</td>
            <td>40.000 Watt</td>
        </tr>

    </table>

    <!-- ================= DAFTAR RUANG ================= -->

    <h2 class="sarpras-title">
        Daftar Ruang dan Fasilitas
    </h2>

    <ul class="sarpras-list">

        <li>Ruang Kepala Sekolah</li>
        <li>Ruang Guru</li>
        <li>Laboratorium Komputer</li>
        <li>Laboratorium IPA</li>
        <li>Perpustakaan</li>
        <li>Ruang UKS</li>
        <li>Ruang Kelas Multimedia</li>
        <li>Masjid Sekolah</li>
        <li>Lapangan Olahraga</li>
        <li>Ruang Organisasi Siswa</li>
        <li>Kantin Sekolah</li>
        <li>Toilet Siswa dan Guru</li>

    </ul>

    <!-- ================= PERABOT ================= -->

    <h2 class="sarpras-title">
        Perabot dan Sarana Pembelajaran
    </h2>

    <table class="sarpras-table">

        <tr>
            <th>Fasilitas</th>
            <th>Keterangan</th>
        </tr>

        <tr>
            <td>Meja & Kursi Siswa</td>
            <td>Tersedia di setiap kelas</td>
        </tr>

        <tr>
            <td>Meja Guru</td>
            <td>Tersedia di ruang kelas</td>
        </tr>

        <tr>
            <td>LCD Proyektor</td>
            <td>Tersedia di beberapa kelas</td>
        </tr>

        <tr>
            <td>Komputer Praktik</td>
            <td>Laboratorium komputer lengkap</td>
        </tr>

        <tr>
            <td>WiFi Sekolah</td>
            <td>Tersedia di seluruh area sekolah</td>
        </tr>

    </table>

    <!-- ================= PELENGKAP ================= -->

    <h2 class="sarpras-title">
        Pelengkap Penunjang Pembelajaran
    </h2>

    <ul class="sarpras-list">

        <li>Area Parkir Siswa dan Guru</li>
        <li>Taman Sekolah</li>
        <li>Pos Keamanan</li>
        <li>Area Hotspot Internet</li>
        <li>Tempat Wudhu dan Sanitasi</li>

    </ul>

@endsection
