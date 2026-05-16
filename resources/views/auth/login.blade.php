<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Login SMK AL-BASHRY</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

    <div class="auth-wrapper">

        <div class="auth-card login-card">

            <img src="{{ asset('image/contohlogo.png') }}" class="auth-logo">

            <p class="auth-small-text">
                Ayo mulai pembelajaran dari sekarang
            </p>

            <h1>
                SMK AL-BASHRY
                <span>PALABUHANRATU</span>
            </h1>

            <div class="auth-info-box">
                Ayoo bergabung dengan SMK AL-BASHRY sekarang juga !!
            </div>

            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                <div class="input-group">

                    <i class="fa-solid fa-user"></i>

                    <input type="text" name="login" placeholder="Email atau NIS" required>

                </div>

                <div class="input-group password-group">

                    <i class="fa-solid fa-lock"></i>

                    <input type="password" id="password" name="password" placeholder="Password atau NISN" required>

                    <span class="toggle-password" onclick="togglePassword('password', this)">

                        <i class="fa-solid fa-eye"></i>

                    </span>

                </div>

                <button class="auth-btn">
                    Login
                </button>

            </form>

            <a href="{{ route('register') }}" class="bottom-link">

                Belum daftar ke SMK AL-BASHRY?
                <span>Ayo daftar sekarang</span>

            </a>

        </div>

    </div>
    <!-- SWEETALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function togglePassword(id, el) {

            const input = document.getElementById(id);

            if (input.type === 'password') {

                input.type = 'text';

                el.innerHTML =
                    '<i class="fa-solid fa-eye-slash"></i>';

            } else {

                input.type = 'password';

                el.innerHTML =
                    '<i class="fa-solid fa-eye"></i>';
            }
        }
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',

                background: '#6FCF97',
                color: '#ffffff',

                confirmButtonColor: '#ffffff',
                confirmButtonText: 'OK',

                customClass: {
                    popup: 'rounded-4',
                    confirmButton: 'success-button'
                }
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33'
            });
        </script>
    @endif
</body>

</html>
