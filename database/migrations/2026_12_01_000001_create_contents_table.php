<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();

            // tiktok = konten mitra bengkel | instagram = konten user aplikasi
            $table->enum('platform', ['tiktok', 'instagram'])->index();
            $table->enum('source_type', ['mitra_bengkel', 'user_aplikasi'])->index();

            $table->string('url', 500)->unique();          // link TikTok / Instagram
            $table->string('platform_media_id')->nullable(); // id media (untuk sync API)
            $table->enum('media_type', ['video', 'photo'])->default('video');

            // Relasi ke data aplikasi Tambalin (opsional, isi salah satu)
            $table->unsignedBigInteger('mitra_id')->nullable()->index(); // bengkel mitra
            $table->unsignedBigInteger('user_id')->nullable()->index();  // pengguna aplikasi

            $table->string('title')->nullable();
            $table->text('caption')->nullable();
            $table->string('author_name')->nullable();
            $table->string('thumbnail_url', 1000)->nullable();
            $table->timestamp('posted_at')->nullable()->index();

            // Metrik terbaru
            $table->unsignedBigInteger('likes_count')->default(0);
            $table->unsignedBigInteger('comments_count')->default(0);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamp('last_synced_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
