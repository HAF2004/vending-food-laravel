@extends('layouts.app')

@section('title', 'Tambah Makanan - Vending Food')

@section('content')
    <div class="flex justify-between items-center" style="margin-bottom: 1.5rem;">
        <div>
            <h1 class="page-title">➕ Tambah Makanan</h1>
            <p class="text-muted">Tambah makanan baru ke menu</p>
        </div>
        <a href="{{ route('admin.foods.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('admin.foods.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nama Makanan</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                    placeholder="Masukkan nama makanan" required>
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price" class="form-label">Harga (Rp)</label>
                <input type="number" id="price" name="price" class="form-control" value="{{ old('price') }}"
                    placeholder="15000" min="0" required>
                @error('price')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', 0) }}"
                    placeholder="10" min="0" required>
                @error('stock')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Gambar (Opsional)</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" style="padding: 0.5rem;">
                @error('image')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="width: auto; accent-color: #0f172a;">
                <label for="is_active" style="margin: 0; font-weight: normal;">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">
                💾 Simpan
            </button>
        </form>
    </div>
@endsection