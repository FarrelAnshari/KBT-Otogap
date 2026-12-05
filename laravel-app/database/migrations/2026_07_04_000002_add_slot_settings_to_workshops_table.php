<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->unsignedTinyInteger('max_bookings_per_slot')->default(2)->after('opening_hours');
            $table->json('closed_dates')->nullable()->after('max_bookings_per_slot');
        });
    }

    public function down(): void
    {
        Schema::table('workshops', function (Blueprint $table) {
            $table->dropColumn(['max_bookings_per_slot', 'closed_dates']);
        });
    }
};
