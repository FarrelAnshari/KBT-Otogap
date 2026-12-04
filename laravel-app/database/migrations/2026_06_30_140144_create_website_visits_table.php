<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_address')->nullable();
            $table->string('page')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('visited_at')->nullable();
            $table->timestamps();

            $table->index(['visited_at']);
            $table->index(['page']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_visits');
    }
};