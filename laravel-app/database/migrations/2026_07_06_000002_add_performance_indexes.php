<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->index(['workshop_id', 'booking_date', 'status'], 'idx_bookings_ws_date_status');
                $table->index(['user_id', 'status'], 'idx_bookings_user_status');
            });
        }

        if (Schema::hasTable('transactions')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->index(['status', 'created_at'], 'idx_tx_status_created');
            });
        }

        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->index(['workshop_id', 'created_at'], 'idx_reviews_ws_created');
            });
        }

        if (Schema::hasTable('workshops')) {
            Schema::table('workshops', function (Blueprint $table) {
                $table->index(['city_id', 'is_active'], 'idx_workshops_city_active');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropIndex('idx_bookings_ws_date_status');
                $table->dropIndex('idx_bookings_user_status');
            });
        }

        if (Schema::hasTable('transactions')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropIndex('idx_tx_status_created');
            });
        }

        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropIndex('idx_reviews_ws_created');
            });
        }

        if (Schema::hasTable('workshops')) {
            Schema::table('workshops', function (Blueprint $table) {
                $table->dropIndex('idx_workshops_city_active');
            });
        }
    }
};
