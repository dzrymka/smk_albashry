<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/profil_layout.css') }}">

</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow-sm">
        <div class="container">
            <!-- Logo Sekolah -->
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
                        <a class="nav-link" href="/">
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

                    <!-- JURUSAN -->
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Jurusan
                        </a>
                    </li>

                    <!-- BERITA -->
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Berita
                        </a>
                    </li>

                    <!-- GALERI -->
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Galeri
                        </a>
                    </li>

                    <!-- KONTAK -->
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Kontak
                        </a>
                    </li>

                    <!-- SEARCH -->
                    <li class="nav-item ms-lg-4">
                        <input type="text" class="form-control search-input" placeholder="Search...">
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

            <div class="welcome-text">
                Selamat Datang di SMK AL-BASHRY PALABUHANRATU |
                Membangun Generasi Unggul, Kreatif, dan Siap Kerja
            </div>

        </div>
    </section>
    <!-- ================= CONTENT ================= -->

    <div class="main-wrapper">

        <section class="profile-section">

            <div class="container">

                <div class="profile-card">

                    <h1 class="page-title">
                        @yield('header')
                    </h1>

                    <p class="page-subtitle">
                        @yield('subtitle')
                    </p>

                    @yield('content')

                </div>

            </div>

        </section>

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
