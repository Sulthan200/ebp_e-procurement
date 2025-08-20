<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Vendor | Sourcent</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #66b1bc;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 400px;
      background: white;
      padding: 30px;
      margin: 80px auto;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    h1 {
      margin-bottom: 10px;
      font-size: 1.3rem;
      font-weight: bold;
    }

    p.subtitle {
      font-size: 0.95rem;
      margin-bottom: 25px;
      color: #555;
    }

    input[type="email"],
    input[type="text"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }

    .captcha-box {
      font-weight: bold;
      font-size: 1.5rem;
      letter-spacing: 5px;
      background: #e1e1e1;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 5px;
      user-select: none;
    }

    button {
      background-color: #003b4f;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 1rem;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #00566d;
    }

    .error {
      color: red;
      margin-bottom: 15px;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: bold;
      color: white;
      text-align: center;
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <div class="logo">Sourcent</div>

  <div class="container">
    <h1>DAFTAR DENGAN EMAIL</h1>
    <p class="subtitle">Masukkan alamat email Anda untuk membuat akun</p>

    @if(session('success'))
      <div class="success" style="color: green;">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="error">
        <ul style="margin: 0; padding-left: 15px; text-align: left;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ url('/vendor/request-registration') }}">
      @csrf

      <input type="email" name="email" placeholder="Email" required>

      <div class="captcha-box" id="captchaDisplay">ABC123</div>
      <input type="text" name="captcha_input" id="captcha_input" placeholder="Kode Keamanan" required>

      <button type="submit">Daftar</button>
    </form>
  </div>

  <script>
    // Generate Captcha di sisi klien
    const captchaElement = document.getElementById('captchaDisplay');
    const inputElement = document.getElementById('captcha_input');

    function generateCaptcha() {
      const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
      let result = '';
      for (let i = 0; i < 6; i++) {
        result += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      captchaElement.innerText = result;
      sessionStorage.setItem('captcha_code', result);
    }

    generateCaptcha();

    document.querySelector('form').addEventListener('submit', function(e) {
      const typed = inputElement.value.trim();
      const expected = sessionStorage.getItem('captcha_code');
      if (typed !== expected) {
        e.preventDefault();
        alert('Captcha salah. Silakan coba lagi.');
        inputElement.value = '';
        generateCaptcha();
      }
    });
  </script>
</body>
</html>
