<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK YASIFA PALABUHANRATU</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow-sm">
        <div class="container">
            <!-- Logo Sekolah -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('image/contohlogo.png') }}" alt="Logo SMK Yasifa" class="logo-sekolah">
                <div class="ms-3">
                    <h5 class="mb-0 fw-bold">SMK YASIFA</h5>
                    <small>PALABUHANRATU</small>
                </div>
            </a>

            <!-- Toggle Button for Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- ms-auto menggeser menu ke kanan maksimal -->
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Jurusan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Kontak</a>
                    </li>
                    <!-- Input Search -->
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
                Selamat Datang di SMK YASIFA PALABUHANRATU |
                Membangun Generasi Unggul, Kreatif, dan Siap Kerja
            </div>

        </div>
    </section>

    <!-- ================= SLIDER ================= -->
    <section class="hero-section">

        <div class="swiper hero-school-slider">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <img src="{{ asset('img/slider1.jpg') }}" alt="">
                    <div class="overlay"></div>

                    <div class="slider-content">
                        <h1>SMK YASIFA PALABUHANRATU</h1>
                        <p>Sekolah Modern dan Berprestasi</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <img src="{{ asset('img/slider2.jpg') }}" alt="">
                    <div class="overlay"></div>

                    <div class="slider-content">
                        <h1>SMK YASIFA PALABUHANRATU</h1>
                        <p>Mencetak Siswa Siap Kerja dan Berkualitas</p>
                    </div>
                </div>

            </div>

            <div class="swiper-pagination"></div>
        </div>

    </section>

    <!-- ================= INFO SEKOLAH ================= -->
    <section class="school-info py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Informasi Sekolah</h2>
                <p class="section-subtitle">
                    Sekolah kejuruan modern dengan pendidikan berkualitas
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="info-card">
                        <h4>Visi</h4>
                        <p>
                            Menjadi sekolah unggulan yang menghasilkan lulusan
                            profesional dan berkarakter.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <h4>Misi</h4>
                        <p>
                            Mengembangkan pendidikan berbasis teknologi dan industri.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <h4>Jurusan</h4>
                        <p>
                            RPL, TKJ, Multimedia, Akuntansi dan lainnya.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= BERITA ================= -->

    <section class="news-section py-5">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Berita Sekolah</h2>

                <p class="section-subtitle">
                    Informasi dan kegiatan terbaru SMK Yasifa
                </p>
            </div>

            <div class="swiper news-slider">

                <div class="swiper-wrapper">

                    <!-- BERITA 1 -->
                    <div class="swiper-slide">

                        <div class="news-card">

                            <img src="{{ asset('img/news1.jpg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    09 Mei 2026
                                </small>

                                <h5>
                                    Kegiatan Sekolah
                                </h5>

                                <p>
                                    Kegiatan pembelajaran dan pengembangan siswa terbaru.
                                </p>

                                <a href="#" class="btn btn-news">
                                    Baca Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                    <!-- BERITA 2 -->
                    <div class="swiper-slide">

                        <div class="news-card">

                            <img src="{{ asset('img/news2.jpg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    10 Mei 2026
                                </small>

                                <h5>
                                    Study Tour Industri
                                </h5>

                                <p>
                                    Kegiatan kunjungan industri siswa kelas XII.
                                </p>

                                <a href="#" class="btn btn-news">
                                    Baca Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                    <!-- BERITA 3 -->
                    <div class="swiper-slide">

                        <div class="news-card">

                            <img src="{{ asset('img/news3.jpg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    11 Mei 2026
                                </small>

                                <h5>
                                    Lomba Kompetensi
                                </h5>

                                <p>
                                    Siswa SMK Yasifa berhasil meraih juara tingkat kabupaten.
                                </p>

                                <a href="#" class="btn btn-news">
                                    Baca Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                    <!-- BERITA 4 -->
                    <div class="swiper-slide">

                        <div class="news-card">

                            <img src="{{ asset('img/news4.jpg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    12 Mei 2026
                                </small>

                                <h5>
                                    Seminar Teknologi
                                </h5>

                                <p>
                                    Seminar teknologi digital bersama praktisi industri.
                                </p>

                                <a href="#" class="btn btn-news">
                                    Baca Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                    <!-- BERITA 5 -->
                    <div class="swiper-slide">

                        <div class="news-card">

                            <img src="{{ asset('img/news5.jpg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    13 Mei 2026
                                </small>

                                <h5>
                                    Kegiatan Pramuka
                                </h5>

                                <p>
                                    Pelatihan kepemimpinan siswa melalui kegiatan pramuka.
                                </p>

                                <a href="#" class="btn btn-news">
                                    Baca Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

                <!-- PAGINATION -->
                <div class="swiper-pagination"></div>

            </div>

        </div>

    </section>
    <!-- ================= AGENDA & PENGUMUMAN ================= -->
    <section class="agenda-section py-5">
        <div class="container">

            <div class="row g-4 align-items-stretch">

                <!-- LEFT AGENDA -->
                <div class="col-lg-3">

                    <div class="agenda-side-box h-100">

                        <div class="agenda-title">
                            Agenda Terbaru
                        </div>

                        <h2 class="agenda-main-title">
                            Bedah Buku Delayota
                        </h2>

                        <table class="agenda-table">

                            <tr>
                                <td>Hari</td>
                                <td>Jumat</td>
                            </tr>

                            <tr>
                                <td>Tanggal</td>
                                <td>08 Mei 2026</td>
                            </tr>

                            <tr>
                                <td>Jam</td>
                                <td>08:01</td>
                            </tr>

                        </table>

                        <a href="#" class="lihat-semua">
                            Lihat Semua
                        </a>

                    </div>

                </div>

                <!-- CENTER CONTENT -->
                <div class="col-lg-6">

                    <div class="agenda-center-box">

                        <img src="{{ asset('img/news1.jpg') }}" alt="">

                        <div class="agenda-overlay">

                            <div class="agenda-badge">
                                4 Mei 2026
                            </div>

                            <h2>
                                SISTEM PENERIMAAN MURID BARU
                                SMK YASIFA PALABUHANRATU
                                TAHUN 2026
                            </h2>

                            <p>
                                Jadwal kegiatan penerimaan murid baru
                                SMK Yasifa Palabuhanratu tahun ajaran 2026/2027.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- RIGHT PENGUMUMAN -->
                <div class="col-lg-3">

                    <div class="agenda-side-box h-100">

                        <div class="agenda-title">
                            Pengumuman
                        </div>

                        <div class="pengumuman-item">
                            <span>Terbit : 30 April 2026 -</span>

                            <a href="#">
                                Upacara Bendera 2 Mei 2026
                            </a>
                        </div>

                        <div class="pengumuman-item">
                            <span>Terbit : 15 Februari 2026 -</span>

                            <a href="#">
                                Pemberitahuan Pelaksanaan Pembelajaran
                            </a>
                        </div>

                        <div class="pengumuman-item">
                            <span>Terbit : 21 Desember 2025 -</span>

                            <a href="#">
                                Libur Semester Ganjil
                            </a>
                        </div>

                        <div class="pengumuman-item">
                            <span>Terbit : 24 Juni 2024 -</span>

                            <a href="#">
                                Edaran Libur Semester
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- ================= GURU ================= -->
    <section class="teacher-section py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Informasi Guru</h2>
                <p class="section-subtitle">
                    Guru profesional dan berpengalaman
                </p>
            </div>

            <div class="swiper teacher-slider">

                <div class="swiper-wrapper">

                    <!-- Guru 1 -->
                    <div class="swiper-slide">
                        <div class="teacher-card" data-bs-toggle="modal" data-bs-target="#guruModal1">

                            <img src="{{ asset('img/guru1.jpg') }}" alt="">

                            <div class="teacher-info">
                                <h5>Budi Santoso</h5>
                                <p>Guru RPL</p>
                            </div>

                        </div>
                    </div>

                    <!-- Guru 2 -->
                    <div class="swiper-slide">
                        <div class="teacher-card" data-bs-toggle="modal" data-bs-target="#guruModal2">

                            <img src="{{ asset('img/guru2.jpg') }}" alt="">

                            <div class="teacher-info">
                                <h5>Siti Rahma</h5>
                                <p>Guru TKJ</p>
                            </div>

                        </div>
                    </div>

                    <!-- Guru 3 -->
                    <div class="swiper-slide">
                        <div class="teacher-card">

                            <img src="{{ asset('img/guru3.jpg') }}" alt="">

                            <div class="teacher-info">
                                <h5>Andi Saputra</h5>
                                <p>Guru Multimedia</p>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>
    <!-- ================= TEACHER BANNER ================= -->

    <section class="teacher-banner-section">

        <div class="container">

            <div class="teacher-banner-box">

                <!-- LEFT CONTENT -->
                <div class="teacher-banner-left">

                    <span class="teacher-label">
                        Daftar Guru
                    </span>

                    <h2>
                        Guru SMK Yasifa <br>
                        Palabuhanratu
                    </h2>

                    <div class="teacher-line"></div>

                    <p>
                        Yukk teman-teman kita kenalan dulu dengan
                        guru yang ada di SMK ini.
                    </p>

                </div>

                <!-- RIGHT CONTENT -->
                <div class="teacher-banner-right">

                    <img src="{{ asset('img/guru-banner.png') }}" alt="Guru Banner">

                </div>

            </div>

        </div>

    </section>
    <!-- ================= BLOG GURU ================= -->
    <section class="blog-guru-section py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Blog Guru</h2>
            </div>

            <div class="swiper blog-slider">

                <div class="swiper-wrapper">
                    <!-- BUTTON -->
                    <div class="swiper-button-next blog-next"></div>
                    <div class="swiper-button-prev blog-prev"></div>

                    <!-- PAGINATION -->
                    <div class="swiper-pagination blog-pagination"></div>
                    <div class="swiper-slide">
                        <div class="blog-card">
                            <img src="{{ asset('img/blog1.jpg') }}" alt="">

                            <div class="blog-content">
                                <h5>Pentingnya Teknologi di Era Modern</h5>
                                <p>Artikel dari guru RPL mengenai perkembangan teknologi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="blog-card">
                            <img src="{{ asset('img/blog2.jpg') }}" alt="">

                            <div class="blog-content">
                                <h5>Tips Belajar Networking</h5>
                                <p>Panduan belajar jaringan komputer untuk siswa.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- ================= PRESTASI ================= -->
    <section class="prestasi-section py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Prestasi Sekolah</h2>
            </div>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="prestasi-card">
                        🏆
                        <h4>Juara 1 LKS</h4>
                        <p>Tingkat Provinsi</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="prestasi-card">
                        🥇
                        <h4>Olimpiade IT</h4>
                        <p>Tingkat Nasional</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="prestasi-card">
                        ⚽
                        <h4>Futsal Champion</h4>
                        <p>Tingkat Kabupaten</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="prestasi-card">
                        🎨
                        <h4>Desain Grafis</h4>
                        <p>Tingkat Regional</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= FASILITAS ================= -->
    <section class="facility-section py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Fasilitas Sekolah</h2>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="facility-card">
                        <img src="{{ asset('img/lab.jpg') }}" alt="">
                        <h5>Lab Komputer</h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="facility-card">
                        <img src="{{ asset('img/perpus.jpg') }}" alt="">
                        <h5>Perpustakaan</h5>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="facility-card">
                        <img src="{{ asset('img/lapangan.jpg') }}" alt="">
                        <h5>Lapangan Olahraga</h5>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= GALERI ================= -->
    <section class="gallery-section py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Galeri Kegiatan</h2>
            </div>

            <div class="row g-3">

                <div class="col-md-3">
                    <img src="{{ asset('img/gallery1.jpg') }}" class="gallery-img">
                </div>

                <div class="col-md-3">
                    <img src="{{ asset('img/gallery2.jpg') }}" class="gallery-img">
                </div>

                <div class="col-md-3">
                    <img src="{{ asset('img/gallery3.jpg') }}" class="gallery-img">
                </div>

                <div class="col-md-3">
                    <img src="{{ asset('img/gallery4.jpg') }}" class="gallery-img">
                </div>

            </div>

        </div>
    </section>

    <!-- ================= VIDEO ================= -->
    <section class="video-section py-5">
        <div class="container text-center">

            <h2 class="section-title mb-4">Video Profil Sekolah</h2>

            <div class="video-wrapper">
                <iframe width="100%" height="500" src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                    title="YouTube video player" frameborder="0" allowfullscreen>
                </iframe>
            </div>

        </div>
    </section>
    <!-- ================= LOKASI ================= -->
    <section class="school-location-contact py-5">

        <div class="container">

            <div class="row g-5">

                <div class="col-lg-6">
                    <h3>Lokasi Sekolah</h3>

                    <p>
                        Jl. Contoh Alamat SMK Yasifa Palabuhanratu
                    </p>

                    <iframe src="https://www.google.com/maps/embed?" width="100%" height="300" style="border:0;"
                        allowfullscreen="" loading="lazy">
                    </iframe>
                </div>

                <div class="col-lg-6">
                    <h3>Kontak Sekolah</h3>

                    <ul class="contact-list">
                        <li>Email : info@smkyasifa.sch.id</li>
                        <li>Telepon : 0812-3456-7890</li>
                        <li>WhatsApp : 0812-3456-7890</li>
                    </ul>
                </div>

            </div>

        </div>

    </section>

    <!-- ================= FLOATING BUTTON ================= -->
    <a href="https://wa.me/6281234567890" class="floating-btn wa-btn">
        WA
    </a>

    <a href="#" class="floating-btn contact-btn">
        ☎
    </a>

    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">
                © 2026 SMK YASIFA PALABUHANRATU - All Rights Reserved
            </p>
        </div>
    </footer>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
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

        // NEWS SLIDER
        new Swiper('.news-slider', {

            loop: true,

            spaceBetween: 30,

            autoplay: {
                delay: 3500,
            },

            pagination: {
                el: '.news-slider .swiper-pagination',
                clickable: true,
            },

            navigation: {
                nextEl: '.news-slider .swiper-button-next',
                prevEl: '.news-slider .swiper-button-prev',
            },

            breakpoints: {

                0: {
                    slidesPerView: 1
                },

                768: {
                    slidesPerView: 2
                },

                1200: {
                    slidesPerView: 3
                }

            }

        });

        // TEACHER SLIDER
        new Swiper('.teacher-slider', {

            loop: true,

            spaceBetween: 30,

            autoplay: {
                delay: 3500,
            },

            pagination: {
                el: '.teacher-pagination',
                clickable: true,
            },

            navigation: {
                nextEl: '.teacher-next',
                prevEl: '.teacher-prev',
            },

            breakpoints: {

                0: {
                    slidesPerView: 1
                },

                768: {
                    slidesPerView: 2
                },

                1400: {
                    slidesPerView: 3
                }

            }

        });

        // BLOG SLIDER
        new Swiper('.blog-slider', {

            loop: true,

            spaceBetween: 30,

            autoplay: {
                delay: 4000,
            },

            pagination: {
                el: '.blog-pagination',
                clickable: true,
            },

            navigation: {
                nextEl: '.blog-next',
                prevEl: '.blog-prev',
            },

            breakpoints: {

                0: {
                    slidesPerView: 1
                },

                768: {
                    slidesPerView: 2
                },

                1400: {
                    slidesPerView: 3
                }

            }

        });
    </script>

</body>

</html>
