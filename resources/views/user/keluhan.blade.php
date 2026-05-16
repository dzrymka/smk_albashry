@extends('user.layout')

@section('content')
    <div class="card-box">

        <h2>Pengajuan Keluhan</h2>

        <form>

            <textarea placeholder="Tulis keluhan anda..." class="textarea"></textarea>

            <button class="submit-btn">
                Kirim Keluhan
            </button>

        </form>

    </div>
@endsection
