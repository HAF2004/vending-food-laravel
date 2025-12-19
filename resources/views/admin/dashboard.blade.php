@extends('layouts.app')

@section('title', 'Dashboard Admin - Vending Food')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="page-title">📊 Dashboard</h1>
            <p class="text-muted">Selamat datang kembali, {{ auth()->user()->name }}!</p>
        </div>
    </div>

    <div class="stats-grid" style="margin-bottom: 2rem;">
        <div class="stat-card">
            <div class="stat-icon" style="background: #dbeafe;">🍔</div>
            <div>
                <div class="stat-value">{{ $stats['total_foods'] }}</div>
                <div class="stat-label">Total Makanan</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #d1fae5;">📦</div>
            <div>
                <div class="stat-value">{{ $stats['total_orders'] }}</div>
                <div class="stat-label">Total Pesanan</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #e9d5ff;">👥</div>
            <div>
                <div class="stat-value">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Total User</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #fef3c7;">⚠️</div>
            <div>
                <div class="stat-value">{{ $stats['low_stock'] }}</div>
                <div class="stat-label">Stok Menipis</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Aksi Cepat</h2>
        </div>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('admin.foods.create') }}" class="btn btn-primary">
                ➕ Tambah Makanan
            </a>
            <a href="{{ route('admin.foods.index') }}" class="btn btn-secondary">
                📋 Kelola Makanan
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                📊 Lihat Laporan
            </a>
        </div>
    </div>
@endsection