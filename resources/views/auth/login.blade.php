@extends('layouts.main') {{-- Gue saranin pakai main agar library GSAP & Font otomatis terpanggil --}}

@section('title', 'Login - Furni.')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    
    <div class="reveal" style="width: 100%; max-width: 400px;">
        <div class="text-center mb-4">
            <div class="display-4 mb-2">🛋️</div>
            <h2 class="display-serif fw-bold">Selamat Datang</h2>
            <p class="text-muted small text-uppercase ls-2">Masuk ke akun Anda</p>
        </div>

        <div class="card border-0 shadow-lg p-4 p-md-5" style="border-radius: 25px; background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
            <form method="POST" action="/login">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">EMAIL</label>
                    <input type="email" name="email" 
                           class="form-control form-control-lg border-0 bg-light rounded-4 px-4" 
                           placeholder="email@anda.com" required 
                           style="font-size: 0.9rem;">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">PASSWORD</label>
                    <input type="password" name="password" 
                           class="form-control form-control-lg border-0 bg-light rounded-4 px-4" 
                           placeholder="••••••••" required
                           style="font-size: 0.9rem;">
                </div>

                <button type="submit" class="btn btn-dark w-100 py-3 rounded-pill shadow-sm fw-bold transition-all" 
                        style="letter-spacing: 1px;">
                    LOG IN
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">
                    Belum punya akun? 
                    <a href="/register" class="text-dark fw-bold text-decoration-none border-bottom border-dark">Daftar</a>
                </p>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="/home" class="text-muted small text-decoration-none">← Kembali ke Beranda</a>
        </div>
    </div>

</div>

<style>
    /* Spasi antar huruf untuk kesan premium */
    .ls-2 { letter-spacing: 2px; }

    /* Input focus effect */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        transform: translateY(-2px);
    }

    .transition-all { transition: all 0.3s ease; }

    /* Dark Mode Adjustment */
    body.dark-mode .card {
        background: rgba(30, 30, 30, 0.9) !important;
    }
    body.dark-mode .bg-light {
        background-color: #2c2c2c !important;
        color: white;
    }
</style>
@endsection