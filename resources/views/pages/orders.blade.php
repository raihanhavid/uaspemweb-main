@extends('layouts.main')

@section('title', 'Riwayat Belanja')

@section('content')
<div class="container py-5">
    <div class="mb-5 reveal">
        <h6 class="text-uppercase fw-bold ls-3 mb-2" style="color: var(--accent); letter-spacing: 3px;">Transaction History</h6>
        <h2 class="display-serif m-0">Riwayat Belanja Anda</h2>
        <p class="text-muted small">Pantau status pesanan dan daftar furniture yang telah Anda beli.</p>
    </div>

    <div class="card border-0 shadow-sm p-4 reveal" style="border-radius: 20px; background: rgba(255,255,255,0.9);">
        <div class="table-responsive">
            <table class="table table-borderless align-middle m-0">
                <thead class="table-light" style="border-radius: 10px;">
                    <tr>
                        <th class="py-3 px-4 small fw-bold text-muted">ID PESANAN</th>
                        <th class="py-3 small fw-bold text-muted">TANGGAL</th>
                        <th class="py-3 small fw-bold text-muted">TOTAL BAYAR</th>
                        <th class="py-3 small fw-bold text-muted text-center">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr style="border-bottom: 1px solid #f5f1ed;">
                            <td class="py-4 px-4 fw-bold">#{{ $order->id }}</td>
                            <td class="py-4 text-muted">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="py-4 fw-semibold">Rp {{ number_format($order->total_price ?? $order->total, 0, ',', '.') }}</td>
                            <td class="py-4 text-center">
                                @if(($order->status ?? '') == 'pending')
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Menunggu Pembayaran</span>
                                @elseif(($order->status ?? '') == 'processing')
                                    <span class="badge bg-info text-dark rounded-pill px-3 py-2">Diproses</span>
                                @elseif(($order->status ?? '') == 'completed')
                                    <span class="badge bg-success rounded-pill px-3 py-2">Selesai</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">{{ $order->status ?? 'Success' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="display-4 opacity-25">📦</div>
                                <p class="text-muted mt-3 mb-0">Belum ada riwayat transaksi belanja.</p>
                                <a href="/product" class="btn btn-dark btn-sm rounded-pill px-4 mt-3">Mulai Belanja</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection