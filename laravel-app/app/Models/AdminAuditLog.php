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
