@extends('layouts.app')

@section('title', $cafe->name . ' - CafeFinder')

@push('styles')
<style>
/* Detail Page base overrides */
body {
    background-color: var(--bg-cream);
}

.detail-container {
    padding: 3rem 0;
}

/* Breadcrumbs & Header Actions */
.detail-header-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.breadcrumbs-nav {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    font-weight: 700;
}

.breadcrumbs-nav a {
    color: var(--gray-500);
    transition: color 0.2s;
}

.breadcrumbs-nav a:hover {
    color: var(--primary);
}

.breadcrumbs-nav i {
    font-size: 0.65rem;
    color: var(--gray-400);
}

.header-title-section {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1.5rem;
}

.detail-title-block h1 {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--coffee-dark);
    margin-bottom: 0.5rem;
    letter-spacing: -0.02em;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.verified-badge {
    background: rgba(74, 52, 42, 0.05);
    border: 1px solid rgba(74, 52, 42, 0.1);
    color: var(--primary);
    font-size: 0.725rem;
    font-weight: 800;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.detail-meta-line {
    display: flex;
    align-items: center;
    gap: 1.15rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--gray-500);
    flex-wrap: wrap;
}

.detail-meta-line i {
    color: var(--warning);
}

.action-buttons {
    display: flex;
    gap: 0.75rem;
}

.action-btn {
    background: var(--white);
    border: 1.5px solid rgba(74, 52, 42, 0.1);
    border-radius: 50px;
    padding: 0.65rem 1.35rem;
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--coffee-dark);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 2px 4px rgba(74, 52, 42, 0.01);
}

.action-btn:hover {
    border-color: var(--primary);
    background: rgba(74, 52, 42, 0.02);
    transform: translateY(-1px);
}

.action-btn.active {
    background: var(--coffee-dark);
    border-color: var(--coffee-dark);
    color: var(--white);
    box-shadow: 0 4px 10px rgba(37, 23, 16, 0.15);
}

/* Modern Photo Grid Gallery */
.gallery-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    grid-template-rows: 1fr 1fr;
    gap: 1rem;
    height: 420px;
    margin-bottom: 3.5rem;
}

@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: 1fr;
        grid-template-rows: 250px 150px;
        height: auto;
    }
    .gallery-item.laptop-photo,
    .gallery-item.machine-photo {
        display: none;
    }
    .gallery-item.sofa-photo {
        grid-column: 1 / -1 !important;
        grid-row: 2 / 3 !important;
    }
}

.gallery-item {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(74, 52, 42, 0.04);
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.gallery-item:hover img {
    transform: scale(1.04);
}

.gallery-main {
    grid-column: 1 / 2;
    grid-row: 1 / 3;
}

.gallery-secondary-1 {
    grid-column: 2 / 3;
    grid-row: 1 / 2;
}

.gallery-secondary-2 {
    grid-column: 3 / 4;
    grid-row: 1 / 2;
}

.gallery-tertiary {
    grid-column: 2 / 4;
    grid-row: 2 / 3;
}

.gallery-btn-overlay {
    position: absolute;
    bottom: 1.15rem;
    right: 1.15rem;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(8px);
    border: none;
    border-radius: 50px;
    padding: 0.65rem 1.15rem;
    font-size: 0.8125rem;
    font-weight: 800;
    color: var(--coffee-dark);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: all 0.2s;
}

.gallery-btn-overlay:hover {
    background: var(--white);
    transform: scale(1.03);
}

/* Two Column Layout */
.detail-layout {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 3rem;
}

@media (max-width: 992px) {
    .detail-layout {
        grid-template-columns: 1fr;
        gap: 3rem;
    }
}

.detail-section {
    margin-bottom: 3.5rem;
}

.detail-section-title {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--coffee-dark);
    margin-bottom: 1.5rem;
    letter-spacing: -0.01em;
}

/* Stats Cards */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-bottom: 3.5rem;
}

