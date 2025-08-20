@extends('layouts.vendor.vendor')

@section('title', 'Dashboard')

@section('content')
@php
    $vendor = Auth::guard('vendor')->user();
@endphp

{{-- Flash Message --}}
@if (session('status'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<p>Selamat datang, <strong>{{ $vendor?->username ?? 'Vendor' }}</strong>!</p>
<hr>

<div class="row mt-4">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100 dashboard-card card-primary-accent">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Tender Terbuka</h5>
                <p class="card-text">Lihat semua proyek yang sedang dibuka untuk penawaran.</p>
                <a href="{{ route('vendor.tender.index') }}" class="btn btn-primary mt-auto">Lihat Tender</a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100 dashboard-card card-success-accent">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Penawaran Saya</h5>
                <p class="card-text">Kelola semua penawaran yang telah Anda ajukan.</p>
                <a href="{{ route('vendor.penawaran.index') }}" class="btn btn-success mt-auto">Lihat Penawaran</a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100 dashboard-card card-warning-accent">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Jadwal Aanwijzing</h5>
                <p class="card-text">Lihat semua undangan pengarahan teknis proyek.</p>
                <a href="{{ route('vendor.aanwijzing.index') }}" class="btn btn-warning mt-auto">Lihat Jadwal</a>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100 dashboard-card card-info-accent">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">PO & Pengumuman</h5>
                <p class="card-text">Akses Purchase Order (PO) digital jika Anda menang tender.</p>
                <a href="{{ route('vendor.po.index') }}" class="btn btn-info mt-auto">Lihat PO</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .dashboard-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
        background-color: #fff;
    }
    .dashboard-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
    }
    .dashboard-card.card-primary-accent {
        border-top: 5px solid var(--bs-primary);
    }
    .dashboard-card.card-success-accent {
        border-top: 5px solid var(--bs-success);
    }
    .dashboard-card.card-warning-accent {
        border-top: 5px solid var(--bs-warning);
    }
    .dashboard-card.card-info-accent {
        border-top: 5px solid var(--bs-info);
    }
    .card .mt-auto {
        margin-top: auto !important;
    }
</style>
@endpush
