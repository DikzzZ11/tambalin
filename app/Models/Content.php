<?php

namespace App\Models;

use App\Enums\Platform;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Content extends Model
{
    use HasFactory;

    protected $fillable = [
        'platform', 'source_type', 'url', 'platform_media_id', 'media_type',
        'mitra_id', 'user_id', 'title', 'caption', 'author_name', 'thumbnail_url',
        'posted_at', 'likes_count', 'comments_count', 'views_count', 'last_synced_at',
    ];

    protected $casts = [
        'platform' => Platform::class,
        'posted_at' => 'datetime',
        'last_synced_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Platform & asal konten otomatis dari URL
        static::saving(function (Content $content) {
            if ($platform = Platform::fromUrl($content->url)) {
                $content->platform = $platform;
                $content->source_type = $platform->sourceType();
            }
        });

        // Simpan snapshot harian setiap metrik berubah (untuk grafik tren)
        static::saved(function (Content $content) {
            $content->snapshots()->updateOrCreate(
                ['captured_on' => today()->toDateString()],
                [
                    'likes' => $content->likes_count,
                    'comments' => $content->comments_count,
                    'views' => $content->views_count,
                ],
            );
        });
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(ContentSnapshot::class);
    }
}
