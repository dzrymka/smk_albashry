@extends('layout.kurikulum_layout')

@section('title', 'Jurusan')

@section('header', 'Program Jurusan')

@section('subtitle', 'Informasi jurusan SMK AL-BASHRY')

@section('content')

    <section class="jurusan-page">

        <div class="row g-4">

            <!-- TKJ -->
            <div class="col-lg-4">
                <div class="jurusan-modern-card">

                    <div class="jurusan-icon">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>

                    <h3>TKJ</h3>

                    <p>
                        Teknik Komputer dan Jaringan mempelajari jaringan,
                        server, mikrotik, dan infrastruktur IT modern.
                    </p>

                </div>
            </div>

            <!-- RPL -->
            <div class="col-lg-4">
                <div class="jurusan-modern-card">

                    <div class="jurusan-icon">
                        <i class="fa-solid fa-code"></i>
                    </div>

                    <h3>RPL</h3>

                    <p>
                        Rekayasa Perangkat Lunak fokus pada pemrograman,
                        website, aplikasi mobile, dan sistem informasi.
                    </p>

                </div>
            </div>

            <!-- MM -->
            <div class="col-lg-4">
                <div class="jurusan-modern-card">

                    <div class="jurusan-icon">
                        <i class="fa-solid fa-photo-film"></i>
                    </div>

                    <h3>Multimedia</h3>

                    <p>
                        Multimedia mempelajari desain grafis,
                        editing video, animasi, dan content creator.
                    </p>

                </div>
            </div>

        </div>

    </section>

@endsection
