<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_histories', function (Blueprint $table) {
            $table->unsignedInteger('odometer_km')->nullable()->after('cost');
            $table->json('inspection_report')->nullable()->after('odometer_km');
            $table->text('mechanic_notes')->nullable()->after('inspection_report');
        });
    }

    public function down(): void
    {
        Schema::table('service_histories', function (Blueprint $table) {
            $table->dropColumn(['odometer_km', 'inspection_report', 'mechanic_notes']);
        });
    }
};
