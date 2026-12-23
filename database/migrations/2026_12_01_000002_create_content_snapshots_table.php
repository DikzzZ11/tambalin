<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Riwayat harian metrik, dipakai untuk grafik tren
    public function up(): void
    {
        Schema::create('content_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_id')->constrained('contents')->cascadeOnDelete();
            $table->date('captured_on')->index();
            $table->unsignedBigInteger('likes')->default(0);
            $table->unsignedBigInteger('comments')->default(0);
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();

            $table->unique(['content_id', 'captured_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_snapshots');
    }
};
