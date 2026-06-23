<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'properties',
        'ip_address',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $action,
        ?int $userId = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $properties = []
    ): ?self {
        // Skip logging for guests without user_id — still log with null user_id
        return self::create([
            'user_id'      => $userId,
            'action'       => $action,
            'subject_type' => $subjectType,
            'subject_id'   => $subjectId,
            'properties'   => $properties ?: null,
            'ip_address'   => request()->ip(),
        ]);
    }

    public static function dailyCount(string $action, int $days = 30): \Illuminate\Support\Collection
    {
        return self::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('action', $action)
            ->where('created_at', '>=', now()->subDays($days))
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get();
    }
}