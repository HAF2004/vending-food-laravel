@extends('layouts.app')

@section('title', 'Detail Pesanan - Vending Food')

@section('content')
    <div class="flex justify-between items-center" style="margin-bottom: 1.5rem;">
        <div>
            <h1 class="page-title">📋 Detail Pesanan #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-muted">Detail lengkap pesanan</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Informasi Pemesan</h2>
            </div>
            <div style="display: grid; gap: 1rem;">
                <div>
                    <div class="text-muted" style="font-size: 0.8rem; margin-bottom: 0.25rem;">Nama</div>
                    <div style="font-weight: 500; color: #0f172a;">{{ $order->user->name }}</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.8rem; margin-bottom: 0.25rem;">Email</div>
                    <div style="font-weight: 500; color: #0f172a;">{{ $order->user->email }}</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.8rem; margin-bottom: 0.25rem;">Tanggal Pesan</div>
                    <div style="font-weight: 500; color: #0f172a;">{{ $order->created_at->format('d F Y, H:i') }}</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.8rem; margin-bottom: 0.25rem;">Status</div>
                    <span class="badge badge-success">Success</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Ringkasan</h2>
            </div>
            <div style="display: grid; gap: 1rem;">
                <div>
                    <div class="text-muted" style="font-size: 0.8rem; margin-bottom: 0.25rem;">Total Item</div>
                    <div style="font-weight: 500; color: #0f172a;">{{ $order->details->sum('quantity') }} item</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size: 0.8rem; margin-bottom: 0.25rem;">Total Harga</div>
                    <div style="font-size: 1.75rem; font-weight: 700; color: #10b981;">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Detail Makanan</h2>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Makanan</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->details as $detail)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    @if($detail->food && $detail->food->image)
                                        <img src="{{ asset($detail->food->image) }}" alt="{{ $detail->food->name ?? 'Deleted' }}"
                                            style="width: 50px; height: 50px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
                                    @else
                                        <div
                                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #f8fafc, #e2e8f0); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                                            🍔
                                        </div>
                                    @endif
                                    <span
                                        style="font-weight: 500; color: #0f172a;">{{ $detail->food->name ?? 'Makanan Dihapus' }}</span>
                                </div>
                            </td>
                            <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td style="font-weight: 500;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background: #f8fafc;">
                        <td colspan="3" class="text-right" style="font-weight: 600; color: #0f172a;">Total</td>
                        <td style="font-weight: 700; color: #10b981; font-size: 1.125rem;">Rp
                            {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection