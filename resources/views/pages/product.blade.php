@extends('layouts.main')

@section('title', 'Koleksi Furniture')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-5 reveal">
        <div>
            <h6 class="text-uppercase ls-2 mb-2" style="color: var(--accent); letter-spacing: 3px;">Our Collection</h6>
            <h2 class="display-serif m-0">Produk Terbaru</h2>
        </div>
        <div class="d-none d-md-block">
            <a href="/cart" class="btn btn-outline-dark rounded-pill px-4">
                View Cart ({{ count((array) session('cart')) }})
            </a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-md-6 col-lg-4 mb-4 reveal">
            <div class="card h-100 card-furniture overflow-hidden border-0 bg-transparent">
                
                <div class="position-relative overflow-hidden group shadow-sm rounded-4 mb-3" style="aspect-ratio: 4/5;">
                    @if($product->image)
                        <img 
                            src="{{ asset('uploads/products/'.$product->image) }}"
                            class="w-100 h-100 transition-transform duration-500"
                            style="object-fit: cover; transition: transform 0.6s ease;"
                            onmouseover="this.style.transform='scale(1.1)'"
                            onmouseout="this.style.transform='scale(1)'"
                        >
                    @else
                        <div class="bg-light w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                            No Image
                        </div>
                    @endif

                    @if($product->stock <= 5 && $product->stock > 0)
                        <span class="position-absolute top-0 start-0 m-3 badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm">
                            Limited Stock
                        </span>
                    @elseif($product->stock == 0)
                        <span class="position-absolute top-0 start-0 m-3 badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                            Sold Out
                        </span>
                    @endif
                </div>

                <div class="card-body p-0 d-flex flex-column text-center">
                    <h5 class="display-serif fs-4 mb-1 text-truncate">{{ $product->name }}</h5>
                    <p class="text-muted mb-2 small">Fine Furniture & Decor</p>
                    <p class="fw-bold mb-3 fs-5" style="color: var(--text-light)">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    {{-- TOMBOL BELI --}}
                    <form action="/cart/add/{{ $product->id }}" method="POST" class="mt-auto">
                        @csrf
                        <button class="btn btn-dark w-100 rounded-pill py-2 shadow-sm transition-all"
                            {{ $product->stock == 0 ? 'disabled' : '' }}
                            style="letter-spacing: 1px;">
                            {{ $product->stock == 0 ? 'Out of Stock' : 'ADD TO CART' }}
                        </button>
                    </form>
                </div>

            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 reveal">
            <div class="display-1 text-muted opacity-25">🛋️</div>
            <p class="lead mt-3 text-muted">Koleksi kami sedang dalam perjalanan.</p>
        </div>
        @endforelse
    </div>

    {{-- MOBILE FLOATING CART BUTTON --}}
    <div class="d-md-none position-fixed bottom-0 end-0 m-4 shadow-lg reveal" style="z-index: 1000;">
        <a href="/cart" class="btn btn-dark rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
            🛒
        </a>
    </div>
</div>

<style>
    /* Styling khusus agar grid terlihat mahal */
    .card-furniture {
        transition: transform 0.4s ease;
    }
    
    .ls-2 {
        letter-spacing: 2px;
    }

    /* Efek hover pada tombol */
    .btn-dark:hover:not(:disabled) {
        background-color: var(--accent);
        border-color: var(--accent);
        transform: scale(1.02);
    }

    /* Dark Mode Adjustment */
    body.dark-mode .bg-light {
        background-color: #252525 !important;
        color: #888 !important;
    }
</style>
@endsection