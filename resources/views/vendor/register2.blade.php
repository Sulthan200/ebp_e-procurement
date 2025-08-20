<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Lengkap Registrasi Vendor</title>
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
        max-width: 500px;
        margin: 80px auto;
        background-color: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #056c7d;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #333;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .radio-group {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .radio-group label {
        margin-right: 10px;
        font-weight: normal;
    }

    .btn {
        width: 100%;
        padding: 12px;
        background-color: #003b4f;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        cursor: pointer;
    }

    .btn:hover {
        background-color: #00566b;
    }

    .error {
        color: red;
        margin-bottom: 10px;
    }
    </style>
</head>

<body>

    <div class="container">
        <h2>Lengkapi Pendaftaran Vendor</h2>

        @if ($errors->any())
        <div class="error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ url('/vendor/register2') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email">Email</label>
            <input type="email" name="email" value="{{ $email }}" readonly>

            <label for="npwp">NPWP</label>
            <input type="text" name="npwp" pattern="\d{15}" title="NPWP harus 15 digit angka" required>

            <label for="category">Bentuk Usaha</label>
            <select name="category" required>
                <option value="">-- Pilih Bentuk Usaha --</option>
                <option value="PT">PT</option>
                <option value="CV">CV</option>
                <option value="Firma">Firma</option>
                <option value="Perorangan">Perorangan</option>
            </select>

            <label for="status">Status Perusahaan</label>
            <div class="radio-group">
                <label><input type="radio" name="status" value="Pusat" required> Pusat</label>
                <label><input type="radio" name="status" value="Cabang"> Cabang</label>
            </div>

            <label for="password">Password</label>
            <input type="password" name="password" required>

            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>

            <button type="submit" class="btn">Lanjutkan</button>
        </form>
    </div>
</body>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.querySelector('select[name="category"]');
    const statusLabel = document.querySelector('label[for="status"]');
    const statusRadioGroup = document.querySelector('.radio-group');
    const statusRadios = document.querySelectorAll('input[name="status"]');

    function toggleStatusVisibility() {
        const selected = categorySelect.value;

        if (selected === 'Perorangan') {
            statusLabel.style.display = 'none';
            statusRadioGroup.style.display = 'none';

            // Hapus 'required' dari semua radio
            statusRadios.forEach(radio => {
                radio.removeAttribute('required');
                radio.checked = false; // opsional: kosongkan pilihan sebelumnya
            });

        } else {
            statusLabel.style.display = 'block';
            statusRadioGroup.style.display = 'flex';

            // Tambahkan kembali 'required'
            statusRadios.forEach(radio => {
                radio.setAttribute('required', 'required');
            });
        }
    }

    // Jalankan saat halaman pertama kali dimuat
    toggleStatusVisibility();

    // Jalankan ulang setiap kali kategori berubah
    categorySelect.addEventListener('change', toggleStatusVisibility);
});
</script>

</html>