@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="position-relative overflow-hidden p-3 p-md-5 text-center bg-transparent">
    <div class="col-md-8 p-lg-5 mx-auto my-5 reveal">
        <h6 class="text-uppercase fw-bold ls-2" style="color: var(--accent); letter-spacing: 3px;">
            {{ auth()->user()->role === 'admin' ? 'Administrative Access' : 'Customer Workspace' }}
        </h6>
        <h1 class="display-2 display-serif mb-3 hero-title-text">
            Halo, {{ explode(' ', auth()->user()->name)[0] }} 👋
        </h1>
        <p class="lead fw-normal text-muted mb-4">
            Selamat datang di <span class="fw-semibold text-dark brand-highlight">sixseven furniture</span>
        </p>
    </div>
    
    <div class="product-device shadow-sm d-none d-md-block"></div>
    <div class="product-device product-device-2 shadow-sm d-none d-md-block"></div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center mb-5 reveal">
        <div class="col-auto">
            <div class="px-4 py-2 rounded-pill bg-dark text-white d-inline-block shadow-sm">
                <small>Logged in as: <strong>{{ strtoupper(auth()->user()->role) }}</strong></small>
            </div>
        </div>
    </div>

    <div class="row justify-content-center g-4">

        {{-- ================= MENU KHUSUS ADMIN ================= --}}
        @if(auth()->user()->role === 'admin')

            <div class="col-md-5 col-lg-4 reveal">
                <div class="card p-4 h-100 border-0 shadow-sm text-center card-furniture">
                    <div class="mb-4 mt-3">
                        <span class="p-4 rounded-circle display-6 icon-box">🛠️</span>
                    </div>
                    <h4 class="display-serif mb-3 fw-bold">Kelola Produk</h4>
                    <p class="text-muted px-3 small">
                        Kendali penuh atas inventory. Tambah, perbarui, atau hapus koleksi furniture Anda.
                    </p>
                    <div class="mt-auto pt-4 pb-3">
                        <a href="/admin/product" class="btn btn-dark w-75 rounded-pill py-2 btn-custom-accent">
                            Manage Product
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-5 col-lg-4 reveal">
                <div class="card p-4 h-100 border-0 shadow-sm text-center card-furniture">
                    <div class="mb-4 mt-3">
                        <span class="p-4 rounded-circle display-6 icon-box">📦</span>
                    </div>
                    <h4 class="display-serif mb-3 fw-bold">Pesanan Masuk</h4>
                    <p class="text-muted px-3 small">
                        Pantau setiap transaksi pelanggan yang masuk secara real-time.
                    </p>
                    <div class="mt-auto pt-4 pb-3">
                        <a href="/admin/orders" class="btn btn-dark w-75 rounded-pill py-2 btn-custom-accent">
                            Lihat Pesanan
                        </a>
                    </div>
                </div>
            </div>

        {{-- ================= MENU KHUSUS USER ================= --}}
        @else

            <div class="col-md-5 col-lg-4 reveal">
                <div class="card p-4 h-100 border-0 shadow-sm text-center card-furniture">
                    <div class="mb-4 mt-3">
                        <span class="p-4 rounded-circle display-6 icon-box">🛍️</span>
                    </div>
                    <h4 class="display-serif mb-3 fw-bold">Katalog Produk</h4>
                    <p class="text-muted px-3 small">
                        Temukan desain interior terbaru dan furniture minimalis untuk ruang impian Anda.
                    </p>
                    <div class="mt-auto pt-4 pb-3">
                        <a href="/product" class="btn btn-dark w-75 rounded-pill py-2 btn-custom-accent">
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-5 col-lg-4 reveal">
                <div class="card p-4 h-100 border-0 shadow-sm text-center card-furniture">
                    <div class="mb-4 mt-3">
                        <span class="p-4 rounded-circle display-6 icon-box">📜</span>
                    </div>
                    <h4 class="display-serif mb-3 fw-bold">Riwayat Belanja</h4>
                    <p class="text-muted px-3 small">
                        Cek status pesanan Anda dan daftar furniture yang pernah Anda beli sebelumnya.
                    </p>
                    <div class="mt-auto pt-4 pb-3">
                        <a href="/orders" class="btn btn-outline-dark w-75 rounded-pill py-2 btn-custom-outline">
                            My Orders
                        </a>
                    </div>
                </div>
            </div>

        @endif

    </div>
</div>

<style>
    /* Vibe Coding Decor & Colors */
    .hero-title-text {
        background: linear-gradient(180deg, #2d2d2d 0%, #111111 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .icon-box {
        background-color: #f5f1ed !important;
        display: inline-block;
        padding: 20px !important;
    }

    .card-furniture {
        background-color: #ffffff;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .btn-custom-accent:hover {
        background-color: var(--accent) !important;
        border-color: var(--accent) !important;
    }

    .product-device {
        position: absolute;
        right: 10%;
        bottom: -30%;
        width: 300px;
        height: 540px;
        background-color: #333;
        border-radius: 21px;
        transform: rotate(30deg);
        z-index: -1;
        opacity: 0.02;
    }
    
    .product-device-2 {
        top: -25%;
        right: auto;
        left: 5%;
        background-color: var(--accent);
        opacity: 0.04;
    }

    /* Dark Mode Theme Compatibility */
    body.dark-mode .hero-title-text {
        background: linear-gradient(180deg, #ffffff 0%, #dddddd 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    body.dark-mode .brand-highlight {
        color: #ffffff !important;
    }
    body.dark-mode .card-furniture {
        background-color: #1e1e1e !important;
    }
    body.dark-mode .icon-box {
        background-color: #2a2a2a !important;
    }
    body.dark-mode .btn-custom-outline {
        color: #eaeaea;
        border-color: #eaeaea;
    }
    body.dark-mode .btn-custom-outline:hover {
        background-color: #eaeaea;
        color: #121212;
    }
</style>
@endsection