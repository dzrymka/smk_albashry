@extends('layout.kesiswaan_layout')

@section('title', 'Pemetaan Jurusan')

@section('content')

    <section class="student-page">

        <!-- HERO SECTION -->
        <section class="student-hero">

            <div class="student-overlay"></div>

            <div class="container text-center student-hero-content">

                <span class="student-badge">
                    SMK AL-BASHRY
                </span>

                <h1>
                    Pemetaan Jurusan
                </h1>

                <p>
                    Informasi pemetaan jurusan untuk membantu peserta didik
                    mengenali minat, bakat, dan kompetensi yang sesuai
                    dengan potensi diri siswa.
                </p>

            </div>

        </section>

        <!-- MAJOR MAPPING SECTION -->
        <section class="student-card-section">

            <div class="container">

                <div class="row g-4">

                    <!-- TKJ -->
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-computer"></i>
                            </div>

                            <h4>
                                Teknik Komputer & Jaringan
                            </h4>

                            <p>
                                Jurusan yang mempelajari perakitan komputer,
                                jaringan, server, troubleshooting,
                                dan teknologi informasi.
                            </p>

                        </div>

                    </div>

                    <!-- MULTIMEDIA -->
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-camera-retro"></i>
                            </div>

                            <h4>
                                Multimedia
                            </h4>

                            <p>
                                Mengembangkan kemampuan desain grafis,
                                editing video, fotografi,
                                animasi, dan konten digital kreatif.
                            </p>

                        </div>

                    </div>

                    <!-- BISNIS -->
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>

                            <h4>
                                Bisnis Digital
                            </h4>

                            <p>
                                Membekali siswa dengan kemampuan
                                pemasaran digital, kewirausahaan,
                                dan pengelolaan bisnis modern.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- STUDENT TALENT SECTION -->
        <section class="student-card-section pt-0">

            <div class="container">

                <div class="row g-4">

                    <!-- MINAT -->
                    <div class="col-lg-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-lightbulb"></i>
                            </div>

                            <h4>
                                Minat & Bakat Siswa
                            </h4>

                            <p>
                                Pemetaan jurusan dilakukan berdasarkan
                                minat, kemampuan, dan potensi siswa
                                agar pembelajaran lebih optimal.
                            </p>

                        </div>

                    </div>

                    <!-- KARIR -->
                    <div class="col-lg-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>

                            <h4>
                                Persiapan Karir
                            </h4>

                            <p>
                                Setiap jurusan dirancang untuk membantu
                                siswa siap menghadapi dunia kerja,
                                industri, maupun pendidikan lanjutan.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </section>

@endsection
