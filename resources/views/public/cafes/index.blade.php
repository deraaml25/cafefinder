@extends('layouts.app')

@section('title', 'CafeFinder - Temukan Kafe Impian Anda')

@push('styles')
<style>
.hero-section {
    min-height: 90vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, var(--gray-800) 0%, var(--gray-900) 100%);
}

.hero-bg {
    position: absolute;
    inset: 0;
    z-index: 0;
}

.hero-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 20% 80%, rgba(74, 52, 42, 0.4) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(107, 78, 61, 0.3) 0%, transparent 50%),
        url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1600') center/cover no-repeat;
    opacity: 0.6;
}

.hero-bg::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.5) 100%);
}

.hero-content {
    position: relative;
    z-index: 1;
    text-align: center;
    color: var(--white);
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 1.5rem;
}

.hero-title {
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, var(--white) 0%, var(--gray-300) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.25rem;
    color: var(--gray-400);
    margin-bottom: 2.5rem;
    line-height: 1.7;
}

.hero-search {
    display: flex;
    gap: 1rem;
    max-width: 600px;
    margin: 0 auto;
    background: var(--white);
    padding: 0.5rem;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.hero-search input {
    flex: 1;
    border: none;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    background: transparent;
    border-radius: 16px;
}

.hero-search input:focus {
    outline: none;
    box-shadow: none;
}

.hero-search button {
    padding: 1rem 2rem;
    border-radius: 16px;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 4rem;
}

.hero-stat {
    text-align: center;
}

.hero-stat-value {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--white);
}

.hero-stat-label {
    font-size: 0.875rem;
    color: var(--gray-400);
}

/* Featured Section */
.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(74, 52, 42, 0.1);
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--primary);
    margin-bottom: 1rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.75rem;
}

.section-subtitle {
    font-size: 1.125rem;
    color: var(--gray-500);
    max-width: 600px;
    margin: 0 auto;
}

/* Cafe Cards */
.cafe-card {
    background: var(--white);
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--gray-100);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.cafe-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 24px 48px rgba(0, 0, 0, 0.12);
    border-color: transparent;
}

.cafe-card-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.cafe-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.cafe-card:hover .cafe-card-image img {
    transform: scale(1.08);
}

.cafe-card-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.5rem 1rem;
    background: var(--white);
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.875rem;
    color: var(--gray-800);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.cafe-card-body {
    padding: 1.5rem;
}

.cafe-card-location {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.8125rem;
    color: var(--gray-500);
    margin-bottom: 0.5rem;
}

.cafe-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.75rem;
}

.cafe-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--gray-100);
}

.cafe-card-rating {
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.cafe-card-rating i {
    color: #F59E0B;
}

.cafe-card-rating span {
    font-weight: 600;
    color: var(--gray-800);
}

.cafe-card-reviews {
    font-size: 0.8125rem;
    color: var(--gray-400);
}

.cafe-card-facilities {
    display: flex;
    gap: 0.5rem;
}

.cafe-card-facility {
    padding: 0.375rem 0.75rem;
    background: var(--gray-50);
    border-radius: 8px;
    font-size: 0.75rem;
    color: var(--gray-600);
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 32px;
    padding: 4rem;
    text-align: center;
    color: var(--white);
    position: relative;
    overflow: hidden;
}

.cta-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.cta-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 1rem;
}

.cta-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 2rem;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

/* Features Grid */
.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

.feature-card {
    background: var(--white);
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    border: 1px solid var(--gray-100);
    transition: all 0.3s;
}

.feature-card:hover {
    border-color: var(--primary);
    transform: translateY(-4px);
}

.feature-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, rgba(74, 52, 42, 0.1) 0%, rgba(74, 52, 42, 0.05) 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.25rem;
}

.feature-icon i {
    font-size: 1.5rem;
    color: var(--primary);
}

.feature-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.75rem;
}

.feature-desc {
    font-size: 0.9375rem;
    color: var(--gray-500);
    line-height: 1.6;
}
</style>
@endpush

