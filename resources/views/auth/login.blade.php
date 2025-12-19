@extends('layouts.app')

@section('title', 'Login - Vending Food')

@section('content')
    <div style="max-width: 400px; margin: 4rem auto;">
        <div class="card" style="padding: 2rem;">
            <div class="text-center" style="margin-bottom: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 0.5rem;">🍔</div>
                <h1 style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">Masuk</h1>
                <p class="text-muted" style="font-size: 0.9rem;">Masuk ke akun Anda</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="contoh@email.com" required autofocus>
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••"
                        required>
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" id="remember" name="remember" style="width: auto; accent-color: #0f172a;">
                    <label for="remember" style="margin: 0; font-weight: normal; font-size: 0.875rem; color: #64748b;">Ingat
                        saya</label>
                </div>

                <button type="submit" class="btn btn-primary"
                    style="width: 100%; justify-content: center; padding: 0.75rem;">
                    Masuk
                </button>
            </form>

            <div class="text-center mt-4">
                <p style="color: #64748b; font-size: 0.9rem;">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                        style="color: #0f172a; font-weight: 500; text-decoration: none;">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>
@endsection