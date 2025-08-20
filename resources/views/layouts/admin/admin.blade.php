<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #66b1bc;
            --accent: #66b1bc;
            --sidebar-width: 230px;
            --sidebar-collapsed-width: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: #f4f6f9;
            display: flex;
        }

        .top-bar {
            display: flex;
            align-items: center;
            background: var(--accent);
            color: white;
            padding: 15px 20px;
            position: fixed;
            width: 100%;
            z-index: 1100;
            height: 60px;
        }

        .toggle-btn {
            background: var(--accent);
            border: none;
            cursor: pointer;
            padding: 0;
            margin-right: 15px;
        }

        .toggle-btn .logo-toggle {
            height: 50px;
            width: auto;
            object-fit: contain;
            pointer-events: none;
        }

        .title {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: var(--accent);
            color: white;
            height: calc(100vh - 60px);
            /* 100% tinggi layar dikurangi tinggi navbar */
            position: fixed;
            top: 60px;
            transition: width 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            /* ✅ Aktifkan scroll vertikal */
            overflow-x: hidden;
            /* ⛑ Cegah scroll horizontal */
        }


        .sidebar.closed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar .profile {
            text-align: center;
            padding: 20px 0;
            transition: opacity 0.3s;
        }

        .sidebar .profile img {
            border-radius: 50%;
            margin-bottom: 10px;
            width: 150px;
            height: 150px;
        }

        .sidebar .profile p {
            color: rgb(0, 0, 0);
            font-size: 0.9rem;
            font-weight: bold;
        }

        .sidebar.closed .profile {
            opacity: 0;
            height: 0;
            overflow: hidden;
        }

        .sidebar ul {
            padding: 10px 0;
        }

        .sidebar ul li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar ul li:last-child {
            border-bottom: none;
        }

        .sidebar ul li a,
        .sidebar ul li button {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: white;
            text-decoration: none;
            transition: background 0.3s, color 0.3s, box-shadow 0.3s, transform 0.2s;
            gap: 10px;
            width: 100%;
            background: none;
            border: none;
            font-size: 1rem;
            text-align: left;
            cursor: pointer;
            font-weight: bold;
        }

        .sidebar ul li+li {
            margin-top: 2px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li button:hover {
            background-color: white;
            color: black;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transform: translateY(-2px);
            border-radius: 0px;
        }

        .sidebar .text {
            transition: opacity 0.3s;
        }

        .sidebar.closed .text {
            display: none;
        }

        .main {
            margin-left: var(--sidebar-width);
            padding: 80px 20px 20px 20px;
            flex-grow: 1;
            transition: margin-left 0.3s ease;
            width: 100%;
        }

        .main.full {
            margin-left: var(--sidebar-collapsed-width);
        }

        .card-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            flex: 1 1 calc(25% - 20px);
            min-width: 200px;
            border-left: 6px solid var(--primary);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card.green {
            border-color: #4caf50;
        }

        .card.orange {
            border-color: #ff9800;
        }

        .card.red {
            border-color: #f44336;
        }

        .card h3 {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .card p {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .card a {
            font-size: 0.9rem;
            color: var(--primary);
            text-decoration: none;
        }

        .card a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 0 !important;
            }

            .toggle-btn {
                top: 10px;
                left: 10px;
            }

            .sidebar {
                top: 60px;
            }
        }

        #tabel-vendor {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Segoe UI', sans-serif;
            font-size: 14px;
        }

        #tabel-vendor thead {
            background-color: #f4f4f4;
        }

        #tabel-vendor th,
        #tabel-vendor td {
            padding: 12px;
            border: 1px solid #dee2e6;
            text-align: left;
        }

        #tabel-vendor tr:hover {
            background-color: #f9f9f9;
        }

        .btn-action {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background-color: #28a745;
            color: white;
            border-radius: 4px;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            border-radius: 4px;
        }

        .btn-edit:hover {
            background-color: #218838;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .btn-detail {
            background-color: #007bff;
            color: white;
            border-radius: 4px;
        }

        .btn-detail:hover {
            background-color: #0069d9;
        }

        .btn-kembali {
            background-color: #6c757d;
            color: white;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-kembali:hover {
            background-color: #5a6268;
        }

        .tender-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .tender-header-icon {
            font-size: 26px;
            background-color: #e0f7fa;
            color: #0c6b6d;
            padding: 10px;
            border-radius: 8px;
        }

        .tender-header-text h2 {
            margin: 0;
            font-size: 22px;
            color: #0c6b6d;
        }

        .tender-header-text p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }

        .tender-filter-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .tender-filter-wrapper select {
            padding: 6px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .dataTables_filter input {
            border: 1px solid #ccc !important;
            padding: 6px 10px !important;
            border-radius: 5px !important;
        }

        .dataTables_length select {
            padding: 5px 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .tender-filter-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }

        .tender-filter-wrapper select,
        .dataTables_length select,
        .dataTables_filter input {
            padding: 6px 12px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #fff;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.075);
            transition: all 0.2s;
        }

        .tender-filter-wrapper label,
        .dataTables_length label,
        .dataTables_filter label {
            font-weight: 500;
            font-size: 14px;
            margin-right: 6px;
            color: #333;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_length {
            float: left;
        }

        .dataTables_wrapper .dataTables_filter {
            float: right;
        }

        /* Optional: Clearfix for float layout */
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-success:hover {
            background-color: #218838;
            color: white;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        #sticky-bar {
            position: sticky;
            top: 60px;
            /* sesuaikan dengan tinggi navbar hitam */
            z-index: 900;
            /* pastikan lebih tinggi dari konten biasa, lebih rendah dari navbar */
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
        }

        .card-tender {
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .card-tender .row {
            display: flex;
            flex-wrap: wrap;
            padding: 8px 0;
            border-bottom: 1px dashed #ccc;
        }

        .card-tender .row:last-child {
            border-bottom: none;
        }

        .card-tender .col-md-6 {
            width: 50%;
            padding: 4px 8px;
        }

        .card-tender strong {
            color: #333;
        }

        .card-tender .btn-outline-primary {
            border: 1px solid #0d6efd;
            color: #0d6efd;
            padding: 5px 12px;
            font-weight: 500;
            border-radius: 6px;
            transition: 0.2s;
            text-decoration: none;
        }

        .card-tender .btn-outline-primary:hover {
            background-color: #0d6efd;
            color: white;
        }

        #sticky-bar-detail {
            position: sticky;
            top: 60px;
            z-index: 900;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .tender-header-icon {
            font-size: 32px;
        }

        .tender-header-text h2 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 0;
        }

        .tender-header-text p {
            margin: 0;
            font-size: 14px;
            color: #6c757d;
        }

        .btn-back-tender,
        .btn-edit-tender {
            padding: 8px 16px;
            font-weight: 500;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-back-tender {
            background-color: #6c757d;
            color: #fff;
        }

        .btn-back-tender:hover {
            background-color: #5a6268;
        }

        .btn-edit-tender {
            background-color: #0d6efd;
            color: #fff;
        }

        .btn-edit-tender:hover {
            background-color: #0056b3;
        }

        .chart-box {
            background: #fff;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            width: 300px;
            /* diperkecil dari 360px */
            min-height: 220px;
            /* lebih ramping */
            flex: 1 1 280px;
        }

        .chart-box canvas {
            width: 100% !important;
            height: auto !important;
        }

        .d-flex {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.2rem;
            /* diperkecil dari 2rem */
        }

        @media (max-width: 768px) {
            .chart-box {
                width: 100%;
                min-height: 240px;
            }

            .d-flex {
                flex-direction: column;
                align-items: center;
            }

            html,
            body {
                height: 100%;
                overflow-y: auto;
            }

            /* Tambahan untuk memastikan konten bisa tumbuh dan discroll */
            .main {
                min-height: 100vh;
                overflow-y: auto;
            }

            .btn-custom {
                display: inline-block;
                padding: 8px 16px;
                border-radius: 6px;
                font-weight: 500;
                font-size: 14px;
                text-decoration: none;
                text-align: center;
                border: none;
                transition: 0.2s;
                cursor: pointer;
            }

            .btn-kembali {
                background-color: #6c757d;
                color: #fff;
            }

            .btn-kembali:hover {
                background-color: #5a6268;
            }

            .btn-lihat {
                background-color: #0d6efd;
                color: #fff;
            }

            .btn-lihat:hover {
                background-color: #0b5ed7;
            }

            .btn-simpan {
                background-color: #198754;
                color: #fff;
            }

            .btn-simpan:hover {
                background-color: #157347;
            }

        }
    </style>
</head>

<body>
    <div class="top-bar">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <img src="{{ asset('storage/images/Logo Sourcent.png') }}" alt="Toggle Sidebar" class="logo-toggle">
        </button>
        <span class="title">Admin Dashboard</span>
    </div>

<div class="sidebar" id="sidebar">
        <div class="profile">
            <p><strong>{{ Auth::user()->username }}</strong> ({{ Auth::user()->role }})</p>
            <p style="color:rgb(0, 255, 17);">● Online</p>
        </div>
        <ul>

            {{-- Dashboard --}}
            <li><a href="{{ route('dashboard.admin') }}"><span class="menu-icon">🏠</span><span class="text">Dashboard</span></a></li>

            {{-- Manajemen Vendor --}}
            <li>
                <button onclick="toggleSubMenu('vendorSubMenu')">
                    <span class="menu-icon">✅</span>
                    <span class="text">Manajemen Vendor</span>
                </button>
                <ul id="vendorSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.validasi-vendor') }}"><span class="menu-icon">➕</span> Vendor Baru</a></li>
                    <li><a href="{{ route('admin.vendor.disetujui') }}"><span class="menu-icon">✅</span> Disetujui</a></li>
                    <li><a href="{{ route('admin.vendor.ditolak') }}"><span class="menu-icon">❌</span> Ditolak</a></li>
                </ul>
            </li>

            {{-- Pengadaan & Tender --}}
            <li>
                <button onclick="toggleSubMenu('pengadaanSubMenu')">
                    <span class="menu-icon">📦</span>
                    <span class="text">Pengadaan</span>
                </button>
                <ul id="pengadaanSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.kelola-pengadaan') }}"><span class="menu-icon">📄</span> Daftar Permintaan</a></li>
                </ul>
            </li>
            <li>
                <button onclick="toggleSubMenu('tenderSubMenu')">
                    <span class="menu-icon">📄</span>
                    <span class="text">Tender</span>
                </button>
                <ul id="tenderSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.tender.index') }}"><span class="menu-icon">📋</span> Daftar Tender</a></li>
                </ul>
            </li>
            <li>
                <button onclick="toggleSubMenu('aanwijzingSubMenu')">
                    <span class="menu-icon">📅</span>
                    <span class="text">Aanwijzing</span>
                </button>
                <ul id="aanwijzingSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.aanwijzing.index') }}"><span class="menu-icon">📋</span> Jadwal Aanwijzing</a></li>
                </ul>
            </li>

            {{-- Penawaran & Evaluasi --}}
            <li>
                <button onclick="toggleSubMenu('penawaranSubMenu')">
                    <span class="menu-icon">📝</span>
                    <span class="text">Penawaran</span>
                </button>
                <ul id="penawaranSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.penawaran.index') }}"><span class="menu-icon">📋</span> Review Penawaran</a></li>
                </ul>
            </li>
            <li>
                <button onclick="toggleSubMenu('evaluasiSubMenu')">
                    <span class="menu-icon">📊</span>
                    <span class="text">Evaluasi</span>
                </button>
                <ul id="evaluasiSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.evaluasi.index') }}"><span class="menu-icon">📋</span> Evaluasi Semua</a></li>
                    
                </ul>
            </li>

            {{-- Purchase Order (PO) --}}
            <li>
                <button onclick="toggleSubMenu('poSubMenu')">
                    <span class="menu-icon">📄</span>
                    <span class="text">Purchase Order</span>
                </button>
                <ul id="poSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.po.index') }}"><span class="menu-icon">➕</span> Upload PO</a></li>
                    <li><a href="{{ route('admin.po.list') }}"><span class="menu-icon">📋</span> Daftar PO</a></li>
                </ul>
            </li>

            {{-- Invoice --}}
            <li>
                <button onclick="toggleSubMenu('invoiceSubMenu')">
                    <span class="menu-icon">🧾</span>
                    <span class="text">Invoice</span>
                </button>
                <ul id="invoiceSubMenu" style="display: none; padding-left: 50px;">
                    <li><a href="{{ route('admin.invoice.index') }}"><span class="menu-icon">📋</span> Daftar Invoice</a></li>
                </ul>
            </li>

            {{-- Laporan --}}
            <li><a href="{{ route('admin.laporanpengadaan.index') }}"><span class="menu-icon">📊</span> Laporan Pengadaan</a></li>
            
            {{-- Logout --}}
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        <span class="menu-icon">🚪</span>
                        <span class="text">Logout</span>
                    </button>
                </form>
            </li>

        </ul>
    </div>

    <div class="main" id="mainContent">
        @yield('content')

        {{-- ✅ POPUP untuk session SUCCESS (validasi vendor berhasil disetujui / ditolak) --}}
        @if (session('success'))
        <div id="popupSuccess" style="
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #d4edda;
            color: #155724;
            padding: 15px 25px;
            border-left: 6px solid #28a745;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 9999;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 300px;
        ">
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('popupSuccess').remove()" style="
                background: none;
                border: none;
                font-size: 20px;
                font-weight: bold;
                color: #155724;
                margin-left: 20px;
                cursor: pointer;
            ">&times;</button>
        </div>

        <script>
            setTimeout(() => {
                const popup = document.getElementById('popupSuccess');
                if (popup) popup.style.opacity = '0';
            }, 4000);
            setTimeout(() => {
                const popup = document.getElementById('popupSuccess');
                if (popup) popup.remove();
            }, 5000);
        </script>
        @endif

        {{-- ✅ POPUP untuk session STATUS (registrasi vendor selesai dan menunggu validasi) --}}
        @if (session('status'))
        <div id="popupStatus" style="
            position: fixed;
            top: 80px;
            right: 20px;
            background-color: #cce5ff;
            color: #004085;
            padding: 15px 25px;
            border-left: 6px solid #339af0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 9999;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 300px;
        ">
            <span>{{ session('status') }}</span>
            <button onclick="document.getElementById('popupStatus').remove()" style="
                background: none;
                border: none;
                font-size: 20px;
                font-weight: bold;
                color: #004085;
                margin-left: 20px;
                cursor: pointer;
            ">&times;</button>
        </div>

        <script>
            setTimeout(() => {
                const popup = document.getElementById('popupStatus');
                if (popup) popup.style.opacity = '0';
            }, 4000);
            setTimeout(() => {
                const popup = document.getElementById('popupStatus');
                if (popup) popup.remove();
            }, 5000);
        </script>
        @endif
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('mainContent');
            sidebar.classList.toggle('closed');
            main.classList.toggle('full');
        }

        function toggleSubMenu(id) {
            const submenu = document.getElementById(id);
            submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#tabel-vendor').DataTable({
                ordering: false,
                pageLength: 5,
                lengthMenu: [
                    [5, 10, 15, 20],
                    [5, 10, 15, 20]
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Tidak ada data",
                    emptyTable: "Tidak ada data tersedia",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "→",
                        previous: "←"
                    }
                }
            });
        });
    </script>
    @if (session('success_login_admin'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Selamat Datang 👋',
                text: '{{ session('
                success_login_admin ') }}',
                icon: 'success',
                confirmButtonText: 'Lanjutkan',
                confirmButtonColor: '#3085d6',
                backdrop: true,
                customClass: {
                    popup: 'rounded shadow'
                }
            });
        });
    </script>
    @endif
    <!-- Tambahkan sebelum tag </body> -->
    @if (session('logout_success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Logout Berhasil',
            text: '{{ session('
            logout_success ') }}',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
    @endif



    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ session('error') }}",
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    </script>
    @endif

    <!-- ✅ Tambahan SweetAlert konfirmasi hapus -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-delete').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin ingin menghapus?',
                        text: 'Tindakan ini tidak bisa dibatalkan!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#aaa',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });
    </script>
    @stack('scripts')
</body>

</html>