@media (max-width: 480px) {
    .stats-row {
        grid-template-columns: 1fr;
    }
}

.stat-card {
    background: var(--white);
    border-radius: 20px;
    border: 1px solid rgba(74, 52, 42, 0.06);
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 8px 24px rgba(74, 52, 42, 0.02);
}

.stat-card-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--coffee-dark);
    margin-bottom: 0.25rem;
}

.stat-card-label {
    font-size: 0.875rem;
    color: var(--gray-400);
    font-weight: 700;
}

/* Facilities Cards */
.facilities-flex {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 1rem;
}

.facility-card {
    background: var(--white);
    border: 1px solid rgba(74, 52, 42, 0.06);
    border-radius: 20px;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.85rem;
    box-shadow: 0 4px 15px rgba(74, 52, 42, 0.01);
}

.facility-card i {
    width: 38px;
    height: 38px;
    background: rgba(74, 52, 42, 0.05);
    color: var(--primary);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
}

.facility-card-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--coffee-dark);
}

/* Review layout list */
.review-header-block {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.75rem;
}

.write-review-link {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--primary);
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    transition: opacity 0.2s;
    text-decoration: underline;
}

.write-review-link:hover {
    opacity: 0.8;
}

.review-card {
    background: var(--white);
    border-radius: 24px;
    border: 1px solid rgba(74, 52, 42, 0.06);
    padding: 1.75rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 8px 24px rgba(74, 52, 42, 0.01);
}

.review-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.25rem;
}

.review-card-user {
    display: flex;
    align-items: center;
    gap: 0.85rem;
}

.review-card-avatar {
    width: 46px;
    height: 46px;
    background: var(--primary);
    color: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1rem;
    box-shadow: 0 4px 10px rgba(74, 52, 42, 0.15);
}

.review-card-name {
    font-weight: 800;
    color: var(--coffee-dark);
    font-size: 0.95rem;
}

.review-card-date {
    font-size: 0.78rem;
    color: var(--gray-400);
    margin-top: 0.15rem;
    font-weight: 500;
}

.review-card-stars {
    display: flex;
    gap: 0.2rem;
    color: var(--warning);
}

.review-card-comment {
    font-size: 0.9375rem;
    color: var(--gray-600);
    line-height: 1.65;
    margin-bottom: 1.25rem;
}

.review-attachments {
    display: flex;
    gap: 0.75rem;
}

.review-attachment-img {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    overflow: hidden;
    background: var(--gray-100);
    cursor: pointer;
}

.review-attachment-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Sidebar Styles */
.sidebar-wrapper {
    display: flex;
    flex-direction: column;
    gap: 2.5rem;
}

/* Recommendation Menu Card */
.recommend-card {
    background: var(--coffee-dark);
    color: var(--white);
    border-radius: 32px;
    padding: 2.25rem;
    box-shadow: 0 20px 48px rgba(37, 23, 16, 0.18);
    position: relative;
    overflow: hidden;
}

.recommend-card::before {
    content: '';
    position: absolute;
    top: -20%;
    right: -20%;
    width: 150px;
    height: 150px;
    background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
    border-radius: 50%;
}

.rec-title-card {
    font-size: 0.75rem;
    font-weight: 800;
    color: var(--secondary);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 0.5rem;
}

.rec-drink-name {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 0.75rem;
    letter-spacing: -0.02em;
}

.rec-drink-desc {
    font-size: 0.875rem;
    opacity: 0.85;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.rec-price-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 1.5rem;
    margin-bottom: 1.75rem;
}

.rec-price-label {
    font-size: 0.8rem;
    opacity: 0.7;
}

.rec-price-value {
    font-size: 1.25rem;
    font-weight: 800;
}

