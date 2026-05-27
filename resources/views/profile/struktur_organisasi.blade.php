@extends('layout.profile_layout')

@section('title', 'Struktur Organisasi')

@section('header', 'Struktur Organisasi')

@section('subtitle', 'Struktur kepengurusan dan organisasi sekolah')

@section('content')

    <!-- ================= HERO ================= -->
    <section class="organization-hero">

        <div class="container position-relative">

            <div class="organization-heading text-center">

                <span class="teacher-badge">
                    STRUKTUR ORGANISASI
                </span>

                <h1>
                    SMK AL-BASHRY <br>
                    PALABUHANRATU
                </h1>

                <p>
                    Struktur kepengurusan sekolah profesional,
                    aktif, dan berintegritas tinggi.
                </p>

            </div>

        </div>

    </section>

    <!-- ================= STRUKTUR ================= -->
    <section class="organization-section">

        <div class="container">

            <div class="teacher-wrapper">

                <!-- ================= KETUA YAYASAN ================= -->
                <div class="teacher-center">

                    <div class="teacher-card top-card">

                        <div class="teacher-image">
                            <img src="{{ asset('image/guru/ketua_yayasan.jpeg') }}">
                        </div>

                        <div class="teacher-content">
                            <span class="teacher-position">
                                Ketua Yayasan
                            </span>

                            <h3>
                                Prof.DR Suparman Kholil,MSc
                            </h3>
                        </div>

                    </div>

                </div>

                <div class="teacher-line"></div>

                <!-- ================= KEPALA SEKOLAH & PSIKOLOG ================= -->
                <div class="teacher-center">

                    <div class="teacher-card principal-card">

                        <div class="teacher-image">
                            <img src="{{ asset('image/guru/kepala_sekolah.jpeg') }}">
                        </div>

                        <div class="teacher-content">
                            <span class="teacher-position">
                                Kepala Sekolah
                            </span>

                            <h3>
                                Budi Hartono,S.H.,
                            </h3>
                        </div>

                    </div>

                    <div class="teacher-card principal-card">

                        <div class="teacher-image">
                            <img src="{{ asset('image/guru/syane_dwi.jpeg') }}">
                        </div>

                        <div class="teacher-content">
                            <span class="teacher-position">
                                Psikolog
                            </span>

                            <h3>
                                Dra.Hj.Syane Dwi Riyanti,M.Psi.,
                            </h3>
                        </div>

                    </div>

                </div>

                <div class="teacher-line"></div>

                <!-- ================= WAKA ================= -->
                <div class="waka-grid">

                    <div class="teacher-card">

                        <div class="teacher-image">
                            <img src="{{ asset('image/guru/guru4.jpeg') }}">
                        </div>

                        <div class="teacher-content">
                            <span class="teacher-position">
                                Wakil Kurikulum
                            </span>

                            <h3>
                                Sunengsih,S.Pd,M.M.
                            </h3>
                        </div>

                    </div>

                    <div class="teacher-card">

                        <div class="teacher-image">
                            <img src="{{ asset('image/guru/guru9.jpeg') }}">
                        </div>

                        <div class="teacher-content">
                            <span class="teacher-position">
                                Wakil Kesiswaan
                            </span>

                            <h3>
                                Zenal Arifin,S.Pd
                            </h3>
                        </div>

                    </div>

                </div>

                <div class="teacher-line"></div>

                <!-- ================= GURU ================= -->
                <div class="section-teacher-title">
                    Guru Pengajar
                </div>

                <div class="teacher-grid">

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru1.jpeg') }}">
                        <h5>D.Suhaeri,S.PdI,M.Pd</h5>
                        <span>Guru PKN</span>
                    </div>

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru2.jpeg') }}">
                        <h5>Indri Sri Sundari,S.Si</h5>
                        <span>Guru Matematika</span>
                    </div>

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru7.jpeg') }}">
                        <h5>Siti Jamilah,S.Pd</h5>
                        <span>Guru Inggris</span>
                    </div>

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru10.jpeg') }}">
                        <h5>Ai Siti Khoiriyah,S.Pd</h5>
                        <span>Guru PAI</span>
                    </div>

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru6.jpeg') }}">
                        <h5>Irmawan,S.Pd,S.H</h5>
                        <span>Kepala Jurusan</span>
                    </div>

                </div>

                <div class="teacher-line"></div>

                <!-- ================= STAFF ================= -->
                <div class="section-teacher-title">
                    Staff Sekolah
                </div>

                <div class="teacher-grid">

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/keamanan.jpeg') }}">
                        <h5>Andri Sopyan</h5>
                        <span>Keamanan</span>
                    </div>
                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru3.jpeg') }}">
                        <h5>Fika Tanduwinata</h5>
                        <span>Tata Usaha</span>
                    </div>

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru5.jpeg') }}">
                        <h5>Neno Rogayah,S.IP</h5>
                        <span>Bendahara</span>
                    </div>

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/operator_1.jpeg') }}">
                        <h5>Wildan Nurmansyah,S.Pd</h5>
                        <span>Operator</span>
                    </div>

                    <div class="mini-teacher-card">
                        <img src="{{ asset('image/guru/guru8.jpeg') }}">
                        <h5>Slamet Wiradi</h5>
                        <span>Ketua Kebersihan</span>
                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
