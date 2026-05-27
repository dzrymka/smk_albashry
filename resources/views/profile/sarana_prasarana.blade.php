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
            <td>360 m²</td>
        </tr>

        <tr>
            <td>Luas Bangunan</td>
            <td>399 m²</td>
        </tr>

        <tr>
            <td>Jumlah Ruang</td>
            <td>7 Ruangan</td>
        </tr>

        <tr>
            <td>Daya Listrik</td>
            <td>1.600 Watt</td>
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
    <!-- ================= FASILITAS & GALERI ================= -->
    <section class="facility-gallery-section py-5" id="galeri">
        <div class="container">

            <div class="row g-5">

                <!-- ================= FASILITAS ================= -->
                <div class="col-lg-6">

                    <div class="text-center mb-5">
                        <h2 class="section-title">Fasilitas Sekolah</h2>
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="facility-card">
                                <img src="{{ asset('image/fasilitas/lab_komputer.jpeg') }}" alt="">
                                <h5>Lab Komputer</h5>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="facility-card">
                                <img src="{{ asset('image/fasilitas/perpustakaan.jpeg') }}" alt="">
                                <h5>Perpustakaan</h5>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="facility-card">
                                <img src="{{ asset('image/fasilitas/lapangan_olahraga.jpeg') }}" alt="">
                                <h5>Lapangan Olahraga</h5>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ================= GALERI ================= -->
                <div class="col-lg-6">

                    <div class="text-center mb-5">
                        <h2 class="section-title">Galeri Kegiatan</h2>
                    </div>

                    <div class="row g-3">

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/kegiatan2.jpeg') }}" class="gallery-img">
                        </div>

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/belajar_komputer.jpeg') }}" class="gallery-img">
                        </div>

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/kegiatan_pramuka.jpeg') }}" class="gallery-img">
                        </div>

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/belajar_mengajar.jpeg') }}" class="gallery-img">
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
