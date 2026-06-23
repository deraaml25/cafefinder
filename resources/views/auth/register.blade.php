@extends('layouts.app')

@section('title', 'Register - CafeFinder')

@push('styles')
<style>
.auth-page {
    min-height: calc(100vh - 200px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 0;
}

.auth-card {
    width: 100%;
    max-width: 440px;
    background: var(--white);
    border-radius: 28px;
    border: 1px solid var(--gray-100);
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
}

.auth-header {
    text-align: center;
    padding: 2.5rem 2.5rem 1.5rem;
}

.auth-icon {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    box-shadow: 0 12px 28px rgba(74, 52, 42, 0.3);
}

.auth-icon i {
    font-size: 1.75rem;
    color: var(--white);
}

.auth-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
}

.auth-subtitle {
    color: var(--gray-500);
    font-size: 0.9375rem;
}

.auth-body {
    padding: 1.5rem 2.5rem 2.5rem;
}

.auth-footer {
    text-align: center;
    padding: 1.5rem 2.5rem 2rem;
    border-top: 1px solid var(--gray-100);
    background: var(--gray-50);
}

.auth-link {
    color: var(--primary);
    font-weight: 600;
    transition: color 0.2s;
}

.auth-link:hover {
    color: var(--primary-light);
}

.form-hint {
    font-size: 0.8125rem;
    color: var(--gray-400);
    margin-top: 0.5rem;
}
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-card fade-in">
        <div class="auth-header">
            <div class="auth-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1 class="auth-title">Buat Akun</h1>
            <p class="auth-subtitle">Bergabung dengan komunitas CafeFinder</p>
        </div>

        <div class="auth-body">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus style="@error('name') border-color: var(--danger); @enderror">
                    @error('name')
                        <div style="color: var(--danger); font-size: 0.8125rem; margin-top: 0.375rem; font-weight: 500;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required style="@error('email') border-color: var(--danger); @enderror">
                    @error('email')
                        <div style="color: var(--danger); font-size: 0.8125rem; margin-top: 0.375rem; font-weight: 500;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 8 karakter, huruf besar, kecil, angka, simbol" required minlength="8" style="@error('password') border-color: var(--danger); @enderror">
                    @error('password')
                        <div style="color: var(--danger); font-size: 0.8125rem; margin-top: 0.375rem; font-weight: 500;">{{ $message }}</div>
                    @else
                        <p class="form-hint">Min. 8 karakter, harus ada huruf kapital, huruf kecil, angka, dan simbol (@$!%*#?&^)</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Masukkan ulang password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                    <i class="fas fa-user-plus"></i>
                    Daftar
                </button>
            </form>
        </div>

        <div class="auth-footer">
            <p style="color: var(--gray-500);">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="auth-link">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection