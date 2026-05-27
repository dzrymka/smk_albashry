@extends('layout.menu_layout')

@section('title', 'Kegiatan Sekolah')

@section('content')

    <section class="activity-page">

        {{-- HERO SECTION --}}
        <section class="activity-hero">

            <div class="hero-overlay"></div>

            <div class="container text-center hero-content">

                <span class="hero-badge">
                    SMK AL-BASHRY
                </span>

                <h1>Kegiatan Sekolah</h1>

                <p>
                    Berbagai kegiatan aktif dan kreatif yang membangun
                    karakter, disiplin, keterampilan, dan kebersamaan
                    siswa di SMK AL-BASHRY.
                </p>

            </div>

        </section>

        {{-- ACTIVITY CARDS --}}
        <section class="activity-card-section">

            <div class="container">

                <div class="row g-4">

                    <div class="col-lg-4 col-md-6">

                        <div class="activity-card">

                            <div class="activity-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <h4>MPLS</h4>

                            <p>
                                Kegiatan masa pengenalan lingkungan sekolah
                                untuk membangun disiplin dan karakter siswa.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="activity-card">

                            <div class="activity-icon">
                                <i class="fa-solid fa-trophy"></i>
                            </div>

                            <h4>Lomba Sekolah</h4>

                            <p>
                                Kompetisi akademik dan non akademik yang
                                meningkatkan kreativitas dan prestasi siswa.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="activity-card">

                            <div class="activity-icon">
                                <i class="fa-solid fa-mosque"></i>
                            </div>

                            <h4>Kegiatan Islami</h4>

                            <p>
                                Pembentukan karakter islami melalui kegiatan
                                keagamaan dan pembiasaan akhlak baik.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- GALLERY SECTION --}}
        <section class="activity-gallery-section">

            <div class="container">

                <div class="section-header text-center">

                    <span class="section-badge">
                        Dokumentasi Sekolah
                    </span>

                    <h2>Galeri Kegiatan Siswa</h2>

                    <p>
                        Dokumentasi berbagai kegiatan pembelajaran,
                        praktik, organisasi, dan aktivitas sekolah lainnya.
                    </p>

                </div>

                <div class="activity-gallery-grid">

                    <div class="gallery-item large">
                        <img src="{{ asset('image/kegiatan/kegiatan2.jpeg') }}">
                        <div class="gallery-overlay">
                            <h4>Kunjungan Luar Sekolah</h4>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <img src="{{ asset('image/kegiatan/praktik_tik.jpeg') }}">
                        <div class="gallery-overlay">
                            <h4>Praktik TIK</h4>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <img src="{{ asset('image/kegiatan/belajar_komputer.jpeg') }}">
                        <div class="gallery-overlay">
                            <h4>Lab Komputer</h4>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <img src="{{ asset('image/kegiatan/belajar_mengajar.jpeg') }}">
                        <div class="gallery-overlay">
                            <h4>Kegiatan Belajar</h4>
                        </div>
                    </div>

                    <div class="gallery-item wide">
                        <img src="{{ asset('image/kegiatan/kegiatan_pasang_pc.jpeg') }}">
                        <div class="gallery-overlay">
                            <h4>Praktik Perakitan PC</h4>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <img src="{{ asset('image/kegiatan/kegiatan_pramuka.jpeg') }}">
                        <div class="gallery-overlay">
                            <h4>Kegiatan Pramuka</h4>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <img src="{{ asset('image/kegiatan/belajar_tik.jpg') }}">
                        <div class="gallery-overlay">
                            <h4>Kegiatan Belajar TIK</h4>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <img src="{{ asset('image/kegiatan/kelulusan_sekolah.jpeg') }}">
                        <div class="gallery-overlay">
                            <h4>Kelulusan Siswa</h4>
                        </div>
                    </div>

                    <div class="gallery-item wide">
                        <img src="{{ asset('image/kegiatan/pasang_pc2.jpg') }}">
                        <div class="gallery-overlay">
                            <h4>Praktik TKJ</h4>
                        </div>
                    </div>

                </div>

            </div>

        </section>

    </section>

@endsection
