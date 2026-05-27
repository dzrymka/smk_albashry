@extends('layout.menu_layout')

@section('title', 'Teaching Factory')

@section('content')

    <section class="feature-page">

        <div class="feature-hero text-center">

            <span class="feature-badge">SMK AL-BASHRY</span>

            <h1>Teaching Factory</h1>

            <p>
                Pembelajaran berbasis industri nyata untuk meningkatkan
                skill dan pengalaman siswa.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="feature-card">
                    <i class="fa-solid fa-computer"></i>
                    <h4>Praktik Industri</h4>
                    <p>
                        Simulasi pekerjaan sesuai dunia kerja profesional.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="feature-card">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <h4>Project Siswa</h4>
                    <p>
                        Pembuatan produk dan layanan oleh siswa.
                    </p>
                </div>
            </div>

        </div>

    </section>

@endsection
