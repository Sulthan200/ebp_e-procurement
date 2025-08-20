<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Lanjutan Registrasi Vendor</title>
  <style>
    * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body { background-color: #66b1bc; margin: 0; padding: 0; }
    .container {
      max-width: 500px;
      margin: 80px auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }
    h2, h4 { text-align: center; margin-bottom: 20px; color: #056c7d; }
    label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; }
    input[type="text"], input[type="email"], select, textarea {
      width: 100%; padding: 10px; margin-bottom: 15px;
      border-radius: 5px; border: 1px solid #ccc;
    }
    .btn {
      width: 100%; padding: 12px;
      background-color: #003b4f; color: white;
      border: none; border-radius: 5px;
      font-size: 1rem; cursor: pointer;
    }
    .btn:hover { background-color: #00566b; }
    .error { color: red; margin-bottom: 10px; }
    .card {
      background: #f8f8f8;
      padding: 20px;
      border-radius: 8px;
      margin-top: 30px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Lengkapi Data Tambahan Vendor</h2>

  @if ($errors->any())
    <div class="error">
      <ul style="margin: 0; padding-left: 20px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ url('/vendor/register3') }}">
    @csrf

    <label for="business_type">Bentuk Usaha</label>
    <input type="text" id="business_type" name="business_type" value="{{ $category }}" readonly>

    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="{{ old('username') }}" required>

    <label for="company_name">Nama Penyedia</label>
    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required>

    <label for="address">Alamat</label>
    <textarea id="address" name="address" rows="2" required>{{ old('address') }}</textarea>

    <label for="province">Provinsi</label>
    <select id="province" name="province" required>
      <option value="">-- Pilih Provinsi --</option>
    </select>

    <label for="city">Kabupaten/Kota</label>
    <select id="city" name="city" required>
      <option value="">-- Pilih Kabupaten/Kota --</option>
    </select>

    <label for="postal_code">Kode Pos</label>
    <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required>

    <label for="phone">No. Telepon</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required>

    @if ($category !== 'Perorangan')
      <label for="status">Status</label>
      <input type="text" id="status" name="status" value="{{ $status }}" readonly>
    @endif

    {{-- Card Form PIC --}}
    <div class="card">
      <h4>Data PIC (Penanggung Jawab)</h4>

      <label for="pic_nama">Nama PIC</label>
      <input type="text" id="pic_nama" name="pic_nama" value="{{ old('pic_nama') }}" required>

      <label for="pic_jabatan">Jabatan PIC</label>
      <input type="text" id="pic_jabatan" name="pic_jabatan" value="{{ old('pic_jabatan') }}" required>

      <label for="pic_telepon">Telepon PIC</label>
      <input type="text" id="pic_telepon" name="pic_telepon" value="{{ old('pic_telepon') }}" required>

      <label for="pic_email">Email PIC</label>
      <input type="email" id="pic_email" name="pic_email" value="{{ old('pic_email') }}" required>
    </div>

    <button type="submit" class="btn">Lanjutkan</button>
  </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
  $.getJSON("https://ibnux.github.io/data-indonesia/provinsi.json", function (res) {
    $.each(res, function (_, item) {
      $('#province').append(`<option value="${item.id}">${item.nama}</option>`);
    });
  });

  $('#province').on('change', function () {
    const provID = $(this).val();
    $('#city').html('<option>Memuat...</option>');
    $.getJSON(`https://ibnux.github.io/data-indonesia/kabupaten/${provID}.json`, function (res) {
      $('#city').html('<option value="">-- Pilih Kabupaten/Kota --</option>');
      $.each(res, function (_, item) {
        $('#city').append(`<option value="${item.nama}">${item.nama}</option>`);
      });
    });
  });
});
</script>

</body>
</html>
