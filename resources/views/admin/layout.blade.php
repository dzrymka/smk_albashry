<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/layout_user.css') }}">

</head>

<body>

    <nav class="navbar">

        <div class="nav-left">

            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('image/contohlogo.png') }}" alt="Logo SMK AL-BASHRY" class="logo-sekolah">
            </a>

            <div class="menu">

                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                    Beranda
                </a>

                {{-- MENU KHUSUS SISWA --}}
                @if (Auth::user()->role == 'calon_siswa')
                    <a href="{{ route('data.diri') }}" class="{{ request()->routeIs('data.diri') ? 'active' : '' }}">

                        Isi Data Diri
                    </a>

                    <a href="{{ route('keluhan') }}" class="{{ request()->routeIs('keluhan') ? 'active' : '' }}">

                        Pengajuan Keluhan
                    </a>
                @endif

                {{-- MENU KHUSUS ADMIN --}}
                @if (Auth::user()->role == 'admin')
                    <a href="{{ route('permission') }}" class="{{ request()->routeIs('permission') ? 'active' : '' }}">

                        Permission
                    </a>

                    <a href="{{ route('manajemen.akun') }}"
                        class="{{ request()->routeIs('manajemen.akun') ? 'active' : '' }}">

                        Manajemen Akun
                    </a>

                    <a href="{{ route('data.siswa') }}"
                        class="{{ request()->routeIs('data.siswa') ? 'active' : '' }}">

                        Data Siswa
                    </a>

                    <a href="{{ route('data.guru') }}" class="{{ request()->routeIs('data.guru') ? 'active' : '' }}">

                        Data Guru
                    </a>
                @endif

            </div>

        </div>

        <div class="profile-area">

            <button class="profile-btn" onclick="toggleDropdown()">

                <span>
                    {{ Auth::user()->name }}
                </span>

                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="profile-img">

            </button>

            <div class="dropdown" id="dropdownMenu">

                <h3>Profil Saya</h3>

                <div class="profile-info">

                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="dropdown-img">

                    <p>{{ Auth::user()->email }}</p>

                </div>

                @if (Auth::user()->role == 'calon_siswa')
                    <a href="{{ route('data.diri') }}">
                        <i class="fa-regular fa-user"></i>
                        Data Diri
                    </a>
                @endif

                @if (Auth::user()->role == 'calon_siswa')
                    <a href="{{ route('pengaturan') }}">
                        <i class="fa-solid fa-gear"></i>
                        Pengaturan Akun
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit" class="logout-btn">

                        <i class="fa-solid fa-right-from-bracket"></i>
                        Keluar

                    </button>

                </form>

            </div>

        </div>

    </nav>

    <section class="hero">

        <div class="hero-content">

            <h1>
                Selamat Datang,
                {{ Auth::user()->name }}
            </h1>

            <p>
                Sistem Informasi SMK AL-BASHRY
            </p>

        </div>

    </section>

    <div class="content">

        @yield('content')

    </div>

    <script>
        function toggleDropdown() {

            document
                .getElementById('dropdownMenu')
                .classList
                .toggle('show');

        }

        window.onclick = function(event) {

            if (!event.target.closest('.profile-area')) {

                document
                    .getElementById('dropdownMenu')
                    .classList
                    .remove('show');

            }

        }
    </script>

</body>

</html>
