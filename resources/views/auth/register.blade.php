@extends('layouts.main')

@section('title', 'Daftar Akun - Furni.')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center py-5" style="min-height: 90vh; background: linear-gradient(135deg, #fdfbf7 0%, #f5f1ed 100%);">
    
    <div class="reveal" style="width: 100%; max-width: 480px;">
        <div class="text-center mb-4">
            <div class="display-5 mb-2">✨</div>
            <h2 class="display-serif fw-bold">Mulai Perjalanan Anda</h2>
            <p class="text-muted small text-uppercase ls-2">Daftar untuk akses koleksi eksklusif</p>
        </div>

        <div class="card border-0 shadow-lg p-4 p-md-5" style="border-radius: 30px; background: rgba(255,255,255,0.85); backdrop-filter: blur(15px);">
            <form method="POST" action="/register">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted ms-2">NAMA LENGKAP</label>
                    <input type="text" name="name" 
                           class="form-control form-control-lg border-0 bg-light rounded-4 px-4" 
                           placeholder="John Doe" required 
                           style="font-size: 0.9rem; height: 55px;">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted ms-2">EMAIL</label>
                    <input type="email" name="email" 
                           class="form-control form-control-lg border-0 bg-light rounded-4 px-4" 
                           placeholder="john@example.com" required 
                           style="font-size: 0.9rem; height: 55px;">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-muted ms-2">PASSWORD</label>
                        <input type="password" name="password" 
                               class="form-control form-control-lg border-0 bg-light rounded-4 px-4" 
                               placeholder="••••••••" required
                               style="font-size: 0.9rem; height: 55px;">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-muted ms-2">KONFIRMASI</label>
                        <input type="password" name="password_confirmation" 
                               class="form-control form-control-lg border-0 bg-light rounded-4 px-4" 
                               placeholder="••••••••" required
                               style="font-size: 0.9rem; height: 55px;">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-3 rounded-pill shadow-sm fw-bold transition-all" 
                        style="letter-spacing: 1px; height: 55px;">
                    CREATE ACCOUNT
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">
                    Sudah menjadi bagian dari kami? 
                    <a href="/login" class="text-dark fw-bold text-decoration-none border-bottom border-dark">Login</a>
                </p>
            </div>
        </div>

        <p class="text-center mt-4 text-muted small opacity-75">
            © {{ date('Y') }} Furniture. <br> 
            Created by kelompok sixseven.
        </p>
    </div>

</div>

<style>
    /* Letter spacing untuk vibe premium */
    .ls-2 { letter-spacing: 2px; }

    /* Animasi input saat diklik */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 10px 25px rgba(139, 94, 60, 0.1) !important; /* Aksen warna kayu dikit */
        transform: translateY(-3px);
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