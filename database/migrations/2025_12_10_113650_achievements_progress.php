<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('achievement_progress', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel achievements
            $table->foreignId('achievement_id')->constrained('achievements')->onDelete('cascade');

            $table->boolean('is_completed')->default(false);

            // Laravel otomatis buat created_at & updated_at. 
            // updated_at bisa kamu pakai sebagai pengganti completed_at.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements_progress');
    }
};
