@extends('layouts.vendor.vendor') {{-- Ganti sesuai layout vendor kamu --}}

@section('title', 'Profil Vendor')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">👤 Profile Saya</h2>

    <table class="table table-striped w-50">
        <tr>
            <th>Username</th>
            <td>{{ $vendor->username }}</td>
        </tr>
        <tr>
            <th>Perusahaan</th>
            <td>{{ $vendor->company_name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $vendor->email }}</td>
        </tr>
        <tr>
            <th>No. Telepon</th>
            <td>{{ $vendor->phone }}</td>
        </tr>
    </table>

    {{-- Tombol Ubah Password --}}
    <a href="{{ route('vendor.password.form') }}" class="btn btn-warning mt-3">
        🔐 Ubah Password
    </a>
</div>
@endsection
