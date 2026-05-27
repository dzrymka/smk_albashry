@extends('layout.kesiswaan_layout')

@section('title', 'Kesiswaan')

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
                    Ekstrakurikuler Siswa
                </h1>

                <p>
                    Berbagai kegiatan ekstrakurikuler untuk membangun
                    kreativitas, kedisiplinan, bakat, dan karakter siswa
                    SMK AL-BASHRY PALABUHANRATU.
                </p>

            </div>

        </section>

        <!-- EXTRACURRICULAR SECTION -->
        <section class="student-card-section">

            <div class="container">

                <div class="row g-4">

                    <!-- STUDIO KREATIF -->
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-palette"></i>
                            </div>

                            <h4>
                                Studio Kreatif
                            </h4>

                            <p>
                                Mengembangkan kreativitas siswa dalam bidang
                                desain, multimedia, fotografi, dan konten digital.
                            </p>

                        </div>

                    </div>

                    <!-- PRAMUKA -->
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-campground"></i>
                            </div>

                            <h4>
                                Pramuka
                            </h4>

                            <p>
                                Melatih kemandirian, kepemimpinan,
                                kerja sama, dan kedisiplinan siswa.
                            </p>

                        </div>

                    </div>

                    <!-- BELADIRI -->
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-hand-fist"></i>
                            </div>

                            <h4>
                                Beladiri
                            </h4>

                            <p>
                                Membentuk fisik yang kuat, disiplin,
                                percaya diri, dan sportifitas siswa.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </section>

@endsection
