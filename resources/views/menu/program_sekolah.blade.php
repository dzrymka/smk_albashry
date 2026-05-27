@extends('layout.menu_layout')

@section('title', 'Program Sekolah')

@section('content')

    <section class="activity-page">

        {{-- HERO SECTION --}}
        <section class="activity-hero">

            <div class="hero-overlay"></div>

            <div class="container text-center hero-content">

                <span class="hero-badge">
                    SMK AL-BASHRY
                </span>

                <h1>Program Sekolah</h1>

                <p>
                    Program unggulan sekolah untuk membangun lulusan yang
                    unggul, kreatif, islami, dan siap kerja.
                </p>

            </div>

        </section>

        {{-- PROGRAM CARD --}}
        <section class="activity-card-section">

            <div class="container">

                <div class="row g-4">

                    <div class="col-lg-4 col-md-6">

                        <div class="activity-card">

                            <div class="activity-icon">
                                <i class="fa-solid fa-laptop-code"></i>
                            </div>

                            <h4>Digital School</h4>

                            <p>
                                Pembelajaran berbasis teknologi modern
                                untuk meningkatkan keterampilan digital siswa.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="activity-card">

                            <div class="activity-icon">
                                <i class="fa-solid fa-book-quran"></i>
                            </div>

                            <h4>Program Islami</h4>

                            <p>
                                Pembinaan karakter islami dan akhlak siswa
                                melalui budaya sekolah yang positif.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="activity-card">

                            <div class="activity-icon">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>

                            <h4>Siap Kerja</h4>

                            <p>
                                Membentuk siswa siap masuk dunia industri
                                dengan keterampilan profesional.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </section>

@endsection
