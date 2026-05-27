@extends('admin.layout')

@section('content')
    <div class="card-box">

        <div class="page-header">

            <h2>Data Siswa</h2>

        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table-admin">

            <thead>

                <tr>

                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NIS</th>
                    <th>NISN</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach ($siswas as $siswa)
                    <tr>

                        <td>

                            <img src="{{ $siswa->photo
                                ? route('photo.user', basename($siswa->photo))
                                : 'https://ui-avatars.com/api/?name=' . $siswa->user->name }}"
                                class="table-photo">

                        </td>

                        <td>{{ $siswa->user->name }}</td>

                        <td>{{ $siswa->user->email }}</td>

                        <td>{{ $siswa->nis ?? '-' }}</td>

                        <td>{{ $siswa->nisn ?? '-' }}</td>

                        <td>

                            <form action="{{ route('data.siswa.update', $siswa->id) }}" method="POST" class="table-form">

                                @csrf

                                <input type="text" name="nis" placeholder="NIS" value="{{ $siswa->nis }}">

                                <input type="text" name="nisn" placeholder="NISN" value="{{ $siswa->nisn }}">

                                <button class="save-btn">

                                    Simpan

                                </button>

                            </form>

                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>
@endsection
