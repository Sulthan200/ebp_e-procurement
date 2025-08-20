<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Vendor</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            color: var(--light-text);
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        nav {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white-color);
            text-shadow: 0 1px 3px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* PERUBAHAN: CSS untuk logo gambar di navbar */
        nav .logo-img {
            height: 40px; /* Sesuaikan tinggi logo */
            width: auto;
        }
        
        nav .logo span {
            display: block;
            margin-top: 2px;
        }

        nav .nav-buttons a {
            margin-left: 15px;
            text-decoration: none;
            padding: 8px 20px;
            border: 1px solid var(--white-color);
            border-radius: 50px;
            color: var(--white-color);
            transition: all 0.3s ease;
            font-weight: 600;
        }

        nav .nav-buttons a:hover, nav .nav-buttons a:focus {
            background-color: var(--white-color);
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
            text-align: center;
        }

        .container h2 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-top: 50px;
            margin-bottom: 10px;
            text-shadow: 0 2px 5px rgba(0,0,0,0.2);
            animation: fadeInDown 0.8s ease;
        }

        .container > p {
             font-size: 1.1rem;
             font-weight: 300;
             margin-bottom: 30px;
             animation: fadeInUp 0.8s ease 0.2s;
             animation-fill-mode: backwards;
        }

        .highlight {
            color: var(--highlight-color);
        }

        .interactive-3d {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            color: var(--dark-text);
            animation: fadeIn 1s ease;
            transform-style: preserve-3d;
            transition: transform 0.1s linear;
        }
        
        .hero-box {
            margin: 30px auto;
            max-width: 600px;
        }
        
        .tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            border-radius: 50px;
            background: rgba(0,0,0,0.1);
            padding: 5px;
            display: inline-flex;
        }

        .tab-button {
            border: none;
            padding: 8px 25px;
            margin: 0;
            background-color: transparent;
            cursor: pointer;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            color: var(--light-text);
            font-weight: 600;
        }

        .tab-button.active {
            background-color: var(--secondary-color);
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .input-group {
            display: flex;
            margin-top: 10px;
            transform: translateZ(20px);
        }

        .input-group input {
            flex: 1;
            padding: 12px 15px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px 0 0 8px;
            outline: none;
            transition: box-shadow 0.3s ease;
        }

        .input-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(12, 107, 109, 0.3);
        }

        .input-group button {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .input-group button:hover {
            background-color: var(--secondary-color);
            transform: scale(1.05);
        }
        
        #searchResults {
            margin-top: 20px;
            color: var(--dark-text);
            text-align: left;
            animation: fadeIn 0.5s ease;
        }

        .search-item {
            background: rgba(255,255,255,0.5);
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .search-item:hover {
            transform: translateX(5px);
            background: rgba(255,255,255,0.8);
        }

        .card-stats {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .card {
            width: 240px;
            padding: 25px;
        }
        
        .card h4, .card p {
            transform: translateZ(30px);
            color: var(--light-text);
            text-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        .card h4 {
            margin: 10px 0 5px;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .card p {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .about {
            max-width: 600px;
            margin: 60px auto;
            background: rgba(0,0,0,0.2);
            padding: 30px;
            border-radius: 15px;
        }
        .about h3 { font-size: 1.8rem; margin-bottom: 15px; }
        .about p { font-size: 1rem; line-height: 1.7; font-weight: 300; }
        
        .loader {
            border: 4px solid #f3f3f3;
            border-radius: 50%;
            border-top: 4px solid var(--primary-color);
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>

<body>
    <nav>
        <div class="logo">
            <img src="{{ asset('storage/images/Logo Sourcent.png') }}" alt="Logo" class="logo-img">
            <span>E-Buana Procurement</span>
        </div>
        <div class="nav-buttons">
            <a href="/login">Masuk</a>
            <a href="/vendor/register">Pendaftaran</a>
        </div>
    </nav>

    <div class="container">
        <h2>Selamat Datang di <span class="highlight">EBP</span></h2>
        <p>Sistem Informasi Kinerja Vendor</p>

        <div class="hero-box interactive-3d">
            <div class="tabs">
                <button id="tabNama" class="tab-button active" onclick="switchTab('nama')">NAMA</button>
                <button id="tabNpwp" class="tab-button" onclick="switchTab('npwp')">NPWP</button>
            </div>

            <form id="searchForm" onsubmit="event.preventDefault(); search();">
                <input type="hidden" id="searchBy" value="nama">
                <div class="input-group">
                    <input type="text" id="searchInput" placeholder="Masukkan Nama Pelaku Usaha" autocomplete="off">
                    <button type="submit">Cari</button>
                </div>
            </form>

            <div id="searchResults"></div>
        </div>

        <div class="card-stats">
            <div class="card interactive-3d">
                <h4>Total Vendor</h4>
                <p>{{ $vendorCount }}</p>
            </div>
            <div class="card interactive-3d">
                <h4>Tender Aktif</h4>
                <p>{{ $tenderAktif }}</p>
            </div>
            <div class="card interactive-3d">
                <h4>PO Diterbitkan</h4>
                <p>{{ $poCount }}</p>
            </div>
        </div>

        <div class="about">
            <h3>Tentang Kami</h3>
            <p>
                Aplikasi ini merupakan sistem internal yang digunakan untuk mengelola data dan informasi kinerja serta kualifikasi vendor penyedia barang/jasa Sourcent.
            </p>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            const searchInput = document.getElementById('searchInput');
            document.getElementById('searchBy').value = tab;
            searchInput.placeholder = tab === 'nama' 
                ? 'Masukkan Nama Pelaku Usaha' 
                : 'Masukkan NPWP Pelaku Usaha';
            
            document.getElementById('tabNama').classList.toggle('active', tab === 'nama');
            document.getElementById('tabNpwp').classList.toggle('active', tab === 'npwp');
            searchInput.focus();
        }

        function search() {
            const keyword = document.getElementById('searchInput').value.trim();
            const by = document.getElementById('searchBy').value;
            const resultContainer = document.getElementById('searchResults');
            
            if (!keyword) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Mohon isi kolom pencarian terlebih dahulu.',
                    confirmButtonColor: 'var(--primary-color)'
                });
                return;
            }
            
            resultContainer.innerHTML = '<div class="loader"></div>';

            fetch(`/cari-vendor?by=${by}&q=${encodeURIComponent(keyword)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data.length) {
                        resultContainer.innerHTML = `<p style="color:var(--dark-text); text-align:center; padding:10px;">Tidak ditemukan hasil untuk "${keyword}".</p>`;
                    } else {
                        resultContainer.innerHTML = data.map(v =>
                            `<div class="search-item">
                                <strong>${v.company_name}</strong><br>
                                <small>NPWP: ${v.npwp}</small>
                            </div>`
                        ).join('');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    resultContainer.innerHTML = `<p style="color:red; text-align:center; padding:10px;">Terjadi kesalahan saat mengambil data.</p>`;
                });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const cards3D = document.querySelectorAll('.interactive-3d');
            
            cards3D.forEach(card => {
                const intensity = 20;
                
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    const rotateX = ((y - centerY) / centerY) * -intensity;
                    const rotateY = ((x - centerX) / centerX) * intensity;

                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.05, 1.05, 1.05)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
                });
            });
        });
    </script>
</body>

</html>