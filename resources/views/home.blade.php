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
                        <a class="nav-link active" href="{{ route('home') }}">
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
                                    Kalender Akademik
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
                        <a class="nav-link" href="#berita">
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
                        <a class="nav-link" href="#kontak">
                            Kontak
                        </a>
                    </li>

                    <!-- KESISWAAN DROPDOWN -->
                    <li class="nav-item dropdown-custom">

                        <a class="nav-link dropdown-toggle-custom" href="#">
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

    <!-- HOME -->
    <section class="hero-section" id="home">

        <div class="swiper hero-school-slider">
            <div class="swiper-wrapper">

                <!-- SLIDE 1 -->
                <div class="swiper-slide">
                    <img src="{{ asset('image/landing_1.webp') }}" alt="Landing 1">

                    <div class="overlay"></div>
                </div>

                {{-- <!-- SLIDE 2 -->
                <div class="swiper-slide">
                    <img src="{{ asset('image/landing_2.jpeg') }}" alt="Landing 2">

                    <div class="overlay"></div>
                </div> --}}

                <div class="swiper-slide">
                    <img src="{{ asset('image/landing_3.jpeg') }}" alt="Landing 3">

                    <div class="overlay"></div>
                </div>

            </div>

            <!-- PAGINATION -->

        </div>
        <div class="swiper-pagination"></div>

    </section>

    <!-- ================= INFO SEKOLAH ================= -->
    <section class="school-info py-5" id="informasi">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">
                    Informasi Sekolah
                </h2>

                <p class="section-subtitle">
                    Sekolah kejuruan modern berbasis teknologi dan islami
                </p>
            </div>

            <div class="row g-4 align-items-stretch">

                <div class="visi-misi-wrapper">

                    <!-- VISI -->
                    <div class="visi-box">

                        <div class="vm-title">
                            <i class="fa-solid fa-eye"></i>
                            Visi
                        </div>

                        <p>
                            Menjadi SMK unggulan berbasis teknologi,
                            berkarakter islami, kreatif, inovatif,
                            dan siap bersaing di era digital global.
                        </p>

                    </div>

                    <!-- MISI -->
                    <div class="misi-box">

                        <div class="vm-title orange">
                            <i class="fa-solid fa-bullseye"></i>
                            Misi
                        </div>

                        <div class="misi-list">

                            <div class="misi-item">
                                <span>01</span>
                                Menyelenggarakan pendidikan berbasis teknologi informasi.
                            </div>

                            <div class="misi-item">
                                <span>02</span>
                                Membentuk peserta didik kreatif dan disiplin.
                            </div>

                            <div class="misi-item">
                                <span>03</span>
                                Mengembangkan kompetensi siswa di bidang IT.
                            </div>

                        </div>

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

                            <img src="{{ asset('image/kegiatan/kegiatan2.jpeg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    09 Mei 2026
                                </small>

                                <h5>
                                    Kegiatan Di luar Sekolah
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

                            <img src="{{ asset('image/kegiatan/kegiatan_pasang_pc.jpeg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    10 Mei 2026
                                </small>

                                <h5>
                                    Kegiatan Sekolah
                                </h5>

                                <p>
                                    Kegiatan belajar memasang PC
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

                            <img src="{{ asset('image/kegiatan/belajar_komputer.jpeg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    11 Mei 2026
                                </small>

                                <h5>
                                    Kegiatan Sekolah
                                </h5>

                                <p>
                                    Siswa belajar mata pelajaran TIK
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

                            <img src="{{ asset('image/kegiatan/belajar_mengajar.jpeg') }}" alt="">

                            <div class="news-content">

                                <small class="news-date">
                                    12 Mei 2026
                                </small>

                                <h5>
                                    Kegiatan Belajar Mengajar
                                </h5>

                                <p>
                                    Siswa belajar seperti biasa dikelas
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

                            <img src="{{ asset('image/kegiatan/kegiatan_pramuka.jpeg') }}" alt="">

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

            </div>

        </div>
        <div class="swiper-pagination"></div>

    </section>

    <!-- ================= KETUA YAYASAN ================= -->
    <section class="foundation-section">

        <div class="container">

            <div class="foundation-wrapper">

                <!-- LEFT IMAGE -->
                <div class="foundation-image-side">

                    <div class="foundation-circle"></div>

                    <div class="foundation-main-image">
                        <img src="{{ asset('image/fasilitas/smk_albashry.jpeg') }}" alt="Sekolah">
                    </div>

                    <div class="foundation-small-image">
                        <img src="{{ asset('image/guru/ketua_yayasan.jpeg') }}" alt="Ketua Yayasan">
                    </div>

                    <div class="foundation-dots"></div>

                </div>

                <!-- RIGHT CONTENT -->
                <div class="foundation-content">

                    <span class="foundation-label">
                        KETUA YAYASAN
                    </span>

                    <h2>
                        Sambutan <span>Ketua</span><br>
                        Yayasan
                    </h2>

                    <span class="foundation-date">
                        01 Maret 2026
                    </span>

                    <p>
                        Assalamu’alaikum warahmatullahi wabarakatuh.
                        Selamat datang di website resmi SMK AL-BASHRY
                        Palabuhanratu. Semoga website ini dapat menjadi
                        media informasi, komunikasi, dan inspirasi untuk
                        seluruh siswa, guru, orang tua, dan masyarakat.
                    </p>

                    <div class="foundation-editor">
                        Editorial
                        <span>
                            Oleh : Prof.DR Suparman Kholil,MSc
                        </span>
                    </div>

                    <a href="#" class="foundation-btn">
                        Selengkapnya ↗
                    </a>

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

                            <h3>Budi Hartono,S.H.</h3>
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

                                    <img src="{{ asset('image/guru/guru2.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Indri Sri Sundari,S.Si.,</h5>
                                        <p>Guru Matematika</p>
                                    </div>

                                </div>
                            </div>

                            <!-- Guru psikolog -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/syane_dwi.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Dra.Hj.Syane Dwi Riyanti,M.Psi.,</h5>
                                        <p>Psikolog</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 2 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru1.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>D.Suhaeri,S.PdI,M.Pd.,</h5>
                                        <p>Guru PKN</p>
                                    </div>

                                </div>
                            </div>

                            <!-- Guru 3 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru3.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Fika Tanduwinata</h5>
                                        <p>Tata Usaha</p>
                                    </div>

                                </div>
                            </div>

                            <!-- Guru 4 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru4.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Sunengsih,S.Pd,M.M.,</h5>
                                        <p>Wakil Kurikulum</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 5 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru5.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Neno Rogayah,S.IP.,</h5>
                                        <p>Bendahara</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 6 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru6.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Irmawan,S.Pd,S.H.,</h5>
                                        <p>Kepala Jurusan</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 7 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru7.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Siti jamilah S.pd.,</h5>
                                        <p>Guru bahasa inggris</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 8 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru8.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Slamet Wiradi</h5>
                                        <p>Ketua Kebersihan</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 9 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru9.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Zenal Arifin S.pd.,</h5>
                                        <p>Waka kesiswaan</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 10 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/guru10.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Ai Siti Kjoiriyah S.pd.,</h5>
                                        <p>Guru PAI</p>
                                    </div>

                                </div>
                            </div>
                            <!-- Guru 11 -->
                            <div class="swiper-slide">
                                <div class="teacher-card">

                                    <img src="{{ asset('image/guru/operator_1.jpeg') }}" alt="">

                                    <div class="teacher-info">
                                        <h5>Wildan Nurmansyah S.pd.,</h5>
                                        <p>Operator</p>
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

    <!-- ================= LOCATION & CONTACT ================= -->
    <section class="school-location-contact py-5" id="kontak">

        <div class="container">

            <div class="section-header text-center mb-5">

                <span class="section-badge">
                    Hubungi Kami
                </span>

                <h2>
                    Lokasi & Kontak Sekolah
                </h2>

                <p>
                    Informasi alamat, lokasi sekolah, dan kontak resmi
                    SMK AL-BASHRY PALABUHANRATU.
                </p>

            </div>

            <div class="row align-items-center g-5">

                <!-- GOOGLE MAP -->
                <div class="col-lg-8">

                    <div class="map-card">

                        <iframe src="https://www.google.com/maps?q=SMK+AL-BASHRY+PALABUHANRATU&output=embed"
                            width="100%" height="520" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>

                    </div>

                </div>

                <!-- CONTACT -->
                <div class="col-lg-4">

                    <div class="contact-card">

                        <h3>
                            Kontak Sekolah
                        </h3>

                        <p class="contact-description">
                            Hubungi kami untuk informasi sekolah,
                            pendaftaran, dan layanan lainnya.
                        </p>

                        <ul class="contact-list">

                            <li>
                                <i class="fa-solid fa-location-dot"></i>

                                <span>
                                    Palabuhanratu, Sukabumi
                                </span>
                            </li>

                            <li>
                                <i class="fa-solid fa-envelope"></i>

                                <span>
                                    info@smkal-bashry.sch.id
                                </span>
                            </li>

                            <li>
                                <i class="fa-solid fa-phone"></i>

                                <span>
                                    0851-2636-1248
                                </span>
                            </li>

                            <li>
                                <i class="fa-brands fa-whatsapp"></i>

                                <span>
                                    0851-2636-1248
                                </span>
                            </li>

                        </ul>

                    </div>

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
        <a href="https://wa.me/6285126361248" target="_blank" class="float-item wa-item">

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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


        const toggleBtn = document.getElementById('toggleFloat');
        const floatingMenu = document.querySelector('.floating-menu');

        toggleBtn.addEventListener('click', () => {
            floatingMenu.classList.toggle('active');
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
        const heroSwiper = new Swiper('.hero-school-slider', {

            loop: true,

            speed: 1200,

            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },

            pagination: {
                el: '.hero-school-slider .swiper-pagination',
                clickable: true,
            },

        });

        // NEWS SLIDER
        const newsSwiper = new Swiper('.news-slider', {

            loop: true,

            speed: 1000,

            grabCursor: true,

            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },

            spaceBetween: 30,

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
        const teacherSwiper = new Swiper('.teacher-slider', {

            loop: true,
            loopedSlides: 7,
            watchSlidesProgress: true,

            speed: 1200,

            grabCursor: true,

            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },

            spaceBetween: 15,

            slidesPerView: 'auto',

            centeredSlides: false,

        });

        // BLOG SLIDER
        const blogSwiper = new Swiper('.blog-slider', {

            loop: true,
            loopedSlides: 6,
            watchSlidesProgress: true,

            speed: 1000,

            grabCursor: true,

            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            },

            spaceBetween: 18,

            slidesPerView: 1.3,

            breakpoints: {

                0: {
                    slidesPerView: 1
                },

                768: {
                    slidesPerView: 1.1
                },

                1200: {
                    slidesPerView: 1.5
                }

            }

        });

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
