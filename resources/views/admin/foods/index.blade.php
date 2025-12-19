@extends('layouts.app')

@section('title', 'Kelola Makanan - Vending Food')

@section('content')
    <div class="flex justify-between items-center" style="margin-bottom: 1.5rem;">
        <div>
            <h1 class="page-title">🍔 Kelola Makanan</h1>
            <p class="text-muted">Kelola daftar makanan yang tersedia</p>
        </div>
        <a href="{{ route('admin.foods.create') }}" class="btn btn-primary">
            ➕ Tambah Makanan
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($foods as $index => $food)
                        <tr>
                            <td>{{ $foods->firstItem() + $index }}</td>
                            <td>
                                @if($food->image)
                                    <img src="{{ asset($food->image) }}" alt="{{ $food->name }}"
                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
                                @else
                                    <div
                                        style="width: 60px; height: 60px; background: linear-gradient(135deg, #f8fafc, #e2e8f0); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                        🍔
                                    </div>
                                @endif
                            </td>
                            <td style="font-weight: 500; color: #0f172a;">{{ $food->name }}</td>
                            <td>Rp {{ number_format($food->price, 0, ',', '.') }}</td>
                            <td>
                                @if($food->stock < 5)
                                    <span class="badge badge-danger">{{ $food->stock }}</span>
                                @elseif($food->stock < 10)
                                    <span class="badge badge-warning">{{ $food->stock }}</span>
                                @else
                                    <span class="badge badge-success">{{ $food->stock }}</span>
                                @endif
                            </td>
                            <td>
                                @if($food->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.foods.edit', $food) }}" class="btn btn-secondary"
                                        style="padding: 0.4rem 0.75rem;">
                                        ✏️
                                    </a>
                                    <form action="{{ route('admin.foods.destroy', $food) }}" method="POST"
                                        onsubmit="return confirm('Hapus makanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.75rem;">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 3rem; color: #64748b;">
                                Belum ada data makanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($foods->hasPages())
            <div class="pagination">
                {{ $foods->links() }}
            </div>
        @endif
    </div>
@endsection