.rec-menu-btn {
    background: var(--white);
    color: var(--coffee-dark);
    border-radius: 50px;
    padding: 0.75rem 1.5rem;
    font-weight: 800;
    font-size: 0.9rem;
    border: none;
    cursor: pointer;
    width: 100%;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 1.75rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.rec-menu-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.rec-info-item {
    display: flex;
    gap: 0.85rem;
    margin-bottom: 1.15rem;
    align-items: flex-start;
}

.rec-info-item:last-child {
    margin-bottom: 0;
}

.rec-info-item i {
    color: var(--secondary);
    font-size: 1.05rem;
    margin-top: 0.15rem;
}

.rec-info-item div {
    font-size: 0.875rem;
    line-height: 1.5;
}

/* Map Card */
.map-card {
    background: var(--white);
    border-radius: 32px;
    border: 1px solid rgba(74, 52, 42, 0.06);
    padding: 1.75rem;
    box-shadow: 0 10px 30px rgba(74, 52, 42, 0.03);
}

.map-title {
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--coffee-dark);
    margin-bottom: 1.25rem;
}

#map {
    height: 220px;
    border-radius: 20px;
    margin-bottom: 1.25rem;
    z-index: 0;
    border: 1px solid rgba(74, 52, 42, 0.06);
}

.map-address {
    font-size: 0.875rem;
    color: var(--gray-600);
    line-height: 1.5;
    margin-bottom: 1.25rem;
}

.directions-link {
    font-weight: 800;
    color: var(--primary);
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    transition: opacity 0.2s;
}

.directions-link:hover {
    opacity: 0.8;
}

/* Star Rating Input */
.star-rating i {
    cursor: pointer;
    font-size: 1.75rem;
    color: var(--gray-300);
    transition: all 0.2s;
}

