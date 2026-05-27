@extends('layout.kesiswaan_layout')

@section('title', 'Beasiswa')

@section('content')

    <section class="student-page">

        {{-- HERO SECTION --}}
        <section class="student-hero">

            <div class="student-overlay"></div>

            <div class="container text-center student-hero-content">

                <span class="student-badge">
                    SMK AL-BASHRY
                </span>

                <h1>Program Beasiswa</h1>

                <p>
                    Dukungan pendidikan bagi peserta didik berprestasi
                    dan siswa yang membutuhkan bantuan pendidikan
                    untuk masa depan yang lebih baik.
                </p>

            </div>

        </section>

        <section class="student-card-section">

            <div class="container">

                <div class="row g-4">

                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-trophy"></i>
                            </div>

                            <h4>Beasiswa Prestasi</h4>

                            <p>
                                Beasiswa untuk siswa yang memiliki
                                prestasi akademik maupun non akademik
                                di tingkat sekolah dan luar sekolah.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>

                            <h4>Bantuan Pendidikan</h4>

                            <p>
                                Program bantuan biaya pendidikan
                                untuk mendukung kelancaran proses
                                belajar peserta didik.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-star"></i>
                            </div>

                            <h4>Beasiswa Karakter</h4>

                            <p>
                                Penghargaan bagi siswa yang aktif,
                                disiplin, dan memiliki akhlak serta
                                sikap yang baik di sekolah.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- INFORMASI BEASISWA --}}
        <section class="student-card-section pt-0">

            <div class="container">

                <div class="row g-4">

                    <div class="col-lg-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>

                            <h4>Persyaratan Beasiswa</h4>

                            <p>
                                Siswa melengkapi persyaratan administrasi,
                                memiliki semangat belajar tinggi,
                                serta memenuhi ketentuan program beasiswa.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-handshake-angle"></i>
                            </div>

                            <h4>Tujuan Program</h4>

                            <p>
                                Membantu peserta didik memperoleh
                                pendidikan yang lebih baik dan
                                meningkatkan motivasi belajar siswa.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </section>

@endsection
