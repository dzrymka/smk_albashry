<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK AL-BASHRY PALABUHANRATU</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
                        <a class="nav-link active" href="#home">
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

                    <!-- BERITA -->
                    <li class="nav-item">
                        <a class="nav-link" href="#informasi">
                            Jurusan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#berita">
                            Berita
                        </a>
                    </li>

                    <!-- GALERI -->
                    <li class="nav-item">
                        <a class="nav-link" href="#galeri">
                            Galeri
                        </a>
                    </li>

                    <!-- KONTAK -->
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">
                            Kontak
                        </a>
                    </li>

                    <!-- BUTTON LOGIN -->
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="login-navbar-btn">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            Login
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

    <!-- HOME -->
    <section class="hero-section" id="home">

        <div class="swiper hero-school-slider">
            <div class="swiper-wrapper">

                <!-- SLIDE 1 -->
                <div class="swiper-slide">
                    <img src="{{ asset('image/landing_1.webp') }}" alt="Landing 1">

                    <div class="overlay"></div>
                </div>

                <!-- SLIDE 2 -->
                <div class="swiper-slide">
                    <img src="{{ asset('image/landing_2.png') }}" alt="Landing 2">

                    <div class="overlay"></div>
                </div>

            </div>

            <!-- PAGINATION -->
            <div class="swiper-pagination"></div>

        </div>

    </section>

    <!-- ================= INFO SEKOLAH ================= -->
    <section class="school-info py-5" id="informasi">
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
    <section class="news-section py-5" id="berita">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Berita Sekolah</h2>

                <p class="section-subtitle">
                    Informasi dan kegiatan terbaru SMK AL-BASHRY
                </p>
            </div>

            <div class="swiper news-slider">

                <div class="swiper-wrapper">

                    <!-- BERITA 1 -->
                    <div class="swiper-slide">

                        <div class="news-card">

                            <img src="{{ asset('image/kegiatan/foto-foto.jpeg') }}" alt="">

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

                            <img src="{{ asset('image/kegiatan/foto-foto.jpeg') }}" alt="">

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

                            <img src="{{ asset('image/kegiatan/foto-foto.jpeg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    11 Mei 2026
                                </small>

                                <h5>
                                    Lomba Kompetensi
                                </h5>

                                <p>
                                    Siswa SMK AL-BASHRY berhasil meraih juara tingkat kabupaten.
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

                            <img src="{{ asset('image/kegiatan/foto-foto.jpeg') }}" alt="">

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
                        Guru SMK AL-BASHRY <br>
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

                    <img src="{{ asset('image/banner_guru/guru1.png') }}" alt="Guru Banner">

                </div>

            </div>

        </div>

    </section>

    <!-- ================= GURU ================= -->
    <section class="teacher-section py-5">
        <div class="container-fluid teacher-container">

            <div class="text-center mb-5">
                <h2 class="section-title">Informasi Guru</h2>
                <p class="section-subtitle">
                    Guru profesional dan berpengalaman
                </p>
            </div>

            <div class="teacher-main-wrapper">

                <!-- ================= KEPALA SEKOLAH ================= -->
                <div class="principal-side">

                    <div class="principal-card">

                        <!-- FOTO -->
                        <div class="principal-image">
                            <img src="{{ asset('image/guru/kepala_sekolah.jpeg') }}" alt="Kepala Sekolah">
                        </div>

                        <!-- INFO -->
                        <div class="principal-info">

                            <h3>Saepuloh.</h3>
                            <span>Kepala Sekolah</span>

                            <h4>SAMBUTAN KEPALA SEKOLAH</h4>

                            <p>
                                Assalamu'alaikum warahmatullahi
                                wabarakaatuhAlhamdulillahirabbil 'aalamiin.
                                Salam Bahagia.... Kita panjatkan puji syukur..
                            </p>

                            <a href="#" class="principal-btn">
                                selengkapnya
                            </a>

                        </div>

                    </div>

                </div>

                <!-- ================= SLIDER GURU ================= -->
                <div class="teacher-slider-side">

                    <div class="swiper teacher-slider">

                        <div class="swiper-wrapper">

                            <!-- Guru 1 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru1.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Budi Santoso</h5>
                                        <p>Guru RPL</p>
                                    </div>

                                </div>
                            </div>

                            <!-- Guru 2 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru2.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Siti Rahma</h5>
                                        <p>Guru TKJ</p>
                                    </div>

                                </div>
                            </div>

                            <!-- Guru 3 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru3.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Andi Saputra</h5>
                                        <p>Guru Multimedia</p>
                                    </div>

                                </div>
                            </div>

                            <!-- Guru 4 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru4.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Suhendi Hedi</h5>
                                        <p>Guru Informasi</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 4 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru5.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Suhendi Hedi</h5>
                                        <p>Guru Informasi</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 4 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru2.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Suhendi Hedi</h5>
                                        <p>Guru Informasi</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 4 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru1.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Suhendi Hedi</h5>
                                        <p>Guru Informasi</p>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- ================= BLOG GURU ================= -->
    <section class="blog-teacher-section py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Blog Guru</h2>
            </div>

            <div class="swiper blog-slider">

                <div class="swiper-wrapper">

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
                    <div class="swiper-slide">
                        <div class="blog-card">
                            <img src="{{ asset('img/blog2.jpg') }}" alt="">

                            <div class="blog-content">
                                <h5>Tips Belajar Networking</h5>
                                <p>Panduan belajar jaringan komputer untuk siswa.</p>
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
                    <div class="swiper-slide">
                        <div class="blog-card">
                            <img src="{{ asset('img/blog2.jpg') }}" alt="">

                            <div class="blog-content">
                                <h5>Tips Belajar Networking</h5>
                                <p>Panduan belajar jaringan komputer untuk siswa.</p>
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

    <!-- ================= AGENDA & PENGUMUMAN ================= -->
    <section class="agenda-modern-section">

        <div class="container">

            <h2 class="agenda-modern-title">
                agenda terbaru
            </h2>

            <div class="agenda-flow">

                <!-- ITEM 1 -->
                <div class="agenda-item item1">
                    <div class="agenda-circle">
                        1
                    </div>

                    <h3>Solat Jum'at berjamaah bertepat dimasjid utama sekolah</h3>
                </div>

                <!-- ITEM 2 -->
                <div class="agenda-item item2">
                    <div class="agenda-circle">
                        2
                    </div>

                    <h3>Solat Idul adha berjamaah yang akan di laksanakan di masjid sekolah</h3>
                </div>

                <!-- ITEM 3 -->
                <div class="agenda-item item3">
                    <div class="agenda-circle">
                        3
                    </div>

                    <h3>berkurban bersama yang akan dilaksanakan sehabis solat Idul Adha</h3>
                </div>

                <!-- ITEM 4 -->
                <div class="agenda-item item4">
                    <div class="agenda-circle">
                        4
                    </div>

                    <h3>Membagikan hasil kurban sekolah</h3>
                </div>

                <!-- ITEM 5 -->
                <div class="agenda-item item5">
                    <div class="agenda-circle active">
                        5
                    </div>

                    <h3>Berdoa bersama sehabis solat dhuha bersama</h3>
                </div>

                <a href="#" class="lihat-semua-modern">
                    Lihat semua
                </a>

            </div>

        </div>

    </section>

    <!-- ================= FASILITAS & GALERI ================= -->
    <section class="facility-gallery-section py-5" id="galeri">
        <div class="container">

            <div class="row g-5">

                <!-- ================= FASILITAS ================= -->
                <div class="col-lg-6">

                    <div class="text-center mb-5">
                        <h2 class="section-title">Fasilitas Sekolah</h2>
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="facility-card">
                                <img src="{{ asset('image/fasilitas/lab_komputer.jpeg') }}" alt="">
                                <h5>Lab Komputer</h5>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="facility-card">
                                <img src="{{ asset('image/fasilitas/perpustakaan.jpeg') }}" alt="">
                                <h5>Perpustakaan</h5>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="facility-card">
                                <img src="{{ asset('image/fasilitas/lapangan_olahraga.jpeg') }}" alt="">
                                <h5>Lapangan Olahraga</h5>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ================= GALERI ================= -->
                <div class="col-lg-6">

                    <div class="text-center mb-5">
                        <h2 class="section-title">Galeri Kegiatan</h2>
                    </div>

                    <div class="row g-3">

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/foto-foto.jpeg') }}" class="gallery-img">
                        </div>

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/belajar_kimia.jpeg') }}" class="gallery-img">
                        </div>

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/belajar_diperpustakaan.jpeg') }}" class="gallery-img">
                        </div>

                        <div class="col-6">
                            <img src="{{ asset('image/kegiatan/kelulusan_sekolah.jpeg') }}" class="gallery-img">
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= PRESTASI ================= -->
    <section class="prestasi-section">
        <div class="container">
            <div class="row align-items-center">

                <!-- KIRI -->
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="prestasi-content">
                        <h2 class="prestasi-title">Prestasi</h2>

                        <p class="prestasi-desc">
                            Berikut Beragam Prestasi dari SMA Negeri 8 Yogyakarta.
                        </p>

                        <a href="#" class="prestasi-btn">
                            Lihat Semua
                        </a>
                    </div>
                </div>

                <!-- KANAN -->
                <div class="col-lg-7">
                    <div class="prestasi-list">

                        <!-- CARD 1 -->
                        <div class="prestasi-item">
                            <div class="prestasi-text">
                                <h4>Kompetesi Bahasa Dan Sastra Dinas Kebudayaan Kota Yogyakarta 2025</h4>
                            </div>

                            <div class="prestasi-image">
                                <img src="images/prestasi1.png" alt="">
                            </div>
                        </div>

                        <!-- CARD 2 -->
                        <div class="prestasi-item">
                            <div class="prestasi-text">
                                <h4>
                                    Festival Lomba Seni Dan Sastra Siswa Nasional (FLS3N)
                                </h4>

                                <span>TINGKAT NASIONAL TAHUN 2025</span>
                            </div>

                            <div class="prestasi-image">
                                <img src="images/prestasi2.png" alt="">
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- WAVE -->
        <div class="wave-bottom">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#f8f8f8"
                    d="M0,64L40,69.3C80,75,160,85,240,74.7C320,64,400,32,480,32C560,32,640,64,720,74.7C800,85,880,75,960,64C1040,53,1120,43,1200,48C1280,53,1360,75,1400,85.3L1440,96L1440,120L0,120Z">
                </path>
            </svg>
        </div>
    </section>

    <!-- ================= VIDEO ================= -->
    <section class="video-section py-5">
        <div class="container text-center">

            <h2 class="section-title mb-4">
                Video Profil Sekolah
            </h2>

            <div class="video-wrapper">

                <iframe width="100%" height="500" src="https://www.youtube.com/embed/zdGLHEPlRBc"
                    title="Video Profil Sekolah" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>

            </div>

        </div>
    </section>

    <!-- ================= LOKASI ================= -->
    <section class="school-location-contact py-5" id="kontak">

        <div class="container">

            <div class="row g-5">

                <div class="col-lg-6">
                    <h3>Lokasi Sekolah</h3>

                    <p>
                        Jl. Contoh Alamat SMK AL-BASHRY Palabuhanratu
                    </p>

                    <iframe src="https://www.google.com/maps/embed?" width="100%" height="300" style="border:0;"
                        allowfullscreen="" loading="lazy">
                    </iframe>
                </div>

                <div class="col-lg-6">
                    <h3>Kontak Sekolah</h3>

                    <ul class="contact-list">
                        <li>Email : info@smkal-bashry.sch.id</li>
                        <li>Telepon : 0812-3456-7890</li>
                        <li>WhatsApp : 0812-3456-7890</li>
                    </ul>
                </div>

            </div>

        </div>

    </section>

    <!-- ================= FLOATING MENU ================= -->

    <div class="floating-menu">

        <!-- BUBBLE TEXT -->
        <div class="float-bubble">
            <span>Informasi lebih lanjut</span>
            <small>Hubungi kami</small>
        </div>

        <!-- BUTTON UTAMA -->
        <button class="main-float-btn" id="toggleFloat">

            <i class="fa-solid fa-comments"></i>

        </button>

        <!-- ITEM WHATSAPP -->
        <a href="https://wa.me/6281234567890" target="_blank" class="float-item wa-item">

            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="">

        </a>

        <!-- ITEM EMAIL -->
        <a href="mailto:info@sekolah.com" class="float-item mail-item">

            ✉

        </a>

    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">
                © 2026 SMK AL-BASHRY PALABUHANRATU - All Rights Reserved
            </p>
        </div>
    </footer>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const sections = document.querySelectorAll("section");
        const navLinks = document.querySelectorAll(".nav-link");

        window.addEventListener("scroll", () => {

            let current = "";

            sections.forEach(section => {

                const sectionTop = section.offsetTop - 150;
                const sectionHeight = section.clientHeight;

                if (pageYOffset >= sectionTop) {
                    current = section.getAttribute("id");
                }

            });

            navLinks.forEach(link => {

                link.classList.remove("active");

                if (link.getAttribute("href") === `#${current}`) {
                    link.classList.add("active");
                }

            });

        });
    </script>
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

            centeredSlides: false,

            spaceBetween: 10,

            autoplay: {
                delay: 3500,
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


        // BLOG SLIDER
        new Swiper('.blog-slider', {

            loop: true,

            spaceBetween: 30,

            autoplay: {
                delay: 4000,
            },

            breakpoints: {

                0: {
                    slidesPerView: 1
                },

                1200: {
                    slidesPerView: 1.4
                }

            }

        });


        const toggleBtn = document.getElementById('toggleFloat');
        const floatingMenu = document.querySelector('.floating-menu');

        toggleBtn.addEventListener('click', () => {
            floatingMenu.classList.toggle('active');
        });
    </script>
    <script>
        let lastScroll = 0;

        const navbar = document.querySelector('.custom-navbar');
        const topInfo = document.querySelector('.top-info');

        window.addEventListener('scroll', () => {

            const currentScroll = window.pageYOffset;

            // EFFECT BACKGROUND NAVBAR
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            // SCROLL DOWN = HIDE
            if (currentScroll > lastScroll && currentScroll > 120) {

                navbar.classList.add('hide-navbar');
                topInfo.classList.add('hide-top-info');

            } else {

                navbar.classList.remove('hide-navbar');
                topInfo.classList.remove('hide-top-info');
            }

            lastScroll = currentScroll;

        });
    </script>
</body>

</html>
