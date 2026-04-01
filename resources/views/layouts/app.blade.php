<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚📚Perpustakaan Sinta📚📚</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* 1. Gradasi Background Halaman (Biru Muda ke Pink Pastel) */
        body {
            background: linear-gradient(135deg, #e0f2ff 0%, #ffe4f0 100%) !important;
            min-height: 100vh;
            font-family: 'Segoe UI', Roboto, sans-serif;
            color: #4a6d8c;
        }

        /* 2. Navbar Aesthetic dengan Gradasi Biru Cerah */
        .navbar-custom {
            background: linear-gradient(90deg, #74b9ff 0%, #81ecec 100%) !important;
            box-shadow: 0 4px 20px rgba(116, 185, 255, 0.3);
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #ffffff !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* 3. Hover Effect pada Menu Navigasi */
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 8px;
            padding: 8px 15px !important;
            border-radius: 12px;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* 4. Tombol Logout Kustom (Pink Peach) */
        .btn-logout {
            background-color: #fab1a0;
            border: none;
            color: white;
            font-weight: 700;
            border-radius: 12px;
            padding: 7px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(250, 177, 160, 0.3);
        }

        .btn-logout:hover {
            background-color: #ffffff;
            color: #ff7675;
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(250, 177, 160, 0.4);
        }

        /* 5. Container Content dengan Efek Glassmorphism Putih Bersih */
        .main-content {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(174, 190, 205, 0.2);
            margin-top: 40px;
            margin-bottom: 50px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Navbar Toggler kustom */
        .navbar-toggler {
            border: none !important;
        }
        .navbar-toggler:focus {
            box-shadow: none !important;
        }

        .modal-backdrop.fade.show
        {
            display: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">📚📚Perpustakaan Sinta📚📚</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            @auth
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/buku">Daftar Buku</a></li>
                    
                    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                    <li class="nav-item"><a class="nav-link" href="/kategori">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="/laporan">Laporan</a></li>
                    @endif

                    <li class="nav-item"><a class="nav-link" href="/peminjaman">Peminjaman</a></li>

                    @if(auth()->user()->role == 'peminjam')
                    <li class="nav-item"><a class="nav-link" href="/koleksi">Koleksi</a></li>
                    @endif
                </ul>
                
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button class="btn btn-logout btn-sm" type="submit">Keluar</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <div class="container">
        <div class="main-content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>