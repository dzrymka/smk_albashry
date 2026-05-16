<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Register SMK AL-BASHRY</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

    <div class="auth-wrapper">

        <div class="auth-card register-card">

            <img src="{{ asset('image/contohlogo.png') }}" class="auth-logo">

            <p class="auth-small-text">
                Persiapkan masa depanmu bersama kami
            </p>

            <h1>
                PENDAFTARAN
                <span>SMK AL-BASHRY</span>
            </h1>

            <div class="auth-info-box">
                Ayoo bergabung dengan SMK AL-BASHRY sekarang juga !!
            </div>

            <form action="{{ route('register.process') }}" method="POST">

                @csrf
                <div class="input-group">
                    <i class="fa-solid fa-user"></i> <input type="text" name="name" placeholder="Nama Lengkap">
                </div>

                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i><input type="email" name="email"
                        placeholder="Masukkan Email">
                </div>

                <div class="input-group">
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" name="phone" placeholder="Nomor Handphone">
                </div>

                <div class="input-group password-group">
                    <i class="fa-solid fa-lock"></i><input type="password" id="password" name="password"
                        placeholder="Password">
                    <span class="toggle-password" onclick="togglePassword('password', this)">
                        <i class="fa-solid fa-eye"></i>
                    </span>
                </div>

                <div class="input-group password-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Konfirmasi Password">
                    <span class="toggle-password" onclick="togglePassword('password_confirmation', this)">
                        <i class="fa-solid fa-eye"></i>
                    </span>
                </div>

                <button class="auth-btn">
                    Siap Daftar
                </button>

            </form>
            <a href="{{ route('login') }}" class="bottom-link">

                Sudah punya akun?
                <span>Silahkan Login</span>

            </a>
        </div>

    </div>

    <script>
        function togglePassword(id, el) {
            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                el.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                el.innerHTML = '<i class="fa-solid fa-eye"></i>';
            }
        }
    </script>

</body>

</html>
