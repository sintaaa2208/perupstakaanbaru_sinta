@extends('layouts.app')

@section('content')
<style>
    /* 1. Background halaman: Biru Muda ke Pink Muda (Soft Gradient) */
    body {
        background: linear-gradient(135deg, #e0f2ff 0%, #ffe4f0 100%) !important;
        min-height: 100vh;
    }

    /* 2. Card Aesthetic dengan efek Glassmorphism halus */
    .custom-card {
        border: none;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 15px 35px rgba(174, 190, 205, 0.3) !important;
    }

    .custom-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(174, 190, 205, 0.4) !important;
    }

    /* 3. Header: Gradasi Biru Cerah ke Biru Langit */
    .custom-header {
        background: linear-gradient(45deg, #74b9ff, #81ecec) !important;
        color: white !important;
        border-bottom: none;
        padding: 2rem 1.5rem !important;
    }

    .custom-header h4 {
        font-weight: 800;
        letter-spacing: 2px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .custom-header small {
        opacity: 0.9;
        font-weight: 300;
    }

    /* 4. Tombol: Gradasi Biru ke Pink (Aesthetic Mix) */
    .btn-gradient {
        background: linear-gradient(45deg, #74b9ff, #fab1a0) !important;
        border: none !important;
        color: white !important;
        border-radius: 12px;
        padding: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        text-transform: uppercase;
    }

    .btn-gradient:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 20px rgba(116, 185, 255, 0.4);
        opacity: 0.95;
        color: #fff;
    }

    /* 5. Input styling: Border biru muda */
    .form-control {
        border-radius: 12px;
        border: 1px solid #d1e9ff;
        padding: 12px 15px;
        background-color: rgba(255, 255, 255, 0.8);
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #74b9ff;
        background-color: #fff;
        box-shadow: 0 0 0 0.25rem rgba(116, 185, 255, 0.15);
    }

    /* 6. Link & Label: Warna Biru Gelap yang Soft */
    .link-aesthetic {
        color: #0984e3;
        text-decoration: none;
        font-weight: 700;
        transition: 0.3s;
    }

    .link-aesthetic:hover {
        color: #fab1a0; /* Berubah jadi pink saat hover */
        text-decoration: none;
    }

    label {
        color: #576574;
        font-weight: 600;
        margin-bottom: 8px;
        margin-left: 5px;
        font-size: 0.9rem;
    }

    /* Alert Styling */
    .alert {
        border-radius: 12px;
        border: none;
    }
</style>

<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-4">
        <div class="card shadow-lg custom-card">
            <div class="card-header text-center custom-header">
                <h4 class="mb-0" style="letter-spacing: 1px;">LOGIN</h4>
                <small>Selamat Datang di Perpustakaan Digital</small>
            </div>
            
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success" style="border-radius: 10px;">{{ session('success') }}</div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger" style="border-radius: 10px;">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    
                    <div class="mb-4">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn btn-gradient w-100 shadow-sm">Masuk Sekarang</button>
                </form>
                
                <div class="mt-4 text-center">
                    <p class="text-muted small">Belum punya akun? 
                        <a href="{{ route('register') }}" class="link-aesthetic">Buat Akun Baru</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection