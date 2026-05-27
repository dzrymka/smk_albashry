@extends('admin.layout')

@section('content')
    <div class="card-box">

        <div class="page-header">

            <h2>Data Guru</h2>

        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table-admin">

            <thead>

                <tr>

                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Mapel</th>
                    <th>Role</th>
                    <th>Status Akun</th>

                </tr>

            </thead>

            <tbody>

                @foreach ($gurus as $guru)
                    <tr>

                        <td>

                            <img src="https://ui-avatars.com/api/?name={{ $guru->nama }}" class="table-photo">

                        </td>

                        <td>{{ $guru->nama }}</td>

                        <td>{{ $guru->nip ?? '-' }}</td>

                        <td>{{ $guru->phone ?? '-' }}</td>

                        <td>{{ $guru->mapel ?? '-' }}</td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>
@endsection
