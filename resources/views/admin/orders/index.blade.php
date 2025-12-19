@extends('layouts.app')

@section('title', 'Laporan Pesanan - Vending Food')

@section('content')
    <div class="flex justify-between items-center" style="margin-bottom: 1.5rem;">
        <div>
            <h1 class="page-title">📊 Laporan Pesanan</h1>
            <p class="text-muted">Lihat semua pesanan yang masuk</p>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pesanan</th>
                        <th>Pemesan</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $index => $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $index }}</td>
                            <td style="font-weight: 600; color: #0f172a;">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div>
                                    <div style="font-weight: 500; color: #0f172a;">{{ $order->user->name }}</div>
                                    <div style="font-size: 0.75rem; color: #64748b;">{{ $order->user->email }}</div>
                                </div>
                            </td>
                            <td>{{ $order->details->count() }} item</td>
                            <td style="font-weight: 500;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge badge-success">Success</span></td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary"
                                    style="padding: 0.4rem 0.75rem;">
                                    👁️ Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center" style="padding: 3rem; color: #64748b;">
                                Belum ada data pesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="pagination">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection