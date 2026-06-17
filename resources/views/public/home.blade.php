@extends('layouts.app')

@section('title', 'CafeFinder - Temukan Kafe Impian di Purwokerto & Purbalingga')

@push('styles')
<style>
.hero-section {
    min-height: 85vh;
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
        radial-gradient(circle at 20% 80%, rgba(74, 52, 42, 0.45) 0%, transparent 55%),
        radial-gradient(circle at 80% 20%, rgba(107, 78, 61, 0.35) 0%, transparent 55%),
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
    max-width: 850px;
    margin: 0 auto;
    padding: 3rem 1.5rem;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1.25rem;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 2rem;
}

.hero-title {
    font-size: clamp(2.25rem, 5.5vw, 4rem);
    font-weight: 700;
    line-height: 1.15;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, var(--white) 0%, var(--gray-200) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.18rem;
    color: var(--gray-300);
    margin-bottom: 3rem;
    line-height: 1.75;
}

.hero-search-container {
    background: var(--white);
    padding: 0.625rem;
    border-radius: 24px;
    box-shadow: 0 24px 64px rgba(0, 0, 0, 0.35);
    max-width: 650px;
    margin: 0 auto;
}

.hero-search {
    display: flex;
    gap: 0.75rem;
    align-items: center;
}

.hero-search input {
    flex: 1;
    border: none;
    padding: 0.875rem 1.5rem;
    font-size: 1rem;
    background: transparent;
    border-radius: 16px;
    font-family: inherit;
}

.hero-search input:focus {
    outline: none;
}

.hero-search button {
    padding: 0.875rem 1.75rem;
    border-radius: 16px;
}

.wizard-trigger-btn {
    margin-top: 1.5rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--secondary);
    font-size: 0.9375rem;
    font-weight: 600;
    cursor: pointer;
    background: rgba(255,255,255,0.08);
    padding: 0.625rem 1.25rem;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.15);
    transition: all 0.2s;
}

.wizard-trigger-btn:hover {
    background: rgba(255,255,255,0.15);
    transform: translateY(-1px);
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 3.5rem;
    margin-top: 4.5rem;
    flex-wrap: wrap;
}

.hero-stat {
    text-align: center;
}

.hero-stat-value {
    font-size: 2.75rem;
    font-weight: 700;
    color: var(--white);
    line-height: 1;
    margin-bottom: 0.25rem;
}

.hero-stat-label {
    font-size: 0.875rem;
    color: var(--gray-400);
}

/* Featured Section */
.section-header {
    text-align: center;
    margin-bottom: 3.5rem;
}

.section-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1.25rem;
    background: rgba(74, 52, 42, 0.08);
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--primary);
    margin-bottom: 1.25rem;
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
.cafe-card-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

@media (max-width: 992px) {
    .cafe-card-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 640px) {
    .cafe-card-grid {
        grid-template-columns: 1fr;
    }
    .hero-stats {
        gap: 1.5rem 2.5rem;
    }
}

.cafe-card {
    background: var(--white);
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--gray-100);
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.cafe-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 24px 48px rgba(0, 0, 0, 0.08);
    border-color: var(--gray-200);
}

.cafe-card-image {
    position: relative;
    height: 220px;
    overflow: hidden;
    background-color: var(--gray-100);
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
    padding: 0.4rem 0.875rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.8125rem;
    color: var(--gray-800);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    z-index: 10;
}

.cafe-card-fav-btn {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    width: 40px;
    height: 40px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    transition: all 0.3s;
    z-index: 10;
}

.cafe-card-fav-btn:hover {
    transform: scale(1.1);
}

.cafe-card-fav-btn i {
    font-size: 1.1rem;
    color: var(--gray-400);
    transition: color 0.2s;
}

.cafe-card-fav-btn.active i {
    color: var(--danger) !important;
}

.cafe-card-body {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.cafe-card-location {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.8125rem;
    color: var(--gray-500);
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.cafe-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.75rem;
    line-height: 1.3;
}

.cafe-card-title a:hover {
    color: var(--primary);
}

.cafe-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--gray-100);
    margin-top: auto;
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
    font-size: 0.875rem;
}

.cafe-card-reviews {
    font-size: 0.8125rem;
    color: var(--gray-400);
}

.cafe-card-facilities {
    display: flex;
    gap: 0.375rem;
}

