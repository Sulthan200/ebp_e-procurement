<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Pendaftaran</title>
  <style>
    body {
      background-color: #056c7d;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .container {
      max-width: 400px;
      background: white;
      padding: 30px;
      margin: 100px auto;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    h2 {
      font-size: 1.2rem;
      margin-bottom: 15px;
    }

    p {
      font-size: 0.95rem;
      color: #333;
    }

    strong {
      font-weight: bold;
    }

    button {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #00556b;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
    }

    button:hover {
      background-color: #003d50;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>CEK KOTAK MASUK ANDA</h2>
    <p>
      Klik link pendaftaran yang sudah kami kirimkan ke email <br>
      <strong>{{ $email }}</strong> untuk melengkapi pendaftaran akun Anda.
    </p>
    <form action="{{ url('/') }}">
      <button type="submit">OK</button>
    </form>
  </div>
</body>
</html>
