@extends('layouts.admin.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container py-4">
    <h2 class="mb-4">👋 Selamat datang, Admin!</h2>

    <div class="d-flex">
        <!-- Status Vendor -->
        <div class="chart-box">
            <h6 class="text-center mb-2">Status Vendor</h6>
            <canvas id="vendorPieChart" height="180"></canvas>
        </div>

        <!-- Pengadaan per Bulan --> 
        <div class="chart-box">
            <h6 class="text-center mb-2">Pengadaan per Bulan</h6>
            <canvas id="rekapBulananChart" height="180"></canvas>
        </div>

        <!-- Bar Chart -->
        <div class="chart-box">
            <h6 class="text-center mb-2">📊 Data Tender, Penawaran, PO & Pengadaan</h6>
            <canvas id="dashboardBarChart" height="180"></canvas>
        </div>
    </div>

</div>

@if(session('success_login'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Selamat datang!',
        text: 'Anda berhasil login sebagai Admin.',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Lanjut'
    });
</script>
@endif

@endsection

@push('scripts')
@php
    $vendorPieData = [$vendorDisetujui, $vendorDitolak, $vendorMenunggu];
    $barChartData = [$tenderCount, $penawaranCount, $poCount, $pengajuanAktif, $pengajuanSelesai];
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.addEventListener('load', function () {
        const vendorPieData = @json($vendorPieData);
        const barChartData = @json($barChartData);

        // Pie Chart
        new Chart(document.getElementById('vendorPieChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Disetujui', 'Ditolak', 'Menunggu'],
                datasets: [{
                    data: vendorPieData,
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107']
                }]
            },
            options: {
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // Line Chart: Pengadaan Bulanan (dummy data)
        new Chart(document.getElementById('rekapBulananChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Pengadaan',
                    data: [2, 5, 3, 4, 6, 3],
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0,123,255,0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Bar Chart
        new Chart(document.getElementById('dashboardBarChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Tender', 'Penawaran', 'PO', 'Pengadaan Aktif', 'Pengadaan Selesai'],
                datasets: [{
                    label: 'Jumlah',
                    data: barChartData,
                    backgroundColor: ['#17a2b8', '#fd7e14', '#6f42c1', '#20c997', '#ffc107'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    });
</script>
@endpush
