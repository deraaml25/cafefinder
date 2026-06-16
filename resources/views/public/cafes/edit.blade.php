@extends('layouts.app')

@section('title', 'Kelola Profil')

@push('styles')
<style>
    .profile-container {
        max-width: 800px;
        margin: 4rem auto;
    }
</style>
@endpush

@section('content')
<div class="container profile-container">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title" style="font-size: 1.5rem; font-weight: 700; margin-bottom: 2rem;">Kelola Profil</h2>

            @if (session('success'))
                <div class="alert alert-success" style="margin-bottom: 1.5rem;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Bagian Informasi Profil --}}
            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">Informasi Akun</h3>
                <p style="color: var(--gray-500); margin-bottom: 1.5rem;">Perbarui informasi profil dan alamat email akun Anda.</p>

                <div class="form-group">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                     @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Bagian Perbarui Password --}}
                <div style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-100);">
                    <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">Perbarui Password</h3>
                    <p style="color: var(--gray-500); margin-bottom: 1.5rem;">Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman. Kosongkan jika tidak ingin mengubah.</p>

                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection