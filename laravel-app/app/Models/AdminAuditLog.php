<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AdminAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'action',
        'target_type',
        'target_id',
        'description',
        'ip_address',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Apply optional filters: action (exact or prefix like "category"), q (description/ip search),
     * admin_id, from/to (Y-m-d, inclusive).
     *
     * @param \Illuminate\Database\Eloquent\Builder<AdminAuditLog> $query
     * @param array<string, mixed> $filters
     */
    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['action'])) {
            $action = (string) $filters['action'];
            $query->where(function ($q) use ($action) {
                $q->where('action', $action)->orWhere('action', 'like', $action . '.%');
            });
        }

        if (!empty($filters['admin_id'])) {
            $query->where('admin_id', (int) $filters['admin_id']);
        }

        if (!empty($filters['q'])) {
            $term = '%' . trim((string) $filters['q']) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('description', 'like', $term)->orWhere('ip_address', 'like', $term);
            });
        }

        if (!empty($filters['from'])) {
            $query->whereDate('created_at', '>=', (string) $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('created_at', '<=', (string) $filters['to']);
        }

        return $query;
    }

    public static function actionGroup(string $action): string
    {
        return explode('.', $action)[0] ?: $action;
    }

    public static function actionBadgeColor(string $action): string
    {
        return match (true) {
            str_ends_with($action, '.delete') => 'red',
            str_ends_with($action, '.create') => 'green',
            str_ends_with($action, '.update'), str_ends_with($action, '.verify') => 'blue',
            default => 'gray',
        };
    }

    public static function record(
        string $action,
        string $description,
        ?string $targetType = null,
        ?int $targetId = null
    ): void {
        try {
            if (!Schema::hasTable('admin_audit_logs')) {
                return;
            }

            self::create([
                'admin_id' => auth()->id(),
                'action' => $action,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'description' => $description,
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            // Audit logging must never block admin workflows if table is not yet migrated
        }
    }
}
