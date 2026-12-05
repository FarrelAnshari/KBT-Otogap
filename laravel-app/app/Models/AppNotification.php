<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AppNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create an in-app notification safely without breaking primary flows if schema is unavailable.
     */
    public static function notify(int $userId, string $title, string $message, ?string $link = null, string $type = 'info'): ?self
    {
        try {
            if (!Schema::hasTable('app_notifications')) {
                return null;
            }

            return self::create([
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'link' => $link,
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