.star-rating i.active,
.star-rating i:hover {
    color: var(--warning);
    transform: scale(1.1);
}
</style>
{{-- Leaflet JS CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@section('content')
<div class="container detail-container">
    {{-- Breadcrumbs Navigation & Header Actions --}}
    <div class="detail-header-nav">
        <div class="breadcrumbs-nav">
            <a href="{{ route('cafes.index') }}">Jelajahi</a>
            <i class="fas fa-chevron-right"></i>
            <span style="color: var(--coffee-dark);">{{ $cafe->name }}</span>
        </div>
        <div class="action-buttons">
            <button class="action-btn" onclick="shareCafe()" title="Bagikan">
                <i class="fas fa-share-alt"></i> Bagikan
            </button>
            @auth
            <button class="action-btn {{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'active' : '' }}" id="detailFavBtn" onclick="toggleDetailFavorite({{ $cafe->id }})">
                <i class="{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'fas' : 'far' }} fa-bookmark" id="detailFavIcon"></i> 
                <span id="detailFavText">{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'Tersimpan' : 'Simpan' }}</span>
            </button>
            @else
            <button class="action-btn" onclick="promptLogin()">
                <i class="far fa-bookmark"></i> Simpan
            </button>
            @endauth
        </div>
    </div>

    {{-- Title block --}}
    <div class="header-title-section">
        <div class="detail-title-block">
            <h1>
                {{ $cafe->name }}
                <span class="verified-badge">Terverifikasi</span>
            </h1>
            <div class="detail-meta-line">
                <div>
                    <i class="fas fa-star"></i>
                    <strong>{{ number_format($cafe->average_rating, 1) }}</strong>
                    <span>({{ $cafe->reviews->where('status', 'approved')->count() }} ulasan)</span>
                </div>
                <span>•</span>
                <span>{{ $cafe->address }}, {{ $cafe->city }}</span>
                <span>•</span>
                <span style="color: var(--primary); font-weight:700;">{{ $cafe->formatted_price_range }}</span>
            </div>
        </div>
    </div>

    {{-- Modern Photo Grid Gallery --}}
    <div class="gallery-grid">
        <!-- Main Large Photo (Left) -->
        <div class="gallery-item gallery-main">
            <img src="{{ $cafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800' }}" alt="{{ $cafe->name }}">
        </div>
        <!-- Secondary Photo 1 (Top Middle) -->
        <div class="gallery-item gallery-secondary-1 laptop-photo">
            <img src="https://images.unsplash.com/photo-1507133750040-4a8f57021571?w=500" alt="Laptop and Cup">
        </div>
        <!-- Secondary Photo 2 (Top Right) -->
        <div class="gallery-item gallery-secondary-2 machine-photo">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=500" alt="Espresso Machine">
        </div>
        <!-- Tertiary Photo (Bottom Wide) -->
        <div class="gallery-item gallery-tertiary sofa-photo">
            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800" alt="Comfortable seating">
            <button class="gallery-btn-overlay">
                <i class="fas fa-images"></i> Lihat 15 Foto
            </button>
        </div>
    </div>

    {{-- Main layout section --}}
    <div class="detail-layout">
        <!-- Left: Main description & reviews -->
        <div>
            {{-- Stats Row --}}
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-card-value">{{ $cafe->reviews->where('status', 'approved')->count() }}</div>
                    <div class="stat-card-label">Review</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-value">{{ round(4.2 + (sin($cafe->id) + 1.0) * 0.35, 1) }}/5</div>
                    <div class="stat-card-label">Wifi Speed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-value">{{ 10 + ($cafe->id % 15) }}+</div>
                    <div class="stat-card-label">Stopkontak</div>
                </div>
            </div>

            {{-- Tentang Kafe --}}
            @if($cafe->description)
            <div class="detail-section">
                <h3 class="detail-section-title">Tentang Kafe Ini</h3>
                <p style="color: var(--gray-600); line-height: 1.8; font-size: 1.05rem; font-weight: 500;">
                    {{ $cafe->description }}
                </p>
            </div>
            @endif

            {{-- Fasilitas Unggulan --}}
            <div class="detail-section">
                <h3 class="detail-section-title">Fasilitas Unggulan</h3>
                <div class="facilities-flex">
                    @forelse($cafe->facilities as $fac)
                    <div class="facility-card">
                        <i class="fas fa-{{ $fac->icon }}"></i>
                        <span class="facility-card-name">{{ $fac->name }}</span>
                    </div>
                    @empty
                    <p style="color: var(--gray-400);">Informasi fasilitas belum tersedia</p>
                    @endforelse
                </div>
            </div>

            {{-- Reviews Block --}}
            <div class="detail-section">
                <div class="review-header-block">
                    <h3 class="detail-section-title" style="margin-bottom: 0;">Apa Kata Mereka?</h3>
                    @auth
                    <!-- Tulis Review placeholder link (scroll down or triggers form) -->
                    <a href="#addReviewForm" class="write-review-link">
                        Tulis Review <i class="fas fa-pencil-alt" style="font-size: 0.8rem;"></i>
                    </a>
                    @endauth
                </div>

                @auth
                {{-- Add Review Form --}}
                <div class="card" id="addReviewForm" style="margin-bottom: 2.5rem; border-radius: 24px; border: 1px solid rgba(74, 52, 42, 0.08); box-shadow: 0 8px 24px rgba(74, 52, 42, 0.01);">
                    <div class="card-body" style="padding: 2rem;">
                        <h3 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 1.5rem; color: var(--coffee-dark);">Bagikan Pengalamanmu</h3>
                        <form action="{{ route('reviews.store', $cafe) }}" method="POST">
                            @csrf
                            <div style="margin-bottom: 1.5rem;">
                                <label style="display: block; margin-bottom: 0.65rem; font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Rating</label>
                                <div class="star-rating" id="starRating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star" data-value="{{ $i }}" onclick="setRating({{ $i }})" onmouseover="hoverStar({{ $i }})" onmouseout="resetStars()"></i>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" value="0">
                                @error('rating')
                                    <span style="color: var(--danger); font-size: 0.875rem; display: block; margin-top: 0.5rem;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 700; color: var(--coffee-dark); font-size: 0.9rem;">Komentar</label>
                                <textarea name="comment" class="form-control" rows="4" placeholder="Ceritakan pengalamanmu di kafe ini..." style="border-radius: 14px; border: 1.5px solid rgba(74, 52, 42, 0.1);">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="background: var(--coffee-dark); border-radius: 50px; font-weight:700; padding: 0.75rem 2rem; border: none; margin-top: 0.5rem; box-shadow: 0 4px 12px rgba(37,23,16,0.18);">
                                <i class="fas fa-paper-plane" style="font-size: 0.85rem; margin-right: 0.25rem;"></i> Kirim Review
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="card" style="margin-bottom: 2.5rem; border-radius: 24px; border: 1px solid rgba(74, 52, 42, 0.08); text-align: center; padding: 3rem 2rem; background: var(--white);">
                    <div style="width: 56px; height: 56px; background: rgba(74, 52, 42, 0.05); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
                        <i class="fas fa-comment-dots" style="font-size: 1.35rem;"></i>
                    </div>
                    <h4 style="font-size: 1.15rem; font-weight: 800; color: var(--coffee-dark); margin-bottom: 0.5rem;">Masuk untuk Menulis Ulasan</h4>
                    <p style="color: var(--gray-500); font-size: 0.9rem; margin-bottom: 1.75rem; max-width: 320px; margin-left: auto; margin-right: auto;">Bagikan pengalaman bersantai Anda di kafe ini bersama komunitas pecinta kopi.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary" style="background: var(--coffee-dark); border-radius: 50px; font-weight:700; padding: 0.75rem 2.25rem;">
                        Masuk Ke Akun
                    </a>
                </div>
                @endauth

                {{-- Review cards list --}}
                <div>
                    @forelse($cafe->reviews->where('status', 'approved') as $review)
                    <div class="review-card">
                        <div class="review-card-header">
                            <div class="review-card-user">
                                <div class="review-card-avatar">{{ substr($review->user->name, 0, 1) }}</div>
                                <div>
                                    <div class="review-card-name">{{ $review->user->name }}</div>
                                    <div class="review-card-date">{{ $review->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="review-card-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        @if($review->comment)
                        <p class="review-card-comment">{{ $review->comment }}</p>
                        @endif

                        {{-- Attachments mockup matching the reference --}}
                        <div class="review-attachments">
                            <div class="review-attachment-img">
                                <img src="https://images.unsplash.com/photo-1507133750040-4a8f57021571?w=120" alt="coffee attachment">
                            </div>
                            <div class="review-attachment-img">
                                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=120" alt="latte attachment">
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 4rem; color: var(--gray-400);">
                        <i class="fas fa-comment-dots" style="font-size: 3.5rem; margin-bottom: 1.25rem; opacity: 0.25; color: var(--primary);"></i>
                        <p style="font-weight: 700; font-size: 1.05rem; color: var(--coffee-dark);">Belum ada ulasan</p>
                        <p style="font-size: 0.875rem; margin-top: 0.25rem;">Jadilah orang pertama yang menulis ulasan di kafe ini!</p>
                    </div>
                    @endforelse
                </div>

                @if($cafe->reviews->where('status', 'approved')->count() > 0)
                <button class="btn btn-secondary" style="width: 100%; border-radius: 50px; font-weight:700; padding: 0.85rem; border: 1.5px solid rgba(74, 52, 42, 0.1); color: var(--coffee-dark); margin-top: 1rem; background: var(--white);">
                    Tampilkan Semua Review
                </button>
                @endif
            </div>
        </div>

        <!-- Right: Side columns (Recomendations & Map info) -->
        <aside class="sidebar-wrapper">
            <!-- Recommendation card (brown themed) -->
            <div class="recommend-card">
                <span class="rec-title-card">Rekomendasi Menu</span>
                <h3 class="rec-drink-name">Kopi {{ explode(' ', $cafe->name)[0] }} Signature</h3>
                <p class="rec-drink-desc">Kopi susu gula aren racikan barista lokal dengan aroma kayu manis pilihan yang nikmat.</p>
                
                <div class="rec-price-section">
                    <span class="rec-price-label">Harga Rata-rata</span>
                    <span class="rec-price-value">Rp 35.000</span>
                </div>

                <button class="rec-menu-btn" onclick="alert('Menu kami sedang disiapkan!')">Cek Menu</button>

                <div class="rec-info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <strong>Jam Operasional</strong><br>
                        <span style="opacity: 0.85;">{{ $cafe->opening_hours ?? 'Buka: 08:00 - 22:00 WIB' }}</span>
                    </div>
                </div>

                <div class="rec-info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <strong>Hubungi Kami</strong><br>
                        <span style="opacity: 0.85;">{{ $cafe->phone ?? '+62 812-3456-7890' }}</span>
                    </div>
                </div>
            </div>

            <!-- Map Card -->
            <div class="map-card">
                <h3 class="map-title">Lokasi</h3>
                <div id="map"></div>
                <p class="map-address">{{ $cafe->address }}, {{ $cafe->city }}</p>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($cafe->name . ' ' . $cafe->address) }}" target="_blank" class="directions-link">
                    Petunjuk Arah <i class="fas fa-arrow-right" style="font-size: 0.8rem;"></i>
                </a>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
{{-- Leaflet JS --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

@if ($cafe->latitude && $cafe->longitude)
    <script>
        // Init map
        const map = L.map('map', {
            zoomControl: false // Disable zoom control for cleaner look
        }).setView([{{ $cafe->latitude }}, {{ $cafe->longitude }}], 16);

        // OSM Tile
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // Custom marker icon
        const marker = L.marker([{{ $cafe->latitude }}, {{ $cafe->longitude }}]).addTo(map);
    </script>
@endif

<script>
    // Rating star interactions
    let currentRating = 0;

    function setRating(rating) {
        currentRating = rating;
        document.getElementById('ratingInput').value = rating;
        updateStars();
    }

    function hoverStar(rating) {
        const stars = document.querySelectorAll('#starRating i');
        stars.forEach((star, index) => {
            if (index < rating) { 
                star.classList.add('active'); 
                star.className = 'fas fa-star active';
            } else { 
                star.classList.remove('active'); 
                star.className = 'far fa-star';
            }
        });
    }

    function resetStars() { updateStars(); }

    function updateStars() {
        const stars = document.querySelectorAll('#starRating i');
        stars.forEach((star, index) => {
            if (index < currentRating) { 
                star.classList.add('active'); 
                star.className = 'fas fa-star active';
            } else { 
                star.classList.remove('active'); 
                star.className = 'far fa-star';
            }
        });
    }

    // Toggle Detail Favorite AJAX
    function toggleDetailFavorite(cafeId) {
        const btn = document.getElementById('detailFavBtn');
        const icon = document.getElementById('detailFavIcon');
        const text = document.getElementById('detailFavText');
        
        btn.disabled = true;
        fetch(`/cafes/${cafeId}/favorite`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data) {
                if (data.active) {
                    btn.classList.add('active');
                    icon.className = 'fas fa-bookmark';
                    text.innerText = 'Tersimpan';
                } else {
                    btn.classList.remove('active');
                    icon.className = 'far fa-bookmark';
                    text.innerText = 'Simpan';
                }
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            btn.disabled = false;
        });
    }

    function shareCafe() {
        if (navigator.share) {
            navigator.share({
                title: '{{ e($cafe->name) }}',
                text: 'Temukan kafe impian di Purwokerto & Purbalingga!',
                url: window.location.href
            }).then(() => console.log('Shared!'))
              .catch(err => console.error(err));
        } else {
            // Fallback: Copy to clipboard
            navigator.clipboard.writeText(window.location.href);
            alert('Tautan kafe berhasil disalin ke papan klip Anda!');
        }
    }

    function promptLogin() {
        if (confirm('Anda perlu masuk (login) terlebih dahulu untuk membookmark kafe ke wishlist. Ingin login sekarang?')) {
            window.location.href = "{{ route('login') }}";
        }
    }
</script>
@endpush