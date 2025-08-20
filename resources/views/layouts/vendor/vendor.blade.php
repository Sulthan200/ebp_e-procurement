<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'Vendor Dashboard | E-Buana Procurement')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />

    <style>
        /* Google Font Link */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');

        /* === PERUBAHAN DIMULAI DI SINI === */

        html {
            height: 100%;
        }

        body {
            font-family: "Poppins", sans-serif;
            background-color: #E4E9F7;
            /* Properti baru untuk sticky footer */
            display: flex;
            flex-direction: column;
            min-height: 100%;
        }

        .main-content {
            padding: 20px;
            flex: 1 0 auto; /* Membuat konten utama mengisi ruang yang tersedia */
        }

        footer {
            /* Mengganti style footer sebelumnya */
            width: 100%;
            background-color: #E4E9F7;
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid #ccc;
            flex-shrink: 0; /* Mencegah footer menyusut */
        }

        /* === PERUBAHAN SELESAI DI SINI === */

        .navbar {
            background-color: #66b1bc;
            padding: 0.5rem 1rem;
        }

        .navbar-brand img {
            height: 45px;
            width: auto;
            object-fit: contain;
        }

        .navbar-brand .logo_name {
            color: #fff;
            font-size: 20px;
            font-weight: 600;
            margin-left: 10px;
        }

        .navbar-nav .nav-link {
            color: #000;
            display: flex;
            align-items: center;
            margin: 0 5px;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .navbar-nav .nav-link i {
            font-size: 20px;
            margin-right: 8px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background-color: #000;
            color: #fff;
        }

        .navbar .search-form {
            margin-right: 15px;
        }

        .profile-dropdown .dropdown-toggle::after {
            display: none;
        }

        .profile-dropdown .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-dropdown .profile-details {
            display: flex;
            align-items: center;
            padding: 10px;
            min-width: 200px;
        }

        .profile-dropdown img {
            height: 45px;
            width: 45px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 10px;
        }

        .profile-dropdown .name {
            font-weight: 600;
        }

        .profile-dropdown .job {
            font-size: 12px;
            color: #6c757d;
        }

        .logout-btn {
            cursor: pointer;
            width: 100%;
            text-align: left;
        }

        .logout-btn i {
            margin-right: 8px;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('storage/images/Logo Sourcent.png') }}" alt="Logo">
                <span class="logo_name">EBP</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.vendor') }}">
                            <i class='bx bx-grid-alt'></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vendor.profile.index') }}">
                            <i class='bx bx-user'></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vendor.invoice.index') }}">
                            <i class='bx bx-receipt'></i>
                            <span>Invoice</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vendor.dokumen.edit') }}">
                            <i class='bx bx-folder'></i>
                            <span>Dokumen Legalitas</span>
                        </a>
                    </li>
                </ul>

                <form class="d-flex search-form me-3">
                    <input class="form-control" type="search" placeholder="Search..." aria-label="Search">
                </form>

                <div class="nav-item dropdown profile-dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('storage/images/source.gif') }}" alt="profileImg" class="rounded-circle"
                            style="width: 40px; height: 40px;">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li>
                            <div class="profile-details p-2">
                                <img src="{{ asset('storage/images/source.gif') }}" alt="profileImg" />
                                <div class="name_job">
                                    <div class="name">{{ $vendor?->username ?? 'Vendor' }}</div>
                                    <div class="job">Vendor</div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item logout-btn">
                                    <i class='bx bx-log-out'></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="text">
            <h3>@yield('title', 'Dashboard')</h3>
        </div>

        <div class="container-fluid">
            @yield('content')
        </div>
    </main>
    
    <footer>
        <small>&copy; {{ date('Y') }} E-Buana Procurement</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success_login_vendor'))
    <script>
        Swal.fire({
            title: 'Selamat Datang 👋',
            text: '{{ session("success_login_vendor") }}',
            icon: 'success',
            confirmButtonText: 'Lanjutkan',
            confirmButtonColor: '#3085d6'
        });
    </script>
    @endif
    @if (session('not_approved'))
    <script>
        Swal.fire({
            title: 'Akses Ditolak',
            text: '{{ session("not_approved") }}',
            icon: 'warning',
            confirmButtonText: 'Oke',
            confirmButtonColor: '#dc3545'
        });
    </script>
    @endif
    @if (session('logout_success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Logout Berhasil',
            text: '{{ session("logout_success") }}',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
    @endif
    @stack('scripts')
</body>

</html>