.cafe-card-facility {
    padding: 0.375rem 0.625rem;
    background: var(--gray-50);
    border-radius: 8px;
    font-size: 0.715rem;
    color: var(--gray-600);
    font-weight: 500;
    border: 1px solid var(--gray-100);
}

/* Features Grid */
.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}
@media (max-width: 768px) {
    .features-grid {
        grid-template-columns: 1fr;
    }
}

.feature-card {
    background: var(--white);
    border-radius: 24px;
    padding: 2.5rem 2rem;
    text-align: center;
    border: 1px solid var(--gray-100);
    transition: all 0.3s;
}

.feature-card:hover {
    border-color: var(--primary);
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(74, 52, 42, 0.05);
}

.feature-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, rgba(74, 52, 42, 0.1) 0%, rgba(74, 52, 42, 0.05) 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.feature-icon i {
    font-size: 1.5rem;
    color: var(--primary);
}

.feature-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.875rem;
}

.feature-desc {
    font-size: 0.9375rem;
    color: var(--gray-500);
    line-height: 1.6;
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 36px;
    padding: 5rem 3rem;
    text-align: center;
    color: var(--white);
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 48px rgba(74, 52, 42, 0.25);
}

.cta-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
    border-radius: 50%;
}

.cta-title {
    font-size: 2.25rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 1.25rem;
}

.cta-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 2.5rem;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}

/* Modal Wizard styling */
.recommend-modal {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 1.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.recommend-modal.show {
    display: flex;
    opacity: 1;
}

.modal-content {
    background: var(--white);
    border-radius: 32px;
    width: 100%;
    max-width: 580px;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0, 0, 0, 0.35);
    position: relative;
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.recommend-modal.show .modal-content {
    transform: translateY(0);
}

.modal-header {
    padding: 1.75rem 2rem 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--gray-100);
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-title i {
    color: var(--primary);
}

.modal-close {
    background: var(--gray-100);
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: var(--gray-500);
    transition: all 0.2s;
}

.modal-close:hover {
    background: var(--gray-200);
    color: var(--gray-800);
}

.modal-body {
    padding: 2.25rem 2.25rem;
}

.wizard-step {
    display: none;
}

.wizard-step.active {
    display: block;
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(10px); }
    to { opacity: 1; transform: translateX(0); }
}

.step-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 1.5rem;
}

.options-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.option-btn {
    background: var(--white);
    border: 2px solid var(--gray-200);
    border-radius: 16px;
    padding: 1.25rem;
    font-family: inherit;
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--gray-700);
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.option-btn:hover {
    border-color: var(--primary);
    background: var(--gray-50);
}

.option-btn.selected {
    border-color: var(--primary);
    background: rgba(74, 52, 42, 0.05);
    color: var(--primary);
}

.option-btn i {
    font-size: 1.25rem;
    color: var(--gray-400);
}

.option-btn.selected i {
    color: var(--primary);
}

.wizard-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1.5rem;
    border-top: 1px solid var(--gray-100);
    padding-top: 1.5rem;
}

.progress-dots {
    display: flex;
    gap: 0.5rem;
}

.progress-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--gray-200);
}

.progress-dot.active {
    background: var(--primary);
    width: 20px;
    border-radius: 4px;
}

/* Spinner Loader */
.wizard-loader {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 0;
    text-align: center;
}

