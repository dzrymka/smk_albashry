@extends('admin.layout')

@section('content')
    <div class="card-box">

        <div class="page-header d-flex justify-content-between align-items-center">

            <h2>Manajemen Akun</h2>

            <button class="save-btn" onclick="openModal()">

                + Buat Akun

            </button>

        </div>

        <table class="table-admin">

            <thead>

                <tr>

                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>No HP</th>

                </tr>

            </thead>

            <tbody>

                @foreach ($users as $user)
                    <tr>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>{{ $user->role }}</td>

                        <td>{{ $user->phone ?? '-' }}</td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>

    {{-- MODAL --}}
    <div class="custom-modal" id="accountModal">

        <div class="modal-content-custom">

            <span class="close-modal" onclick="closeModal()">
                &times;
            </span>

            <h3>Pilih Jenis Akun</h3>

            <div class="account-option-wrapper">

                <a href="{{ route('data.guru') }}" class="account-option-card guru-card">

                    <img src="{{ asset('image/guru_animasi.png') }}">

                    <h4>Akun Guru</h4>

                </a>

                <a href="{{ route('register') }}" class="account-option-card siswa-card">

                    <img src="{{ asset('image/murid_animasi.png') }}">

                    <h4>Akun Murid</h4>

                </a>

            </div>

        </div>

    </div>

    <script>
        function openModal() {

            document
                .getElementById('accountModal')
                .classList
                .add('show-modal');

        }

        function closeModal() {

            document
                .getElementById('accountModal')
                .classList
                .remove('show-modal');

        }

        window.onclick = function(event) {

            let modal = document.getElementById('accountModal');

            if (event.target == modal) {

                modal.classList.remove('show-modal');

            }
        }
    </script>
@endsection
