@extends('layouts.app')
{{--
    File ini adalah contoh lengkap. Anda bisa mengadaptasinya ke dalam file
    show.blade.php yang sudah ada di proyek Anda.
--}}
@section('title', $cafe->name . ' - CafeFinder')
{{--
    Asumsi: Anda memiliki file layout utama di resources/views/layouts/app.blade.php
    yang memiliki @stack('styles') di <head> dan @stack('scripts') sebelum </body>.
    Jika tidak, Anda bisa menempatkan tag <link> dan <script> langsung di file ini.
--}}

@push('styles')
<style>
.cafe-hero {
    position: relative;
    height: 50vh;
    min-height: 400px;
    overflow: hidden;
}

.cafe-hero-bg {
    position: absolute;
    inset: 0;
}

.cafe-hero-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.7) 100%),
        url('{{ $cafe->image ?? "https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=1600" }}') center/cover no-repeat;
}

.cafe-hero-content {
    position: relative;
    z-index: 1;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 3rem 0;
    color: var(--white);
}

.cafe-hero-location {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 50px;
    font-size: 0.875rem;
    margin-bottom: 1rem;
    width: fit-content;
}

.cafe-hero-title {
    font-size: 3rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 1rem;
}

.cafe-hero-meta {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.cafe-hero-rating {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.125rem;
}

.cafe-hero-rating i {
    color: #F59E0B;
}

.cafe-hero-reviews {
    opacity: 0.8;
}

.cafe-hero-price {
    padding: 0.5rem 1rem;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 8px;
    font-weight: 600;
}

/* Content Layout */
.cafe-content {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 2rem;
    padding: 3rem 0;
}

.cafe-section {
    margin-bottom: 2.5rem;
}

.cafe-section-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.cafe-section-title i {
    color: var(--primary);
}

/* Review Card */
.review-card {
    padding: 1.5rem;
    background: var(--white);
    border-radius: 20px;
    border: 1px solid var(--gray-100);
    margin-bottom: 1rem;
    transition: all 0.3s;
}

.review-card:hover {
    border-color: var(--gray-200);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.review-user {
    display: flex;
    align-items: center;
    gap: 0.875rem;
}

.review-avatar {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-weight: 700;
    font-size: 1.125rem;
}

.review-name {
    font-weight: 600;
    color: var(--gray-800);
}

.review-date {
    font-size: 0.8125rem;
    color: var(--gray-400);
}

.review-rating {
    display: flex;
    gap: 0.25rem;
}

.review-rating i {
    font-size: 0.875rem;
    color: var(--gray-300);
}

.review-rating i.filled {
    color: #F59E0B;
}

.review-content {
    color: var(--gray-600);
    line-height: 1.7;
}

/* Star Rating */
.star-rating {
    display: inline-flex;
    gap: 0.25rem;
}

.star-rating i {
    cursor: pointer;
    font-size: 1.75rem;
    color: var(--gray-300);
    transition: all 0.2s;
}

.star-rating i.active,
.star-rating i:hover {
    color: #F59E0B;
    transform: scale(1.1);
}

/* Info Card */
.info-card {
    background: var(--white);
    border-radius: 24px;
    border: 1px solid var(--gray-100);
    padding: 1.75rem;
    position: sticky;
    top: 100px;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.info-icon {
    width: 44px;
    height: 44px;
    background: rgba(74, 52, 42, 0.1);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.info-icon i {
    color: var(--primary);
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 0.8125rem;
    color: var(--gray-400);
    margin-bottom: 0.25rem;
}

.info-value {
    font-weight: 500;
    color: var(--gray-800);
}

/* Facilities */
.facilities-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.facility-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    background: var(--gray-50);
    border: 1px solid var(--gray-100);
    border-radius: 50px;
    font-size: 0.875rem;
    color: var(--gray-700);
    transition: all 0.2s;
}

.facility-tag:hover {
    background: var(--gray-100);
    border-color: var(--gray-200);
}

.facility-tag i {
    color: var(--primary);
}

/* Login Card */
.login-prompt {
    background: linear-gradient(135deg, var(--gray-50) 0%, var(--white) 100%);
    border: 1px solid var(--gray-100);
    border-radius: 20px;
    padding: 2.5rem;
    text-align: center;
}

.login-prompt-icon {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, rgba(74, 52, 42, 0.1) 0%, rgba(74, 52, 42, 0.05) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.25rem;
}

.login-prompt-icon i {
    font-size: 1.5rem;
    color: var(--primary);
}

.login-prompt-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
}

.login-prompt-text {
    color: var(--gray-500);
    margin-bottom: 1.5rem;
}
</style>
    {{-- 1. CSS Leaflet.js untuk Peta --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        /* 2. Style untuk Kontainer Peta */
        #map {
            height: 450px;
            border-radius: 20px;
            z-index: 0;
        }
    </style>
@endpush

@section('content')
{{-- Cafe Hero --}}
<div class="cafe-hero">
    <div class="cafe-hero-bg"></div>
    <div class="container cafe-hero-content">
        <div class="cafe-hero-location">
            <i class="fas fa-map-marker-alt"></i>
            {{ $cafe->city }}
        </div>
        <h1 class="cafe-hero-title">{{ $cafe->name }}</h1>
        <div class="cafe-hero-meta" style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap;">
            <div class="cafe-hero-rating" style="display: flex; align-items: center; gap: 0.5rem; font-size: 1.125rem;">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star" style="color: #F59E0B;"></i>
                @endfor
                <strong>{{ number_format($cafe->average_rating, 1) }}</strong>
                <span class="cafe-hero-reviews">({{ $cafe->review_count }} review)</span>
            </div>
            <div class="cafe-hero-price" style="padding: 0.5rem 1rem; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; font-weight: 600;">{{ $cafe->formatted_price_range }}</div>
            
            @auth
            <button class="btn btn-secondary btn-sm" id="detailFavBtn" onclick="toggleDetailFavorite({{ $cafe->id }})" style="border-radius:50px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2); color: var(--white); font-weight:600; padding: 0.5rem 1.25rem; cursor:pointer; font-family:inherit; transition: all 0.2s;">
                <i class="{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'fas' : 'far' }} fa-bookmark" id="detailFavIcon" style="margin-right: 0.25rem;"></i>
                <span id="detailFavText">{{ Auth::user()->favoriteCafes->contains($cafe->id) ? 'Tersimpan' : 'Simpan Kafe' }}</span>
            </button>
            @else
            <button class="btn btn-secondary btn-sm" onclick="promptLogin()" style="border-radius:50px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2); color: var(--white); font-weight:600; padding: 0.5rem 1.25rem; cursor:pointer; font-family:inherit; transition: all 0.2s;">
                <i class="far fa-bookmark" style="margin-right: 0.25rem;"></i>
                <span>Simpan Kafe</span>
            </button>
            @endauth
        </div>
    </div>
</div>

<div class="container">
    <div class="cafe-content">
        {{-- Main Content --}}
        <div>
            {{-- Description --}}
            @if($cafe->description)
            <div class="cafe-section">
                <h2 class="cafe-section-title">
                    <i class="fas fa-info-circle"></i>
                    Tentang Kafe
                </h2>
                <p style="color: var(--gray-600); line-height: 1.8; font-size: 1.0625rem;">{{ $cafe->description }}</p>
            </div>
            @endif

            {{-- Facilities --}}
            <div class="cafe-section">
                <h2 class="cafe-section-title">
                    <i class="fas fa-concierge-bell"></i>
                    Fasilitas
                </h2>
                <div class="facilities-grid">
                    @forelse($cafe->facilities as $facility)
                        <span class="facility-tag">
                            <i class="fas fa-check-circle"></i>
                            {{ $facility->name }}
                        </span>
                    @empty
                        <p style="color: var(--gray-400);">Informasi fasilitas belum tersedia</p>
                    @endforelse
                </div>
            </div>

            {{-- 3. Kontainer Peta --}}
            @if ($cafe->latitude && $cafe->longitude)
            <div class="cafe-section">
                <h2 class="cafe-section-title"><i class="fas fa-map-marked-alt"></i>Lokasi di Peta</h2>
                <div id="map"></div>
            </div>
            @endif
            
            {{-- Reviews Section --}}
            <div class="cafe-section">
                <h2 class="cafe-section-title">
                    <i class="fas fa-star"></i>
                    Review ({{ $cafe->reviews->where('status', 'approved')->count() }})
                </h2>

                @auth
                {{-- Add Review Form --}}
                <div class="card" style="margin-bottom: 2rem;">
                    <div class="card-body">
                        <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1.25rem; color: var(--gray-800);">Bagikan Pengalamanmu</h3>
                        <form action="{{ route('reviews.store', $cafe) }}" method="POST">
                            @csrf
                            <div style="margin-bottom: 1.25rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--gray-700);">Rating</label>
                                <div class="star-rating" id="starRating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star" data-value="{{ $i }}" onclick="setRating({{ $i }})" onmouseover="hoverStar({{ $i }})" onmouseout="resetStars()"></i>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" value="0">
                                @error('rating')
                                    <span style="color: var(--danger); font-size: 0.875rem;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Komentar</label>
                                <textarea name="comment" class="form-control" rows="4" placeholder="Ceritakan pengalamanmu di kafe ini...">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                                Kirim Review
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="login-prompt">
                    <div class="login-prompt-icon">
                        <i class="fas fa-comment-dots"></i>
                    </div>
                    <h3 class="login-prompt-title">Login untuk Menulis Review</h3>
                    <p class="login-prompt-text">Bagikan pengalamanmu dan bantu pengguna lain menemukan kafe terbaik</p>
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                </div>
                @endauth

                {{-- Review List --}}
                <div>
                    @forelse($cafe->reviews->where('status', 'approved') as $review)
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-user">
                                <div class="review-avatar">{{ substr($review->user->name, 0, 1) }}</div>
                                <div>
                                    <div class="review-name">{{ $review->user->name }}</div>
                                    <div class="review-date">{{ $review->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="review-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? 'filled' : '' }}"></i>
                                @endfor
                            </div>
                        </div>
                        @if($review->comment)
                        <p class="review-content">{{ $review->comment }}</p>
                        @endif
                    </div>
                    @empty
                    <div style="text-align: center; padding: 3rem; color: var(--gray-400);">
                        <i class="fas fa-comment-dots" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                        <p>Belum ada review. Jadilah yang pertama!</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div>
            <div class="info-card">
                <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--gray-800); margin-bottom: 1.5rem;">Informasi Kafe</h3>

                <div class="info-list">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Alamat</div>
                            <div class="info-value">{{ $cafe->address }}, {{ $cafe->city }}</div>
                        </div>
                    </div>

                    @if($cafe->phone)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Telepon</div>
                            <div class="info-value">{{ $cafe->phone }}</div>
                        </div>
                    </div>
                    @endif

                    @if($cafe->opening_hours)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Jam Buka</div>
                            <div class="info-value">{{ $cafe->opening_hours }}</div>
                        </div>
                    </div>
                    @endif

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">Range Harga</div>
                            <div class="info-value">{{ $cafe->formatted_price_range }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- 4. Pustaka JavaScript Leaflet.js --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    {{-- 5. Skrip Inisialisasi Peta --}}
    @if ($cafe->latitude && $cafe->longitude)
        <script>
            // Inisialisasi peta dan atur tampilan ke koordinat kafe
            const map = L.map('map').setView([{{ $cafe->latitude }}, {{ $cafe->longitude }}], 16);

            // Tambahkan tile layer dari OpenStreetMap sebagai latar belakang peta
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Tambahkan marker (penanda) di lokasi kafe
            L.marker([{{ $cafe->latitude }}, {{ $cafe->longitude }}]).addTo(map)
                .bindPopup(`<b>{{ e($cafe->name) }}</b><br>{{ e($cafe->address) }}`)
                .openPopup();
        </script>
    @endif

    {{-- Script untuk Star Rating --}}
    <script>
        let currentRating = 0;

        function setRating(rating) {
            currentRating = rating;
            document.getElementById('ratingInput').value = rating;
            updateStars();
        }

        function hoverStar(rating) {
            const stars = document.querySelectorAll('#starRating i');
            stars.forEach((star, index) => {
                if (index < rating) { star.classList.add('active'); } else { star.classList.remove('active'); }
            });
        }

        function resetStars() { updateStars(); }

        function updateStars() {
            const stars = document.querySelectorAll('#starRating i');
            stars.forEach((star, index) => {
                if (index < currentRating) { star.classList.add('active'); } else { star.classList.remove('active'); }
            });
        }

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
                        icon.className = 'fas fa-bookmark';
                        text.innerText = 'Tersimpan';
                    } else {
                        icon.className = 'far fa-bookmark';
                        text.innerText = 'Simpan Kafe';
                    }
                }
            })
            .catch(err => console.error(err))
            .finally(() => {
                btn.disabled = false;
            });
        }

        function promptLogin() {
            if (confirm('Anda perlu masuk (login) terlebih dahulu untuk membookmark kafe favorit. Ingin login sekarang?')) {
                window.location.href = "{{ route('login') }}";
            }
        }
    </script>
@endpush