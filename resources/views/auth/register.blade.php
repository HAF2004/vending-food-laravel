@extends('layouts.app')

@section('title', 'Daftar - Vending Food')

@section('content')
    <div style="max-width: 400px; margin: 4rem auto;">
        <div class="card" style="padding: 2rem;">
            <div class="text-center" style="margin-bottom: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">🍔</div>
                <h1 style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">Daftar</h1>
                <p class="text-muted" style="font-size: 0.9rem;">Buat akun baru</p>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                        placeholder="Masukkan nama Anda" required autofocus>
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="contoh@email.com" required>
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Minimal 6 karakter" required>
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                        placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-primary"
                    style="width: 100%; justify-content: center; padding: 0.75rem;">
                    Daftar
                </button>
            </form>

            <div class="text-center mt-4">
                <p style="color: #64748b; font-size: 0.9rem;">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                        style="color: #0f172a; font-weight: 500; text-decoration: none;">Masuk</a>
                </p>
            </div>
        </div>
    </div>
@endsection