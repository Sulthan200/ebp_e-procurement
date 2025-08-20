<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | E-Buana Procurement</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0c6b6d;
            --secondary-color: #117a8b;
            --highlight-color: #ffcc00;
            --white-color: #ffffff;
            --dark-text: #333;
            --light-text: #f8f9fa;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        body {
            /* background: linear-gradient(-45deg, #66b1bc, #2c3e50, #0c6b6d, #3498db); */
            background: #66b1bc;
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            color: var(--light-text);
            transform-style: preserve-3d;
            transition: transform 0.1s linear;
            text-align: center;
        }

        /* PERUBAHAN: CSS untuk logo gambar di halaman login */
        .login-logo-img {
            width: 150px; /* Sesuaikan ukuran logo */
            height: auto;
            margin: 0 auto 15px;
        }

        .login-container h2 {
            text-align: center;
            color: var(--white-color);
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-weight: 600;
            text-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 400;
            color: var(--light-text);
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            font-size: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.2);
            color: var(--white-color);
            outline: none;
            transition: all 0.3s ease;
        }
        
        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-group input:focus {
            border-color: var(--white-color);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: var(--highlight-color);
            color: var(--dark-text);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: #ffdb4d;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.8);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
            border-left: 5px solid #dc3545;
        }
        .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
        }
        
        .form-footer p, .form-footer a {
            color: var(--light-text);
            font-size: 0.9rem;
        }

        .form-footer a {
            color: var(--highlight-color);
            text-decoration: none;
            font-weight: 600;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>

    <div class="login-container interactive-3d">

        <img src="{{ asset('storage/images/Logo Sourcent.png') }}" alt="Logo" class="login-logo-img">

        <h2>Login Akun</h2>

        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="login">Username atau Email</label>
                <input type="text" id="login" name="login" placeholder="Masukkan username/email" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
            </div>
            <div class="form-footer" style="margin-top: -10px; margin-bottom: 10px;">
    <a href="{{ route('password.request') }}">Lupa Password?</a>
</div>


            <button type="submit" class="btn-login">Login</button>
            
            <div class="form-footer">
                <p>Belum punya akun? <a href="{{ url('/vendor/register') }}">Daftar disini</a></p>
                <p style="margin-top: 10px;"><a href="{{ url('/') }}">Kembali ke Beranda</a></p>
            </div>
        </form>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const cards3D = document.querySelectorAll('.interactive-3d');
        
        cards3D.forEach(card => {
            const intensity = 15;
            
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / centerY) * -intensity;
                const rotateY = ((x - centerX) / centerX) * intensity;

                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
            });
        });
    });
</script>
@if (session('status'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("status") }}',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
@endif

</body>
</html>