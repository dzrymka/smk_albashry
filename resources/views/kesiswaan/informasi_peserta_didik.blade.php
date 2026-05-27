@extends('layout.kesiswaan_layout')

@section('title', 'Informasi Peserta Didik')

@section('content')

    <section class="student-page">

        {{-- HERO SECTION --}}
        <section class="student-hero">

            <div class="student-overlay"></div>

            <div class="container text-center student-hero-content">

                <span class="student-badge">
                    SMK AL-BASHRY
                </span>

                <h1>Informasi Peserta Didik</h1>

                <p>
                    Informasi data peserta didik SMK AL-BASHRY
                    yang aktif, kreatif, disiplin, dan siap
                    menjadi generasi unggul.
                </p>

            </div>

        </section>

        {{-- STUDENT INFORMATION --}}
        <section class="student-card-section">

            <div class="container">

                <div class="row g-4">

                    {{-- JUMLAH SISWA --}}
                    <div class="col-lg-3 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <h4>320+</h4>

                            <p>
                                Jumlah siswa aktif dari berbagai
                                jurusan dan tingkat kelas.
                            </p>

                        </div>

                    </div>

                    {{-- SISWA LAKI --}}
                    <div class="col-lg-3 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <h4>180</h4>

                            <p>
                                Jumlah peserta didik laki-laki
                                yang aktif mengikuti pembelajaran.
                            </p>

                        </div>

                    </div>

                    {{-- SISWA PEREMPUAN --}}
                    <div class="col-lg-3 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-user-group"></i>
                            </div>

                            <h4>140</h4>

                            <p>
                                Jumlah peserta didik perempuan
                                aktif di lingkungan sekolah.
                            </p>

                        </div>

                    </div>

                    {{-- GURU & PEMBINA --}}
                    <div class="col-lg-3 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </div>

                            <h4>16</h4>

                            <p>
                                Tenaga pendidik profesional dan
                                pembina siswa berpengalaman.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- INFORMASI DETAIL --}}
        {{-- <section class="student-card-section pt-0">

            <div class="container">

                <div class="row g-4">

                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-star"></i>
                            </div>

                            <h4>Karakter Siswa</h4>

                            <p>
                                Membentuk peserta didik yang disiplin,
                                berakhlak baik, bertanggung jawab,
                                dan memiliki semangat belajar tinggi.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-trophy"></i>
                            </div>

                            <h4>Prestasi Siswa</h4>

                            <p>
                                Siswa aktif mengikuti berbagai lomba
                                akademik dan non akademik tingkat
                                sekolah maupun luar sekolah.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="student-card">

                            <div class="student-icon">
                                <i class="fa-solid fa-school"></i>
                            </div>

                            <h4>Kegiatan Siswa</h4>

                            <p>
                                Berbagai kegiatan organisasi,
                                ekstrakurikuler, dan praktik
                                pembelajaran aktif di sekolah.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section> --}}

    </section>

@endsection
