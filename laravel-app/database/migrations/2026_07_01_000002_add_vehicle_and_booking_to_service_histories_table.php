<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_histories', function (Blueprint $table) {
            $table->foreignId('vehicle_id')->nullable()->after('workshop_id')->constrained()->nullOnDelete();
            $table->foreignId('booking_id')->nullable()->after('vehicle_id')->constrained()->nullOnDelete();
            $table->date('next_service_date')->nullable()->after('service_date');
        });
    }

    public function down(): void
    {
        Schema::table('service_histories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('booking_id');
            $table->dropConstrainedForeignId('vehicle_id');
            $table->dropColumn('next_service_date');
        });
    }
};
