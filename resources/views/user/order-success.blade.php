@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Vending Food')

@section('content')
    <div style="max-width: 500px; margin: 3rem auto; text-align: center;">
        <div class="card" style="padding: 3rem 2rem;">
            <div class="success-icon">✅</div>

            <h1 style="font-size: 1.75rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">
                Makanan Berhasil Dipesan!
            </h1>

            <p class="text-muted" style="margin-bottom: 2rem;">
                Terima kasih telah memesan. Pesanan Anda sedang diproses.
            </p>

            <div style="background: #f8fafc; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; text-align: left;">
                <div
                    style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
                    <span class="text-muted">ID Pesanan</span>
                    <span style="font-weight: 600; color: #0f172a;">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>

                <div style="margin-bottom: 1rem;">
                    <div class="text-muted" style="margin-bottom: 0.5rem; font-size: 0.875rem;">Detail Pesanan</div>
                    @foreach($order->details as $detail)
                        <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; color: #374151;">
                            <span>{{ $detail->food->name ?? 'Makanan' }} × {{ $detail->quantity }}</span>
                            <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                    <span style="font-weight: 600; color: #0f172a;">Total</span>
                    <span style="font-size: 1.25rem; font-weight: 700; color: #10b981;">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <a href="{{ route('menu.index') }}" class="btn btn-primary"
                style="width: 100%; justify-content: center; padding: 0.875rem;">
                🍔 Pesan Lagi
            </a>
        </div>
    </div>
@endsection