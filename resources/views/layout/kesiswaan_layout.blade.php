<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/kesiswaan_layout.css') }}">

</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('image/contohlogo.png') }}" alt="Logo SMK AL-BASHRY" class="logo-sekolah">
                <div class="ms-3">
                    <h5 class="mb-0 fw-bold">SMK AL-BASHRY</h5>
                    <small>PALABUHANRATU</small>
                </div>
            </a>

            <!-- Toggle Button for Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <!-- HOME -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <!-- PROFIL DROPDOWN -->
                    <li class="nav-item dropdown-custom">

                        <a class="nav-link dropdown-toggle-custom" href="#">
                            Profil
                            <i class="bi bi-chevron-down dropdown-icon"></i>
                        </a>

                        <!-- DROPDOWN MENU -->
                        <ul class="dropdown-menu-custom">

                            <li>
                                <a href="{{ route('struktur.organisasi') }}">
                                    Struktur Organisasi
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('lambang.sekolah') }}">
                                    Lambang Sekolah
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('sarana.prasarana') }}">
                                    Sarana Prasarana
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('akreditasi') }}">
                                    Akreditasi
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item dropdown-custom">

                        <a class="nav-link dropdown-toggle-custom" href="#">
                            Kurikulum
                            <i class="bi bi-chevron-down dropdown-icon"></i>
                        </a>

                        <ul class="dropdown-menu-custom">

                            <li>
                                <a href="{{ route('jurusan') }}">
                                    Jurusan
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('info_kurikulum') }}">
                                    Info Kurikulum
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('kaidah_akademik') }}">
                                    Kaidah Akademik
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('program_keahlian') }}">
                                    Program Keahlian
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- BERITA -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#berita">
                            Berita
                        </a>
                    </li>

                    <!--Menu-->
                    <li class="nav-item dropdown-custom">

                        <a class="nav-link dropdown-toggle-custom" href="#">
                            Menu
                            <i class="bi bi-chevron-down dropdown-icon"></i>
                        </a>

                        <ul class="dropdown-menu-custom">

                            <li>
                                <a href="{{ route('kegiatan.sekolah') }}">
                                    Kegiatan Sekolah
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('program.sekolah') }}">
                                    Program Sekolah
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('teaching.factory') }}">
                                    Teaching Factory
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('program.inovasi') }}">
                                    Program Inovasi
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('bisnis.center') }}">
                                    Program Bisnis Center
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('pengembangan.sekolah') }}">
                                    Pengembangan Sekolah
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- KONTAK -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#kontak">
                            Kontak
                        </a>
                    </li>

                    <!-- KESISWAAN DROPDOWN -->
                    <li class="nav-item dropdown-custom">

                        <a class="nav-link active dropdown-toggle-custom" href="#">
                            Kesiswaan
                            <i class="bi bi-chevron-down dropdown-icon"></i>
                        </a>

                        <ul class="dropdown-menu-custom">

                            <li>
                                <a href="{{ route('prestasi.siswa') }}">
                                    Prestasi Siswa
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('informasi.peserta') }}">
                                    Informasi Peserta Didik
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('ekstrakurikuler') }}">
                                    Ekstrakurikuler
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('osis') }}">
                                    OSIS
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('beasiswa') }}">
                                    Beasiswa
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('pemetaan.jurusan') }}">
                                    Informasi Pemetaan Jurusan
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!--HUBUNGAN INDUSTRI-->
                    <li class="nav-item dropdown-custom">

                        <a class="nav-link dropdown-toggle-custom" href="#">
                            Hubungan Industri
                            <i class="bi bi-chevron-down dropdown-icon"></i>
                        </a>

                        <ul class="dropdown-menu-custom">

                            <li>
                                <a href="{{ route('jurusan') }}">
                                    Bursa Kerja
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('info_kurikulum') }}">
                                    Karir Center
                                </a>
                            </li>
                        </ul>

                    </li>

                    <li class="nav-item dropdown-custom">

                        <a class="nav-link dropdown-toggle-custom" href="#">
                            SPMB
                            <i class="bi bi-chevron-down dropdown-icon"></i>
                        </a>

                        <ul class="dropdown-menu-custom">

                            <li>
                                <a href="{{ route('ppdb') }}">
                                    PPDB
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- BUTTON LOGIN -->
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="login-navbar-btn">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            Login
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- ================= TOP INFO ================= -->
    <section class="top-info">
        <div class="container d-flex flex-wrap justify-content-between align-items-center">

            <div class="clock-section">
                <span id="clock"></span>
            </div>

            <div class="welcome-text"></div>

            <!-- SEARCH -->
            <div class="top-search-wrapper">
                <input type="text" class="form-control search-input" placeholder="Search informasi sekolah...">
            </div>

        </div>
    </section>

    <!-- ================= CONTENT ================= -->
    <div class="container py-5">
        @yield('content')
    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        © 2026 SMK AL BASHRY
    </footer>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const dropdown = document.querySelector(".dropdown-custom");

            dropdown.addEventListener("click", function() {

                if (window.innerWidth <= 991) {
                    dropdown.classList.toggle("active");
                }

            });

        });

        // CLOCK
        function updateClock() {
            const now = new Date();

            document.getElementById('clock').innerHTML =
                now.toLocaleString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
        }

        setInterval(updateClock, 1000);
        updateClock();

        // HERO SLIDER
        const swiper = new Swiper('.hero-school-slider', {

            loop: true,

            autoplay: {
                delay: 4000,
            },

            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },

        });
    </script>
</body>

</html>
