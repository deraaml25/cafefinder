<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period   = $request->input('period', 'monthly');
        $year     = $request->input('year', now()->year);
        $month    = $request->input('month', now()->month);

        // ── Rentang tanggal berdasarkan pilihan periode ─────────────────────
        [$startDate, $endDate, $days] = $this->dateRange($period, $year, $month);

        // ── Ringkasan statistik utama ─────────────────────────────────────
        $summary = [
            'total_users'    => User::where('role', 'member')->count(),
            'new_users'      => User::where('role', 'member')
                                    ->whereBetween('created_at', [$startDate, $endDate])
                                    ->count(),
            'total_reviews'  => Review::count(),
            'new_reviews'    => Review::whereBetween('created_at', [$startDate, $endDate])->count(),
            'avg_rating'     => round(Review::where('status', 'approved')->avg('rating') ?? 0, 2),
            'total_cafes'    => Cafe::count(),
        ];

        // ── Grafik pengguna aktif per hari (berdasarkan activity_logs login) ─
        $dailyLogins = ActivityLog::selectRaw('DATE(created_at) as date, COUNT(DISTINCT user_id) as count')
            ->where('action', 'login')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // ── Top 10 cafe berdasarkan jumlah review ─────────────────────────
        $topCafes = Cafe::select('id', 'name', 'average_rating', 'review_count', 'image')
            ->whereHas('reviews', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'approved')
                  ->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->withCount(['reviews as reviews_in_period' => function ($q) use ($startDate, $endDate) {
                $q->where('status', 'approved')
                  ->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->orderByDesc('reviews_in_period')
            ->take(10)
            ->get();

        // ── Top 5 filter / keyword pencarian terpopuler ───────────────────
        $topSearches = ActivityLog::select(
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(properties, '$.keyword')) as keyword"),
                DB::raw('COUNT(*) as count')
            )
            ->where('action', 'search')
            ->whereNotNull('properties')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('keyword')
            ->orderByDesc('count')
            ->take(5)
            ->get()
            ->filter(fn($r) => filled($r->keyword) && $r->keyword !== 'null');

        // ── Review per bulan (12 bulan terakhir untuk chart trend) ────────
        $reviewTrend = Review::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(12)->startOfMonth())
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get()
            ->map(fn($r) => [
                'label' => Carbon::create($r->year, $r->month, 1)->translatedFormat('M Y'),
                'count' => $r->count,
            ]);

        // ── Distribusi rating (1–5 bintang) ───────────────────────────────
        $ratingDistribution = Review::select('rating', DB::raw('COUNT(*) as count'))
            ->where('status', 'approved')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('rating')
            ->orderBy('rating')
            ->pluck('count', 'rating');

        // Build complete 1-5 array
        $ratingDist = collect(range(1, 5))->mapWithKeys(
            fn($r) => [$r => $ratingDistribution->get($r, 0)]
        );

        // ── Isi tanggal yang hilang pada dailyLogins ───────────────────────
        $dateLabels   = [];
        $loginCounts  = [];
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $label           = $d->format('Y-m-d');
            $dateLabels[]    = $d->format('d M');
            $loginCounts[]   = $dailyLogins->get($label)?->count ?? 0;
        }

        return view('admin.reports.index', compact(
            'summary',
            'topCafes',
            'topSearches',
            'reviewTrend',
            'ratingDist',
            'dateLabels',
            'loginCounts',
            'period',
            'year',
            'month',
        ));
    }

    // ── Private helpers ────────────────────────────────────────────────────

    private function dateRange(string $period, int $year, int $month): array
    {
        return match ($period) {
            'weekly'  => [now()->startOfWeek(), now()->endOfWeek(), 7],
            'yearly'  => [Carbon::create($year)->startOfYear(), Carbon::create($year)->endOfYear(), 365],
            default   => [  // monthly
                Carbon::create($year, $month)->startOfMonth(),
                Carbon::create($year, $month)->endOfMonth(),
                Carbon::create($year, $month)->daysInMonth,
            ],
        };
    }
}