.spinner {
    border: 4px solid rgba(74, 52, 42, 0.1);
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border-left-color: var(--primary);
    animation: spin 1s linear infinite;
    margin-bottom: 1.5rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Result Card */
.result-container {
    background: var(--gray-50);
    border-radius: 24px;
    border: 1px solid var(--gray-200);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.result-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.match-score-badge {
    background: #D1FAE5;
    color: #065F46;
    font-weight: 700;
    padding: 0.375rem 0.875rem;
    border-radius: 50px;
    font-size: 0.8125rem;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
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
            Asisten Kopi Pintar Anda
        </div>
        <h1 class="hero-title">Temukan Kafe Terbaik di Purwokerto & Purbalingga</h1>
        <p class="hero-subtitle">Mulai dari sudut tenang untuk nugas, kafe aesthetic untuk konten, hingga tempat asyik untuk kumpul keluarga. Dapatkan rekomendasi personal dalam 10 detik.</p>

        <div class="hero-search-container">
            <form action="{{ route('cafes.index') }}" method="GET" class="hero-search">
                <input type="text" name="search" placeholder="Cari nama kafe, jalan, atau vibes...">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Cari
                </button>
            </form>
        </div>

        <div class="wizard-trigger-btn" onclick="openWizard()">
            <i class="fas fa-magic"></i>
            Cari Rekomendasi Otomatis (Asisten Pintar)
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-value">{{ $totalCafes ?? 0 }}</div>
                <div class="hero-stat-label">Kafe Terdaftar</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">{{ $totalReviews ?? 0 }}</div>
                <div class="hero-stat-label">Ulasan Pengguna</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value">{{ $totalUsers ?? 0 }}</div>
                <div class="hero-stat-label">Anggota Aktif</div>
            </div>
        </div>
    </div>
</section>

{{-- Features Section --}}
<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-heart"></i>
                Layanan Kami
            </div>
            <h2 class="section-title">Nikmati Fitur Unggulan</h2>
            <p class="section-subtitle">Kami mempermudah Anda menemukan kafe dengan suasana ideal, fasilitas lengkap, dan penilaian tepercaya.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-magic"></i>
                </div>
                <h3 class="feature-title">Rekomendasi Otomatis</h3>
                <p class="feature-desc">Menganalisis kecocokan secara otomatis berdasarkan preferensi budget, suasana, dan fasilitas yang Anda inginkan.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="feature-title">Filter Pencarian Detail</h3>
                <p class="feature-desc">Saring kafe dengan detail: colokan listrik, wifi cepat, smoking area, parkir luas, hingga vibe minimalis/aesthetic.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bookmark"></i>
                </div>
                <h3 class="feature-title">Bookmark & Favorit</h3>
                <p class="feature-desc">Simpan kafe impian ke dalam daftar favorit Anda dalam sekali klik (AJAX) dan kases kapan saja di halaman favorit.</p>
            </div>
        </div>
    </div>
</section>

{{-- Trending Cafes Section --}}
<section class="section" style="background: var(--gray-50);">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-fire"></i>
                Populer
            </div>
            <h2 class="section-title">Kafe Paling Banyak Dikunjungi</h2>
            <p class="section-subtitle">Jelajahi deretan kafe dengan rating dan ulasan terbaik di Purwokerto & Purbalingga.</p>
        </div>

        <div class="cafe-card-grid">
            @forelse($featuredCafes ?? [] as $cafe)
            <div class="cafe-card">
                <div class="cafe-card-image">
                    <a href="{{ route('cafes.show', $cafe) }}">
                        <img src="{{ $cafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600' }}" alt="{{ $cafe->name }}">
                    </a>
                    <div class="cafe-card-badge">{{ $cafe->formatted_price_range }}</div>
                    
                    @auth
                    <button class="cafe-card-fav-btn {{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'active' : '' }}" onclick="toggleFavorite(this, {{ $cafe->id }})">
                        <i class="{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'fas' : 'far' }} fa-heart"></i>
                    </button>
                    @else
                    <button class="cafe-card-fav-btn" onclick="promptLogin()">
                        <i class="far fa-heart"></i>
                    </button>
                    @endauth
                </div>
                <div class="cafe-card-body">
                    <div class="cafe-card-location">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $cafe->city }}
                    </div>
                    <h3 class="cafe-card-title">
                        <a href="{{ route('cafes.show', $cafe) }}">{{ $cafe->name }}</a>
                    </h3>
                    
                    <p style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 1rem; line-height: 1.5;">
                        {{ Str::limit($cafe->description, 100) }}
                    </p>

                    <div style="display: flex; gap: 0.35rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
                        @foreach($cafe->vibe_array as $vibe)
                            <span style="font-size: 0.7rem; font-weight:600; padding: 0.25rem 0.5rem; background: rgba(74, 52, 42, 0.05); color: var(--primary); border-radius: 4px;">{{ $vibe }}</span>
                        @endforeach
                    </div>

                    <div class="cafe-card-footer">
                        <div class="cafe-card-rating">
                            <i class="fas fa-star"></i>
                            <span>{{ number_format($cafe->average_rating, 1) }}</span>
                            <span class="cafe-card-reviews">({{ $cafe->review_count }})</span>
                        </div>
                        <div class="cafe-card-facilities">
                            @foreach($cafe->facilities->take(2) as $facility)
                                <span class="cafe-card-facility" title="{{ $facility->name }}">{{ $facility->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column: span 3; text-align: center; padding: 4rem; color: var(--gray-400);">
                <i class="fas fa-store" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                <p>Belum ada kafe yang tersedia</p>
            </div>
            @endforelse
        </div>

        <div style="text-align: center; margin-top: 4.5rem;">
            <a href="{{ route('cafes.index') }}" class="btn btn-secondary btn-lg">
                Lihat Semua Kafe
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="cta-section">
            <h2 class="cta-title">Siap Menemukan Tempat Nongkrong Baru?</h2>
            <p class="cta-subtitle">Daftarkan akun gratis untuk membookmark kafe favorit Anda dan menulis review.</p>
            @guest
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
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
                Jelajahi Kafe Sekarang
                <i class="fas fa-arrow-right"></i>
            </a>
            @endguest
        </div>
    </div>
</section>

{{-- Recommendation Wizard Modal --}}
<div class="recommend-modal" id="recommendWizard">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-magic"></i>
                Rekomendasi Kafe Otomatis
            </h3>
            <button class="modal-close" onclick="closeWizard()">&times;</button>
        </div>
        <div class="modal-body">
            <!-- STEP 1: City Selection -->
            <div class="wizard-step active" id="step-1">
                <h4 class="step-title">1. Pilih Lokasi Kafe yang Diinginkan</h4>
                <div class="options-list">
                    <button class="option-btn" onclick="selectWizardValue('city', 'Purwokerto', 1)">
                        <i class="fas fa-map-marker-alt"></i>
                        Purwokerto
                    </button>
                    <button class="option-btn" onclick="selectWizardValue('city', 'Purbalingga', 1)">
                        <i class="fas fa-map-marker-alt"></i>
                        Purbalingga
                    </button>
                </div>
            </div>

            <!-- STEP 2: Budget Selection -->
            <div class="wizard-step" id="step-2">
                <h4 class="step-title">2. Pilih Estimasi Anggaran (Price Range)</h4>
                <div class="options-list">
                    <button class="option-btn" onclick="selectWizardValue('budget', '$', 2)">
                        <i class="fas fa-wallet"></i>
                        &lt; Rp 25rb
                    </button>
                    <button class="option-btn" onclick="selectWizardValue('budget', '$$', 2)">
                        <i class="fas fa-wallet"></i>
                        Rp 25rb - 50rb
                    </button>
                    <button class="option-btn" onclick="selectWizardValue('budget', '$$$', 2)">
                        <i class="fas fa-wallet"></i>
                        Rp 50rb - 100rb
                    </button>
                    <button class="option-btn" onclick="selectWizardValue('budget', '$$$$', 2)">
                        <i class="fas fa-wallet"></i>
                        &gt; Rp 100rb
                    </button>
                </div>
            </div>

            <!-- STEP 3: Vibe Selection -->
            <div class="wizard-step" id="step-3">
                <h4 class="step-title">3. Vibes / Suasana Kafe yang Dicari</h4>
                <div class="options-list">
                    <button class="option-btn" onclick="selectWizardValue('suasana', 'Work-friendly', 3)">
                        <i class="fas fa-laptop-code"></i>
                        Work-friendly (Nugas)
                    </button>
                    <button class="option-btn" onclick="selectWizardValue('suasana', 'Aesthetic', 3)">
                        <i class="fas fa-camera"></i>
                        Aesthetic (Foto-foto)
                    </button>
                    <button class="option-btn" onclick="selectWizardValue('suasana', 'Cozy', 3)">
                        <i class="fas fa-couch"></i>
                        Cozy (Santai)
                    </button>
                    <button class="option-btn" onclick="selectWizardValue('suasana', 'Minimalist', 3)">
                        <i class="fas fa-border-none"></i>
                        Minimalist (Tenang)
                    </button>
                </div>
            </div>

            <!-- STEP 4: Facilities Selection (Multi-select) -->
            <div class="wizard-step" id="step-4">
                <h4 class="step-title">4. Fasilitas Wajib (Pilih beberapa jika perlu)</h4>
                <div class="options-list" style="margin-bottom: 1rem;">
                    <button class="option-btn fac-option" data-id="WiFi Cepat" onclick="toggleWizardFacility('WiFi Cepat')">
                        <i class="fas fa-wifi"></i>
                        WiFi Cepat
                    </button>
                    <button class="option-btn fac-option" data-id="Power Outlet" onclick="toggleWizardFacility('Power Outlet')">
                        <i class="fas fa-plug"></i>
                        Colokan Listrik
                    </button>
                    <button class="option-btn fac-option" data-id="Outdoor Seating" onclick="toggleWizardFacility('Outdoor Seating')">
                        <i class="fas fa-sun"></i>
                        Area Outdoor
                    </button>
                    <button class="option-btn fac-option" data-id="Smoking Area" onclick="toggleWizardFacility('Smoking Area')">
                        <i class="fas fa-smoking"></i>
                        Area Merokok
                    </button>
                </div>
                
                <div style="text-align: right; margin-top: 1.5rem;">
                    <button class="btn btn-primary" onclick="submitWizard()">
                        Cari Rekomendasi
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 5: Loading State -->
            <div class="wizard-step" id="step-loading">
                <div class="wizard-loader">
                    <div class="spinner"></div>
                    <h4 style="font-size: 1.125rem; font-weight: 600;" id="loading-text">Mencocokkan preferensi Anda...</h4>
                    <p class="text-muted" style="font-size: 0.875rem; margin-top: 0.5rem;">Membandingkan dengan data kafe terdaftar</p>
                </div>
            </div>

            <!-- STEP 6: Results State -->
            <div class="wizard-step" id="step-results">
                <h4 class="step-title" style="margin-bottom: 1rem;">Rekomendasi Kafe Terbaik Untukmu:</h4>
                
                <div class="result-container" id="wizard-result-card">
                    <!-- Dynamic Result Content will be injected here -->
                </div>

                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button class="btn btn-secondary" onclick="restartWizard()">Cari Lagi</button>
                    <a href="#" class="btn btn-primary" id="wizard-result-link">Buka Detail Kafe</a>
                </div>
            </div>

            <div class="wizard-footer" id="wizardFooter">
                <div class="progress-dots" id="progressDots">
                    <div class="progress-dot active" id="dot-1"></div>
                    <div class="progress-dot" id="dot-2"></div>
                    <div class="progress-dot" id="dot-3"></div>
                    <div class="progress-dot" id="dot-4"></div>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button class="btn btn-ghost btn-sm" id="prevBtn" onclick="prevStep()" style="display: none;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX Bookmark Favorites
    function toggleFavorite(button, cafeId) {
        button.disabled = true;
        fetch(`/cafes/${cafeId}/favorite`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = "{{ route('login') }}";
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data) {
                const icon = button.querySelector('i');
                if (data.active) {
                    button.classList.add('active');
                    icon.className = 'fas fa-heart text-red-500';
                } else {
                    button.classList.remove('active');
                    icon.className = 'far fa-heart';
                }
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            button.disabled = false;
        });
    }

    function promptLogin() {
        if (confirm('Anda perlu masuk (login) terlebih dahulu untuk membookmark kafe favorit. Ingin login sekarang?')) {
            window.location.href = "{{ route('login') }}";
        }
    }

    // Recommendation Wizard Logic
    let wizardData = {
        city: '',
        budget: '',
        suasana: '',
        facilities: []
    };
    let currentWizardStep = 1;

    function openWizard() {
        document.getElementById('recommendWizard').classList.add('show');
        restartWizard();
    }

    function closeWizard() {
        document.getElementById('recommendWizard').classList.remove('show');
    }

    function selectWizardValue(field, value, step) {
        wizardData[field] = value;
        
        // Highlight selection
        const stepDiv = document.getElementById(`step-${step}`);
        const buttons = stepDiv.querySelectorAll('.option-btn');
        buttons.forEach(btn => {
            if (btn.innerText.includes(value) || btn.innerHTML.includes(value)) {
                btn.classList.add('selected');
            } else {
                btn.classList.remove('selected');
            }
        });

        // Automatically go to next step
        setTimeout(() => {
            goToStep(step + 1);
        }, 300);
    }

    function toggleWizardFacility(facName) {
        const index = wizardData.facilities.indexOf(facName);
        const optionBtn = document.querySelector(`.fac-option[data-id="${facName}"]`);
        
        if (index > -1) {
            wizardData.facilities.splice(index, 1);
            optionBtn.classList.remove('selected');
        } else {
            wizardData.facilities.push(facName);
            optionBtn.classList.add('selected');
        }
    }

    function goToStep(step) {
        // Hide all steps
        document.querySelectorAll('.wizard-step').forEach(s => s.classList.remove('active'));
        
        currentWizardStep = step;
        
        if (step <= 4) {
            document.getElementById(`step-${step}`).classList.add('active');
            // Update progress dots
            document.querySelectorAll('.progress-dot').forEach((dot, idx) => {
                if (idx + 1 === step) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
            document.getElementById('wizardFooter').style.display = 'flex';
            document.getElementById('prevBtn').style.display = step > 1 ? 'block' : 'none';
        } else if (step === 'loading') {
            document.getElementById('step-loading').classList.add('active');
            document.getElementById('wizardFooter').style.display = 'none';
        } else if (step === 'results') {
            document.getElementById('step-results').classList.add('active');
            document.getElementById('wizardFooter').style.display = 'none';
        }
    }

    function prevStep() {
        if (currentWizardStep > 1) {
            goToStep(currentWizardStep - 1);
        }
    }

    function restartWizard() {
        wizardData = {
            city: '',
            budget: '',
            suasana: '',
            facilities: []
        };
        // Reset selections classes
        document.querySelectorAll('.option-btn').forEach(btn => btn.classList.remove('selected'));
        goToStep(1);
    }

    function submitWizard() {
        goToStep('loading');
        
        const loadingTexts = [
            "Menganalisis budget dan lokasi...",
            "Mengevaluasi fasilitas colokan & wifi...",
            "Menghitung skor kecocokan kafe..."
        ];
        let textIdx = 0;
        const interval = setInterval(() => {
            if (textIdx < loadingTexts.length) {
                document.getElementById('loading-text').innerText = loadingTexts[textIdx];
                textIdx++;
            }
        }, 600);

        // Call our FR-003 endpoint!
        const queryParams = new URLSearchParams({
            limit: 5,
            city: wizardData.city,
            budget: wizardData.budget,
            suasana: wizardData.suasana,
            fasilitas: wizardData.facilities.join(',')
        });

        fetch(`/api/cafes/recommendations?${queryParams.toString()}`)
        .then(res => res.json())
        .then(res => {
            clearInterval(interval);
            if (res.data && res.data.length > 0) {
                const bestCafe = res.data[0]; // The top match is the first item
                showWizardResult(bestCafe);
            } else {
                document.getElementById('wizard-result-card').innerHTML = `
                    <div style="text-align: center; padding: 2rem; color: var(--gray-500);">
                        <i class="fas fa-frown" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <p>Maaf, tidak ada kafe yang mendekati kriteria Anda.</p>
                    </div>
                `;
                document.getElementById('wizard-result-link').style.display = 'none';
                goToStep('results');
            }
        })
        .catch(err => {
            clearInterval(interval);
            console.error(err);
            goToStep(4);
        });
    }

    function showWizardResult(cafe) {
        const resultCard = document.getElementById('wizard-result-card');
        const relevance = cafe.score_relevance || 100;
        
        let stars = '';
        const ratingNum = parseFloat(cafe.rating);
        for(let i=1; i<=5; i++) {
            if (i <= Math.round(ratingNum)) {
                stars += '<i class="fas fa-star" style="color: #F59E0B; margin-right: 0.15rem;"></i>';
            } else {
                stars += '<i class="far fa-star" style="color: var(--gray-300); margin-right: 0.15rem;"></i>';
            }
        }

        resultCard.innerHTML = `
            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
                <div style="width: 150px; height: 110px; border-radius: 16px; overflow: hidden; background: var(--gray-200); flex-shrink: 0;">
                    <img src="${cafe.image || 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=400'}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <div class="result-header">
                        <div>
                            <span style="font-size: 0.8125rem; font-weight: 600; color: var(--primary); text-transform: uppercase;">${cafe.vibe}</span>
                            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--gray-800); margin-top: 0.15rem;">${cafe.name}</h3>
                        </div>
                        <span class="match-score-badge">
                            <i class="fas fa-check-circle"></i>
                            ${relevance}% Cocok
                        </span>
                    </div>
                    
                    <p style="font-size: 0.8125rem; color: var(--gray-500); display: flex; align-items: center; gap: 0.35rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-map-marker-alt"></i> ${cafe.address}, ${cafe.city}
                    </p>

                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span style="display: flex;">${stars}</span>
                        <strong style="font-size: 0.875rem; color: var(--gray-800);">${cafe.rating}</strong>
                        <span style="font-size: 0.8125rem; color: var(--gray-400);">(${cafe.review_count} ulasan)</span>
                    </div>
                </div>
            </div>
        `;

        // Set details link
        const detailLink = document.getElementById('wizard-result-link');
        detailLink.href = `/cafes/${cafe.id}`;
        detailLink.style.display = 'inline-flex';
        
        goToStep('results');
    }
</script>
@endpush
