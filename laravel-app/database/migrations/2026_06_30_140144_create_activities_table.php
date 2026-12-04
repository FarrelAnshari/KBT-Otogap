<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // This migration is intentionally empty - activities table already exists
        // from the 2024_01_01_000001_create_activities_table.php migration
    }

    public function down(): void
    {
        // No action needed - table created by earlier migration
    }
};