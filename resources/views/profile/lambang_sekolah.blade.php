@extends('layout.profile_layout')

@section('title', 'Lambang Sekolah')

@section('header', 'Lambang Sekolah')

@section('subtitle', 'Makna dan filosofi lambang sekolah')

@section('content')

    <div class="row align-items-center g-5">

        <!-- LOGO -->
        <div class="col-lg-4 text-center">

            <img src="{{ asset('image/profile/lambang_sekolah.png') }}" class="img-fluid profile-image school-logo">

        </div>

        <!-- PENJELASAN -->
        <div class="col-lg-8">

            <div class="logo-description">

                <h2 class="logo-title">
                    Filosofi Lambang Sekolah
                </h2>

                <p>
                    Lambang SMK AL BASHRY merupakan simbol identitas sekolah
                    yang mencerminkan semangat pendidikan, kedisiplinan,
                    keimanan, dan pengembangan karakter siswa.
                </p>

                <p>
                    Warna biru melambangkan profesionalisme dan teknologi,
                    sedangkan warna putih melambangkan kejujuran dan ketulusan
                    dalam proses pembelajaran.
                </p>

                <p>
                    Bentuk lingkaran melambangkan persatuan dan kebersamaan
                    seluruh warga sekolah dalam membangun generasi unggul,
                    kreatif, dan siap kerja.
                </p>

            </div>

        </div>

    </div>

@endsection