@section('content')
{{-- Hero Section --}}
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-badge">
            <i class="fas fa-sparkles"></i>
            Temukan kafe terbaik di sekitarmu
        </div>
        <h1 class="hero-title">Nongkrong Tanpa Ribet, Kopi Tanpa Batas</h1>
        <p class="hero-subtitle">CafeFinder membantu kamu menemukan kafe impian dengan informasi lengkap, review terpercaya, dan rekomendasi personal</p>

        <form action="{{ route('cafes.index') }}" method="GET" class="hero-search">
            <input type="text" name="search" placeholder="Cari nama kafe atau lokasi...">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i>
                Cari
            </button>
        </form>

        <div class="hero-stats">
            @php
                $totalCafes = \App\Models\Cafe::count();
                $totalReviews = \App\Models\Review::count();
                $totalUsers = \App\Models\User::count();
            @endphp
            <div class="hero-stat">
                <div class="hero-stat-value">{{ $totalCafes }}</div>
                <div class="hero-stat-label">Kafe Terdaftar</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">{{ $totalReviews }}</div>
                <div class="hero-stat-label">Review</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">{{ $totalUsers }}</div>
                <div class="hero-stat-label">Pengguna</div>
            </div>
        </div>
    </div>
</section>

{{-- Features Section --}}
<section class="section" style="background: var(--gray-50);">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-star"></i>
                Mengapa Kami
            </div>
            <h2 class="section-title">Fitur Unggulan</h2>
            <p class="section-subtitle">Nikmati pengalaman menemukan kafe terbaik dengan fitur-fitur yang kami sediakan</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="feature-title">Review Terpercaya</h3>
                <p class="feature-desc">Semua review berasal dari pengguna nyata yang telah mengunjungi kafe secara langsung</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3 class="feature-title">Informasi Lengkap</h3>
                <p class="feature-desc">Lokasi, jam buka, fasilitas, dan range harga - semua dalam satu platform</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-magic"></i>
                </div>
                <h3 class="feature-title">Rekomendasi Smart</h3>
                <p class="feature-desc">Algoritma rekomendasi yang mempersonalisasi pilihan berdasarkan preferensimu</p>
            </div>
        </div>
    </div>
</section>

{{-- Featured Cafes --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-fire"></i>
                Populer
            </div>
            <h2 class="section-title">Kafe Trending</h2>
            <p class="section-subtitle">Kafe-kafe dengan rating dan review terbaik yang sedang populer</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
            @php
                $featuredCafes = \App\Models\Cafe::where('status', 'active')
                    ->orderByDesc('average_rating')
                    ->take(3)
                    ->with('facilities')
                    ->get();
            @endphp

            @forelse($featuredCafes as $cafe)
            <a href="{{ route('cafes.show', $cafe) }}" class="cafe-card">
                <div class="cafe-card-image">
                    <img src="{{ $cafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600' }}" alt="{{ $cafe->name }}">
                    <div class="cafe-card-badge">{{ $cafe->price_range }}</div>
                </div>
                <div class="cafe-card-body">
                    <div class="cafe-card-location">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $cafe->city }}
                    </div>
                    <h3 class="cafe-card-title">{{ $cafe->name }}</h3>
                    <div class="cafe-card-footer">
                        <div class="cafe-card-rating">
                            <i class="fas fa-star"></i>
                            <span>{{ number_format($cafe->average_rating, 1) }}</span>
                            <span class="cafe-card-reviews">({{ $cafe->review_count }} review)</span>
                        </div>
                        <div class="cafe-card-facilities">
                            @foreach($cafe->facilities->take(2) as $facility)
                                <span class="cafe-card-facility">{{ $facility->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </a>
            @empty
            <div style="grid-column: span 3; text-align: center; padding: 4rem; color: var(--gray-400);">
                <i class="fas fa-store" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                <p>Belum ada kafe yang tersedia</p>
            </div>
            @endforelse
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="{{ route('cafes.index') }}" class="btn btn-secondary btn-lg">
                Lihat Semua Kafe
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="section" style="background: var(--gray-50);">
    <div class="container">
        <div class="cta-section">
            <h2 class="cta-title">Siap Menemukan Kafe Impian?</h2>
            <p class="cta-subtitle">Bergabung dengan ribuan pengguna CafeFinder dan mulai eksplorasi dunia kafe hari ini</p>
            @guest
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('register') }}" class="btn btn-lg" style="background: var(--white); color: var(--primary);">
                    <i class="fas fa-user-plus"></i>
                    Daftar Gratis
                </a>
                <a href="{{ route('cafes.index') }}" class="btn btn-lg" style="background: transparent; color: var(--white); border: 2px solid rgba(255,255,255,0.3);">
                    Jelajahi Dulu
                </a>
            </div>
            @else
            <a href="{{ route('cafes.index') }}" class="btn btn-lg" style="background: var(--white); color: var(--primary);">
                Jelajahi Kafe
                <i class="fas fa-arrow-right"></i>
            </a>
            @endguest
        </div>
    </div>
</section>
@endsection