@extends('layouts.app')

@section('content')
<style>
    /* Card Styling yang Soft & Aesthetic */
    .register-card {
        border: none;
        border-radius: 30px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.7); /* Efek Transparansi */
        backdrop-filter: blur(15px); /* Blur latar belakang */
        transition: all 0.4s ease;
        box-shadow: 0 15px 35px rgba(174, 190, 205, 0.3) !important;
    }

    .register-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(174, 190, 205, 0.4) !important;
    }

    /* Header dengan Gradasi Biru Cerah ke Pink Soft */
    .register-header {
        background: linear-gradient(45deg, #74b9ff, #fab1a0) !important;
        color: white !important;
        padding: 2.5rem 2rem !important;
        border-bottom: none;
    }

    .register-header h4 {
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 5px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* Input Form Styling - Biru Muda */
    .form-label-custom {
        color: #5a7d9a;
        font-weight: 700;
        margin-left: 8px;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control-custom {
        border-radius: 15px;
        border: 1px solid #d1e9ff;
        padding: 12px 18px;
        background-color: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
    }

    .form-control-custom:focus {
        border-color: #74b9ff;
        background-color: #fff;
        box-shadow: 0 0 0 0.25rem rgba(116, 185, 255, 0.15);
        outline: none;
    }

    /* Tombol Daftar dengan Gradasi Biru ke Pink (Aesthetic Mix) */
    .btn-register-gradient {
        background: linear-gradient(45deg, #0984e3, #ff7675) !important;
        border: none !important;
        color: white !important;
        border-radius: 15px;
        padding: 14px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        box-shadow: 0 8px 20px rgba(116, 185, 255, 0.3);
        transition: all 0.3s ease;
    }

    .btn-register-gradient:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 25px rgba(255, 118, 117, 0.4);
        filter: brightness(1.1);
        color: #fff;
    }

    /* Styling Textarea */
    textarea.form-control-custom {
        min-height: 110px;
        resize: none;
    }

    /* Link Masuk */
    .link-login {
        color: #0984e3;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }

    .link-login:hover {
        color: #ff7675;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg register-card">
            <div class="card-header text-center register-header">
                <h4>Registrasi</h4>
                <p class="mb-0 opacity-75">Bergabunglah dengan Perpustakaan Digital</p>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label-custom">Username</label>
                            <input type="text" name="username" class="form-control form-control-custom" placeholder="Username" required>
                        </div>
                        
                        <div class="mb-3 col-md-6">
                            <label class="form-label-custom">Email</label>
                            <input type="email" name="email" class="form-control form-control-custom" placeholder="Email" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Password</label>
                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-custom" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label-custom">Alamat</label>
                        <textarea name="alamat" class="form-control form-control-custom" placeholder="Alamat Lengkap" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-register-gradient w-100">Daftar Akun</button>
                    
                    <div class="mt-4 text-center">
                        <p class="text-muted small">Sudah memiliki akun? 
                            <a href="{{ route('login') }}" style="color: #b03060; font-weight: 700; text-decoration: none;">Masuk di sini</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection