@extends('layouts.app')

@section('title', 'Jelajahi Kafe - CafeFinder')

@push('styles')
<style>
/* Explore Page layout styling */
.explore-container {
    padding: 3rem 0;
}

.explore-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 2rem;
}

@media (max-width: 992px) {
    .explore-layout {
        grid-template-columns: 1fr;
    }
    .filter-sidebar {
        position: sticky;
        top: 80px;
        z-index: 50;
    }
}

/* Sidebar filter styling */
.filter-sidebar {
    background: var(--white);
    border-radius: 24px;
    border: 1px solid var(--gray-200);
    padding: 1.75rem;
    height: fit-content;
}

.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--gray-100);
}

.filter-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--gray-800);
}

.filter-reset {
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--gray-500);
    text-decoration: underline;
}

.filter-reset:hover {
    color: var(--primary);
}

.filter-section {
    margin-bottom: 2rem;
}

.filter-section-title {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 1rem;
}

/* Budget Selector */
.budget-selector {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
}

.budget-btn {
    background: var(--white);
    border: 1.5px solid var(--gray-200);
    border-radius: 10px;
    padding: 0.625rem;
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--gray-700);
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
}

.budget-btn:hover {
    border-color: var(--primary);
    background: var(--gray-50);
}

.budget-btn.active {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white);
}

/* Custom Checkbox */
.facility-checkbox-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.facility-checkbox {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    font-size: 0.9375rem;
    color: var(--gray-700);
    font-weight: 500;
}

.facility-checkbox input {
    width: 20px;
    height: 20px;
    border-radius: 6px;
    accent-color: var(--primary);
    cursor: pointer;
}

/* Vibes Pills */
.vibes-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.vibe-pill {
    background: var(--white);
    border: 1.5px solid var(--gray-200);
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--gray-600);
    cursor: pointer;
    transition: all 0.2s;
}

.vibe-pill:hover {
    border-color: var(--primary);
    background: var(--gray-50);
}

.vibe-pill.active {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white);
}

/* Rating Slider/Steps */
.rating-steps {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.rating-slider {
    width: 100%;
    accent-color: var(--primary);
    cursor: pointer;
}

.rating-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: var(--gray-400);
    font-weight: 600;
}

/* Explore content styling */
.explore-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.results-count {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-800);
}

.sort-select {
    padding: 0.625rem 1.25rem;
    border-radius: 50px;
    border: 1.5px solid var(--gray-200);
    background: var(--white);
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-700);
    cursor: pointer;
    font-family: inherit;
    outline: none;
}

.sort-select:focus {
    border-color: var(--primary);
}

/* Cafe Grid & Cards */
.explore-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

@media (max-width: 1200px) {
    .explore-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 640px) {
    .explore-grid {
        grid-template-columns: 1fr;
    }
}

.cafe-card {
    background: var(--white);
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--gray-200);
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.cafe-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.06);
    border-color: var(--gray-300);
}

.cafe-card-image {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: var(--gray-100);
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
    padding: 0.4rem 0.75rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.75rem;
    color: var(--gray-800);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.cafe-card-fav-btn {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    width: 38px;
    height: 38px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.2s;
}

.cafe-card-fav-btn:hover {
    transform: scale(1.1);
}

.cafe-card-fav-btn.active i {
    color: var(--danger) !important;
}

.cafe-card-body {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.cafe-card-location {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8125rem;
    color: var(--gray-500);
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.cafe-card-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
    line-height: 1.3;
}

.cafe-card-title a:hover {
    color: var(--primary);
}

.cafe-card-rating {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-bottom: 1rem;
}

.cafe-card-rating i {
    color: #F59E0B;
}

.cafe-card-rating span {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.8125rem;
}

.cafe-card-reviews {
    font-size: 0.75rem;
    color: var(--gray-400);
}

.cafe-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 0.875rem;
    border-top: 1px solid var(--gray-100);
    margin-top: auto;
}

.cafe-card-facilities {
    display: flex;
    gap: 0.25rem;
}

.cafe-card-facility {
    padding: 0.25rem 0.5rem;
    background: var(--gray-50);
    border-radius: 6px;
    font-size: 0.6875rem;
    color: var(--gray-600);
    font-weight: 500;
    border: 1px solid var(--gray-100);
}

/* Refined filter dotted card helper */
.refine-help-card {
    border: 2px dashed var(--gray-300);
    border-radius: 24px;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    min-height: 300px;
    background: transparent;
    transition: all 0.3s;
}

.refine-help-card:hover {
    border-color: var(--primary);
    background: rgba(74, 52, 42, 0.01);
}

.refine-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-500);
    margin-bottom: 1.25rem;
    position: relative;
}

