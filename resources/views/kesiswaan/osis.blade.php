@extends('layout.kesiswaan_layout')

@section('title', 'OSIS')

@section('content')

    <section class="student-page">

        {{-- HERO SECTION --}}
        <section class="student-hero">

            <div class="student-overlay"></div>

            <div class="container text-center student-hero-content">

                <span class="student-badge">
                    SMK AL-BASHRY
                </span>

                <h1>OSIS SMK AL-BASHRY</h1>

                <p>
                    Organisasi siswa sebagai wadah pengembangan
                    kepemimpinan, kreativitas, tanggung jawab,
                    dan kerja sama antar peserta didik.
                </p>

            </div>

        </section>

        {{-- CARD SECTION --}}
        <section class="student-card-section">

            <div class="container">

                <div class="row g-4">

                    {{-- CARD 1 --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <h4>Kepemimpinan</h4>

                            <p>
                                Membentuk karakter siswa yang disiplin,
                                bertanggung jawab, dan memiliki jiwa pemimpin.
                            </p>

                        </div>

                    </div>

                    {{-- CARD 2 --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>

                            <h4>Kegiatan Sekolah</h4>

                            <p>
                                Mengelola berbagai kegiatan sekolah seperti
                                perlombaan, acara siswa, dan kegiatan sosial.
                            </p>

                        </div>

                    </div>

                    {{-- CARD 3 --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-handshake"></i>
                            </div>

                            <h4>Kerja Sama</h4>

                            <p>
                                Menumbuhkan solidaritas, komunikasi,
                                dan kemampuan bekerja sama antar siswa.
                            </p>

                        </div>

                    </div>

                    {{-- CARD 4 --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-bullhorn"></i>
                            </div>

                            <h4>Aspirasi Siswa</h4>

                            <p>
                                Menjadi penghubung antara siswa dan sekolah
                                dalam menyampaikan ide serta aspirasi positif.
                            </p>

                        </div>

                    </div>

                    {{-- CARD 5 --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-medal"></i>
                            </div>

                            <h4>Prestasi</h4>

                            <p>
                                Mendukung siswa untuk aktif mengikuti
                                kompetisi akademik maupun non akademik.
                            </p>

                        </div>

                    </div>

                    {{-- CARD 6 --}}
                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-lightbulb"></i>
                            </div>

                            <h4>Kreativitas</h4>

                            <p>
                                Mengembangkan kreativitas siswa melalui
                                program dan kegiatan inovatif sekolah.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </section>

@endsection
