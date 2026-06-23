@extends('layouts.admin')

@section('title', 'Laporan & Statistik - Admin CafeFinder')
@section('page-title', 'Laporan & Statistik')
@section('page-description', 'Dashboard analitik lengkap: pengguna, kafe, review, dan pencarian')

@push('styles')
<style>
    .report-filter {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .report-filter select {
        padding: 0.625rem 1rem;
        border: 1.5px solid var(--gray-200);
        border-radius: 12px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
        background: var(--white);
        transition: all 0.2s;
        cursor: pointer;
    }
    .report-filter select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(74, 52, 42, 0.08);
    }
    .stats-grid-6 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    @media(min-width: 1200px) {
        .stats-grid-6 { grid-template-columns: repeat(6, 1fr); }
    }
    .summary-card {
        background: var(--white);
        border-radius: 18px;
        padding: 1.25rem;
        border: 1px solid var(--gray-100);
        text-align: center;
        transition: all 0.3s;
    }
    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.06);
        border-color: var(--gray-200);
    }
    .summary-card .sc-icon {
        width: 46px; height: 46px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.75rem;
        font-size: 1.1rem;
    }
    .summary-card .sc-value {
        font-size: 1.5rem; font-weight: 700; color: var(--gray-800);
        line-height: 1; margin-bottom: 0.25rem;
    }
    .summary-card .sc-label {
        font-size: 0.75rem; color: var(--gray-500); font-weight: 500;
    }
    .chart-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .chart-grid-full {
        grid-column: 1 / -1;
    }
    .chart-card {
        background: var(--white);
        border-radius: 20px;
        border: 1px solid var(--gray-100);
        padding: 1.5rem;
    }
    .chart-card-title {
        font-size: 1rem; font-weight: 700; color: var(--gray-800);
        margin-bottom: 1.25rem;
        display: flex; align-items: center; gap: 0.5rem;
    }
    .chart-card-title i {
        color: var(--primary); font-size: 0.875rem;
    }
    .chart-container {
        position: relative;
        width: 100%;
    }
    .chart-container.line-chart { height: 280px; }
    .chart-container.bar-chart  { height: 280px; }
    .chart-container.donut-chart { height: 260px; }

    /* Top Cafes Table */
    .rank-badge {
        width: 28px; height: 28px;
        border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 700; color: var(--white);
    }
    .rank-1 { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .rank-2 { background: linear-gradient(135deg, #9CA3AF, #6B7280); }
    .rank-3 { background: linear-gradient(135deg, #CD7F32, #A0522D); }
    .rank-default { background: var(--gray-300); color: var(--gray-700); }

    .cafe-thumb {
        width: 40px; height: 40px;
        border-radius: 10px;
        object-fit: cover;
        background: var(--gray-100);
    }

    /* Search keyword cards */
    .keyword-list {
        display: flex; flex-direction: column; gap: 0.625rem;
    }
    .keyword-item {
        display: flex; align-items: center; justify-content: space-between;
        padding: 0.875rem 1rem;
        background: var(--gray-50);
        border-radius: 12px;
        transition: all 0.2s;
    }
    .keyword-item:hover {
        background: var(--gray-100);
    }
    .keyword-text {
        font-weight: 600; color: var(--gray-700); font-size: 0.9375rem;
    }
    .keyword-count {
        background: var(--primary);
        color: var(--white);
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: var(--gray-400);
        font-size: 0.875rem;
    }
    .empty-state i {
        font-size: 2rem; margin-bottom: 0.75rem; display: block;
    }

    @media(max-width: 992px) {
        .chart-grid { grid-template-columns: 1fr; }
    }

    /* Khusus untuk proses Export PDF (Print Dialog) */
    @media print {
        body { background: #fff !important; }
        .sidebar { display: none !important; }
        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .report-filter, .btn, .page-actions { display: none !important; }
        .chart-container.line-chart,
        .chart-container.bar-chart,
        .chart-container.donut-chart {
            height: auto !important;
            max-height: 250px !important;
        }
        .summary-card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        .chart-card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            break-inside: avoid;
            margin-bottom: 2rem !important;
        }
        table { break-inside: avoid; }
    }
</style>
@endpush

@section('page-actions')
<div class="report-filter" style="display: flex; gap: 1rem; align-items: center;">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="report-filter" style="margin: 0;">
        <select name="period" onchange="this.form.submit()">
            <option value="weekly"  {{ $period === 'weekly'  ? 'selected' : '' }}>Mingguan</option>
            <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulanan</option>
            <option value="yearly"  {{ $period === 'yearly'  ? 'selected' : '' }}>Tahunan</option>
        </select>
        @if($period === 'monthly' || $period === 'yearly')
        <select name="year" onchange="this.form.submit()">
            @for($y = now()->year; $y >= now()->year - 4; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        @endif
        @if($period === 'monthly')
        <select name="month" onchange="this.form.submit()">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                </option>
            @endfor
        </select>
        @endif
    </form>

    <div style="display: flex; gap: 0.5rem;">
        <button onclick="window.print()" class="btn btn-primary" style="background: var(--danger); border-color: var(--danger); font-size: 0.875rem;">
            <i class="fas fa-file-pdf"></i> Ekspor PDF
        </button>
        <button onclick="exportExcel()" class="btn btn-primary" style="background: var(--success); border-color: var(--success); font-size: 0.875rem;">
            <i class="fas fa-file-excel"></i> Ekspor Excel
        </button>
    </div>
</div>
@endsection

@section('content')

{{-- Ringkasan Angka --}}
<div class="stats-grid-6">
    <div class="summary-card">
        <div class="sc-icon" style="background: linear-gradient(135deg, rgba(74,52,42,0.15), rgba(74,52,42,0.06)); color: var(--primary);">
            <i class="fas fa-users"></i>
        </div>
        <div class="sc-value">{{ number_format($summary['total_users']) }}</div>
        <div class="sc-label">Total User</div>
    </div>
    <div class="summary-card">
        <div class="sc-icon" style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(16,185,129,0.06)); color: var(--success);">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="sc-value">{{ number_format($summary['new_users']) }}</div>
        <div class="sc-label">User Baru</div>
    </div>
    <div class="summary-card">
        <div class="sc-icon" style="background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.06)); color: var(--warning);">
            <i class="fas fa-star"></i>
        </div>
        <div class="sc-value">{{ number_format($summary['total_reviews']) }}</div>
        <div class="sc-label">Total Review</div>
    </div>
    <div class="summary-card">
        <div class="sc-icon" style="background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(99,102,241,0.06)); color: #6366F1;">
            <i class="fas fa-comment-dots"></i>
        </div>
        <div class="sc-value">{{ number_format($summary['new_reviews']) }}</div>
        <div class="sc-label">Review Baru</div>
    </div>
    <div class="summary-card">
        <div class="sc-icon" style="background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.06)); color: var(--danger);">
            <i class="fas fa-store"></i>
        </div>
        <div class="sc-value">{{ number_format($summary['total_cafes']) }}</div>
        <div class="sc-label">Total Kafe</div>
    </div>
    <div class="summary-card">
        <div class="sc-icon" style="background: linear-gradient(135deg, rgba(234,179,8,0.15), rgba(234,179,8,0.06)); color: #EAB308;">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="sc-value">{{ $summary['avg_rating'] }}</div>
        <div class="sc-label">Rata-rata Rating</div>
    </div>
</div>

{{-- Grafik Baris 1: Pengguna Aktif + Distribusi Rating --}}
<div class="chart-grid">
    <div class="chart-card">
        <div class="chart-card-title"><i class="fas fa-chart-area"></i> Pengguna Aktif Harian</div>
        <div class="chart-container line-chart">
            <canvas id="dailyLoginChart"></canvas>
        </div>
    </div>
    <div class="chart-card">
        <div class="chart-card-title"><i class="fas fa-chart-pie"></i> Distribusi Rating</div>
        <div class="chart-container donut-chart">
            <canvas id="ratingDonutChart"></canvas>
        </div>
    </div>
</div>

{{-- Grafik Baris 2: Tren Review 12 Bulan (full width) --}}
<div class="chart-grid">
    <div class="chart-card chart-grid-full">
        <div class="chart-card-title"><i class="fas fa-chart-bar"></i> Tren Review 12 Bulan Terakhir</div>
        <div class="chart-container bar-chart">
            <canvas id="reviewTrendChart"></canvas>
        </div>
    </div>
</div>

{{-- Baris 3: Top 10 Cafe & Top 5 Keyword --}}
<div class="chart-grid">
    <div class="chart-card">
        <div class="chart-card-title"><i class="fas fa-trophy"></i> Top 10 Kafe Terpopuler</div>
        @if($topCafes->count())
        <table class="table" style="margin: 0;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kafe</th>
                    <th style="text-align:center">Review</th>
                    <th style="text-align:center">Rating</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topCafes as $i => $cafe)
                <tr>
                    <td>
                        <span class="rank-badge {{ $i < 3 ? 'rank-'.($i+1) : 'rank-default' }}">{{ $i + 1 }}</span>
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; gap:0.75rem;">
                            @if($cafe->image)
                                <img src="{{ $cafe->image }}" alt="{{ $cafe->name }}" class="cafe-thumb">
                            @else
                                <div class="cafe-thumb" style="display:flex;align-items:center;justify-content:center;"><i class="fas fa-store" style="color:var(--gray-400);font-size:0.75rem;"></i></div>
                            @endif
                            <div>
                                <div style="font-weight:600;color:var(--gray-800);">{{ $cafe->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="text-align:center; font-weight:600;">{{ $cafe->reviews_in_period }}</td>
                    <td style="text-align:center;">
                        <div style="display:inline-flex;align-items:center;gap:0.25rem;color:#F59E0B;font-weight:700;">
                            <i class="fas fa-star" style="font-size:0.625rem;"></i>
                            {{ number_format($cafe->average_rating, 1) }}
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div class="empty-state">
                <i class="fas fa-store-slash"></i>
                Belum ada data kafe dalam periode ini
            </div>
        @endif
    </div>

    <div class="chart-card">
        <div class="chart-card-title"><i class="fas fa-search"></i> Top 5 Kata Kunci Pencarian</div>
        @if($topSearches->count())
        <div class="keyword-list">
            @foreach($topSearches as $search)
            <div class="keyword-item">
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <div style="width:28px;height:28px;border-radius:50%;background:var(--gray-200);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-hashtag" style="font-size:0.625rem;color:var(--gray-500);"></i>
                    </div>
                    <span class="keyword-text">{{ $search->keyword }}</span>
                </div>
                <span class="keyword-count">{{ $search->count }}x</span>
            </div>
            @endforeach
        </div>
        @else
            <div class="empty-state">
                <i class="fas fa-search-minus"></i>
                Belum ada data pencarian dalam periode ini
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const primaryColor = '#4A342A';
    const primaryLight = '#6B4E3D';

    // ── Daily Login Line Chart ───────────────────────────────────────────
    new Chart(document.getElementById('dailyLoginChart'), {
        type: 'line',
        data: {
            labels: @json($dateLabels),
            datasets: [{
                label: 'Pengguna Aktif',
                data: @json($loginCounts),
                borderColor: primaryColor,
                backgroundColor: 'rgba(74, 52, 42, 0.08)',
                borderWidth: 2.5,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: primaryColor,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#292524',
                    titleFont: { family: 'DM Sans' },
                    bodyFont: { family: 'DM Sans' },
                    padding: 12,
                    cornerRadius: 10,
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'DM Sans', size: 11 }, maxTicksLimit: 10 }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { family: 'DM Sans', size: 11 }, stepSize: 1 }
                }
            }
        }
    });

    // ── Rating Donut Chart ───────────────────────────────────────────────
    const ratingData = @json($ratingDist);
    new Chart(document.getElementById('ratingDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['1 Bintang', '2 Bintang', '3 Bintang', '4 Bintang', '5 Bintang'],
            datasets: [{
                data: Object.values(ratingData),
                backgroundColor: [
                    '#EF4444',
                    '#F97316',
                    '#EAB308',
                    '#22C55E',
                    '#10B981',
                ],
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 16,
                        usePointStyle: true,
                        pointStyleWidth: 10,
                        font: { family: 'DM Sans', size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: '#292524',
                    titleFont: { family: 'DM Sans' },
                    bodyFont: { family: 'DM Sans' },
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: function(ctx) {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                            return ` ${ctx.label}: ${ctx.raw} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });

    // ── Review Trend Bar Chart ───────────────────────────────────────────
    const trendData = @json($reviewTrend);
    new Chart(document.getElementById('reviewTrendChart'), {
        type: 'bar',
        data: {
            labels: trendData.map(d => d.label),
            datasets: [{
                label: 'Jumlah Review',
                data: trendData.map(d => d.count),
                backgroundColor: 'rgba(74, 52, 42, 0.75)',
                hoverBackgroundColor: primaryColor,
                borderRadius: 8,
                borderSkipped: false,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#292524',
                    titleFont: { family: 'DM Sans' },
                    bodyFont: { family: 'DM Sans' },
                    padding: 12,
                    cornerRadius: 10,
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'DM Sans', size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { family: 'DM Sans', size: 11 }, stepSize: 1 }
                }
            }
        }
    });

    // ── Cek Data Kosong (TC-063) ─────────────────────────────────────────
    const topCafesCount = {{ $topCafes->count() }};
    const newReviewsCount = {{ $summary['new_reviews'] }};
    const totalLoginCounts = {{ collect($loginCounts)->sum() }};
    
    if(topCafesCount === 0 && newReviewsCount === 0 && totalLoginCounts === 0) {
        setTimeout(() => {
            alert("Data tidak tersedia untuk periode yang dipilih");
        }, 500);
    }
});

// ── Fungsi Export Excel (CSV Format untuk raw data) (TC-062) ───────────
function exportExcel() {
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Laporan CafeFinder\n";
    csvContent += "Total User,{{ $summary['total_users'] }}\n";
    csvContent += "User Baru,{{ $summary['new_users'] }}\n";
    csvContent += "Total Review,{{ $summary['total_reviews'] }}\n";
    csvContent += "Review Baru,{{ $summary['new_reviews'] }}\n";
    csvContent += "Total Kafe,{{ $summary['total_cafes'] }}\n";
    csvContent += "Rata-rata Rating,{{ $summary['avg_rating'] }}\n\n";

    csvContent += "Top 10 Kafe Terpopuler\n";
    csvContent += "Nama Kafe,Jumlah Review,Rating\n";
    @foreach($topCafes as $cafe)
        csvContent += "\"{{ $cafe->name }}\",{{ $cafe->reviews_in_period }},{{ number_format($cafe->average_rating, 1) }}\n";
    @endforeach

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "Laporan_CafeFinder_{{ $period }}.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
@endpush