.refine-icon i.fa-search {
    font-size: 1.25rem;
}

.refine-icon i.fa-times {
    font-size: 0.75rem;
    position: absolute;
    top: 15px;
    right: 15px;
}

.refine-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-700);
    margin-bottom: 0.5rem;
}

.refine-desc {
    font-size: 0.8125rem;
    color: var(--gray-400);
    line-height: 1.5;
}

/* Breadcrumbs */
.breadcrumbs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8125rem;
    color: var(--gray-400);
    margin-bottom: 1rem;
    font-weight: 600;
}

.breadcrumbs a:hover {
    color: var(--primary);
}

/* Auto recommendation banner */
.rec-banner {
    background: linear-gradient(135deg, rgba(74, 52, 42, 0.03) 0%, rgba(107, 78, 61, 0.06) 100%);
    border: 1.5px solid rgba(74, 52, 42, 0.1);
    border-radius: 24px;
    padding: 1.5rem;
    margin-bottom: 2.5rem;
}

.rec-banner-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.rec-banner-badge {
    background: var(--primary);
    color: var(--white);
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}
</style>
@endpush

@section('content')
<div class="container explore-container">
    {{-- Breadcrumbs --}}
    <div class="breadcrumbs">
        <a href="{{ route('home') }}">Beranda</a>
        <i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i>
        <span>Hasil Pencarian</span>
    </div>

    {{-- Auto Recommendations Row (FR-003) --}}
    @if(isset($recommendedCafes) && $recommendedCafes->count() > 0)
    <div class="rec-banner fade-in">
        <div class="rec-banner-header">
            <span class="rec-banner-badge">
                <i class="fas fa-magic"></i>
                Rekomendasi Cafe Otomatis
            </span>
            <span style="font-size: 0.875rem; font-weight: 600; color: var(--gray-600);">Kafe yang paling cocok dengan preferensi / favorit Anda:</span>
        </div>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
            @foreach($recommendedCafes as $recCafe)
            <div style="background: var(--white); border-radius: 20px; padding: 1rem; border: 1.5px solid rgba(74, 52, 42, 0.1); display: flex; gap: 1rem; align-items: center;">
                <div style="width: 80px; height: 65px; border-radius: 12px; overflow: hidden; background: var(--gray-100); flex-shrink: 0;">
                    <img src="{{ $recCafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=200' }}" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                        <h4 style="font-size: 0.95rem; font-weight:700; color:var(--gray-800); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-right: 0.25rem;">
                            <a href="{{ route('cafes.show', $recCafe) }}" style="color:inherit;">{{ $recCafe->name }}</a>
                        </h4>
                        <span style="font-size: 0.6875rem; font-weight:700; background:#D1FAE5; color:#065F46; padding: 0.15rem 0.4rem; border-radius: 4px; flex-shrink:0;">
                            {{ $recCafe->score_relevance ?? 85 }}% Cocok
                        </span>
                    </div>
                    <p style="font-size: 0.75rem; color:var(--gray-500); display:flex; align-items:center; gap:0.25rem; margin-top:0.15rem; margin-bottom: 0.25rem;">
                        <i class="fas fa-map-marker-alt"></i> {{ $recCafe->city }}
                    </p>
                    <div style="display:flex; align-items:center; gap:0.35rem; font-size:0.75rem;">
                        <i class="fas fa-star" style="color:#F59E0B;"></i>
                        <strong style="color:var(--gray-800);">{{ number_format($recCafe->average_rating, 1) }}</strong>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="explore-layout">
        {{-- Left: Sidebar Filter --}}
        <aside class="filter-sidebar">
            <form id="filterForm" action="{{ route('cafes.index') }}" method="GET">
                {{-- Search query hidden if searched --}}
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="filter-header">
                    <span class="filter-title">Filter</span>
                    <a href="{{ route('cafes.index') }}" class="filter-reset">Reset</a>
                </div>

                {{-- KOTA --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Kota</h4>
                    <div class="facility-checkbox-list">
                        <label class="facility-checkbox">
                            <input type="checkbox" name="cities[]" value="Purwokerto" 
                                   {{ is_array(request('cities')) && in_array('Purwokerto', request('cities')) ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            Purwokerto
                        </label>
                        <label class="facility-checkbox">
                            <input type="checkbox" name="cities[]" value="Purbalingga"
                                   {{ is_array(request('cities')) && in_array('Purbalingga', request('cities')) ? 'checked' : '' }}
                                   onchange="submitFilterForm()">
                            Purbalingga
                        </label>
                    </div>
                </div>

                <div class="filter-section">
                    <h4 class="filter-section-title">Anggaran</h4>
                    <div class="budget-selector" style="grid-template-columns: repeat(2, 1fr); gap: 0.5rem;">
                        <input type="hidden" name="price_range" id="priceRangeInput" value="{{ request('price_range') }}">
                        <button type="button" class="budget-btn {{ request('price_range') === '$' ? 'active' : '' }}" onclick="selectBudget('$')" style="font-size: 0.75rem; padding: 0.5rem 0.25rem;">< 25rb</button>
                        <button type="button" class="budget-btn {{ request('price_range') === '$$' ? 'active' : '' }}" onclick="selectBudget('$$')" style="font-size: 0.75rem; padding: 0.5rem 0.25rem;">25 - 50rb</button>
                        <button type="button" class="budget-btn {{ request('price_range') === '$$$' ? 'active' : '' }}" onclick="selectBudget('$$$')" style="font-size: 0.75rem; padding: 0.5rem 0.25rem;">50 - 100rb</button>
                        <button type="button" class="budget-btn {{ request('price_range') === '$$$$' ? 'active' : '' }}" onclick="selectBudget('$$$$')" style="font-size: 0.75rem; padding: 0.5rem 0.25rem;">> 100rb</button>
                    </div>
                </div>

                {{-- FASILITAS --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Fasilitas</h4>
                    <div class="facility-checkbox-list">
                        @foreach($facilities ?? [] as $facility)
                            <label class="facility-checkbox">
                                <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                       {{ is_array(request('facilities')) && in_array($facility->id, request('facilities')) ? 'checked' : '' }}
                                       onchange="submitFilterForm()">
                                {{ $facility->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- VIBE --}}
                <div class="filter-section">
                    <h4 class="filter-section-title">Vibe</h4>
                    <div class="vibes-pills">
                        <input type="hidden" name="vibes[]" id="vibeInput" value="{{ is_array(request('vibes')) ? request('vibes')[0] ?? '' : '' }}">
                        @php
                            $selectedVibe = is_array(request('vibes')) ? request('vibes')[0] ?? '' : '';
                        @endphp
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Work-friendly' ? 'active' : '' }}" onclick="selectVibe('Work-friendly')">Work-friendly</button>
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Aesthetic' ? 'active' : '' }}" onclick="selectVibe('Aesthetic')">Aesthetic</button>
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Cozy' ? 'active' : '' }}" onclick="selectVibe('Cozy')">Cozy</button>
                        <button type="button" class="vibe-pill {{ $selectedVibe === 'Minimalist' ? 'active' : '' }}" onclick="selectVibe('Minimalist')">Minimalist</button>
                    </div>
                </div>

                {{-- RATING MINIMUM --}}
                <div class="filter-section" style="margin-bottom: 0;">
                    <h4 class="filter-section-title">Rating Minimum</h4>
                    <div class="rating-steps">
                        <input type="range" name="min_rating" min="1.0" max="5.0" step="1.0" 
                               value="{{ request('min_rating', '1.0') }}" class="rating-slider" onchange="submitFilterForm()">
                        <div class="rating-labels">
                            <span>1.0</span>
                            <span>3.0</span>
                            <span>5.0</span>
                        </div>
                    </div>
                </div>

                {{-- Hidden input for sort --}}
                <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'latest') }}">
            </form>
        </aside>

        {{-- Right: Content --}}
        <main>
            <div class="explore-header">
                <h2 class="results-count">
                    @php
                        $cityNames = is_array(request('cities')) ? implode(' & ', request('cities')) : 'Purwokerto & Purbalingga';
                    @endphp
                    Menampilkan {{ $totalCafes }} Kafe di {{ $cityNames }}
                </h2>
                
                <select class="sort-select" onchange="applySort(this.value)">
                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Urutan: Terbaru</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Urutan: Terpopuler</option>
                    <option value="reviews" {{ request('sort') === 'reviews' ? 'selected' : '' }}>Urutan: Ulasan Terbanyak</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Urutan: Harga Termurah</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Urutan: Harga Termahal</option>
                </select>
            </div>

            <div class="explore-grid">
                @forelse($cafes as $cafe)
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
                        <div class="cafe-card-rating">
                            <i class="fas fa-star"></i>
                            <span>{{ number_format($cafe->average_rating, 1) }}</span>
                            <span class="cafe-card-reviews">({{ $cafe->review_count }} ulasan)</span>
                        </div>
                        <div class="cafe-card-footer">
                            <div class="cafe-card-facilities">
                                @foreach($cafe->facilities->take(2) as $fac)
                                    <span class="cafe-card-facility" title="{{ $fac->name }}">{{ $fac->name }}</span>
                                @endforeach
                            </div>
                            <div style="font-size: 0.65rem; font-weight:700; color:var(--primary); background:rgba(74, 52, 42, 0.05); padding:0.25rem 0.5rem; border-radius:4px;">
                                {{ $cafe->vibe_array[0] ?? 'Cafe' }}
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div style="grid-column: span 3; text-align: center; padding: 4rem 1.5rem; color: var(--gray-400);">
                    <i class="fas fa-search-minus" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <p style="font-size: 1.125rem; font-weight: 600; color: var(--gray-700);">Tidak ada kafe yang sesuai filter</p>
                    <p style="font-size: 0.875rem; margin-top: 0.25rem;">Coba atur ulang atau reset filter pencarian Anda.</p>
                </div>
                @endforelse

                {{-- Refine help card display at the end of results if we have matches --}}
                @if($cafes->count() > 0)
                <div class="refine-help-card">
                    <div class="refine-icon">
                        <i class="fas fa-search"></i>
                        <i class="fas fa-times"></i>
                    </div>
                    <h3 class="refine-title">Belum menemukan yang pas?</h3>
                    <p class="refine-desc">Coba ganti filter pencarianmu untuk melihat kafe lain.</p>
                </div>
                @endif
            </div>

            {{-- Pagination --}}
            <div style="margin-top: 3rem;">
                {{ $cafes->links('vendor.pagination.custom') }}
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function submitFilterForm() {
        document.getElementById('filterForm').submit();
    }

    function selectBudget(priceRange) {
        const input = document.getElementById('priceRangeInput');
        
        if (input.value === priceRange) {
            input.value = ''; // toggle off
        } else {
            input.value = priceRange;
        }
        submitFilterForm();
    }

    function selectVibe(vibe) {
        const input = document.getElementById('vibeInput');
        
        if (input.value === vibe) {
            input.value = ''; // toggle off
        } else {
            input.value = vibe;
        }
        submitFilterForm();
    }

    function applySort(sortVal) {
        document.getElementById('sortInput').value = sortVal;
        submitFilterForm();
    }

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
</script>
@endpush