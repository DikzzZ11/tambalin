<?php

namespace App\Services;

use App\Enums\Platform;
use App\Models\Content;
use Illuminate\Support\Facades\Http;

/**
 * Mengambil data konten dari link URL TikTok / Instagram.
 *
 * - Metadata (judul, author, thumbnail) : lewat oEmbed.
 * - Metrik (suka, komentar, views)      : lewat API resmi (butuh token).
 *   oEmbed TIDAK mengembalikan jumlah like/komen/views.
 */
class ContentSyncService
{
    public function sync(Content $content): void
    {
        $this->syncMetadata($content);
        $this->syncMetrics($content);
    }

    public function syncMetadata(Content $content): void
    {
        $response = match ($content->platform) {
            Platform::Tiktok => Http::get('https://www.tiktok.com/oembed', ['url' => $content->url]),
            Platform::Instagram => Http::get('https://graph.facebook.com/v21.0/instagram_oembed', [
                'url' => $content->url,
                'access_token' => config('services.instagram.access_token'),
            ]),
        };

        if ($response->successful()) {
            $content->fill([
                'title' => $response->json('title') ?: $content->title,
                'author_name' => $response->json('author_name') ?: $content->author_name,
                'thumbnail_url' => $response->json('thumbnail_url') ?: $content->thumbnail_url,
            ])->save();
        }
    }

    public function syncMetrics(Content $content): void
    {
        if (! $content->platform_media_id) {
            return; // tanpa media id, metrik diisi manual lewat Filament
        }

        $metrics = match ($content->platform) {
            Platform::Instagram => $this->instagramMetrics($content->platform_media_id),
            Platform::Tiktok => $this->tiktokMetrics($content->platform_media_id),
        };

        if ($metrics) {
            $content->fill($metrics + ['last_synced_at' => now()])->save();
        }
    }

    /** Instagram Graph API (akun Business/Creator yang terhubung ke Meta App) */
    protected function instagramMetrics(string $mediaId): ?array
    {
        $token = config('services.instagram.access_token');

        $res = Http::get("https://graph.facebook.com/v21.0/{$mediaId}", [
            'fields' => 'like_count,comments_count',
            'access_token' => $token,
        ]);
        if ($res->failed()) {
            return null;
        }

        $views = Http::get("https://graph.facebook.com/v21.0/{$mediaId}/insights", [
            'metric' => 'views',
            'access_token' => $token,
        ])->json('data.0.values.0.value', 0);

        return [
            'likes_count' => $res->json('like_count', 0),
            'comments_count' => $res->json('comments_count', 0),
            'views_count' => $views,
        ];
    }

    /** TikTok Display API (butuh OAuth token akun TikTok pemilik video / mitra) */
    protected function tiktokMetrics(string $videoId): ?array
    {
        $res = Http::withToken(config('services.tiktok.access_token'))
            ->post('https://open.tiktokapis.com/v2/video/query/?fields=id,like_count,comment_count,view_count', [
                'filters' => ['video_ids' => [$videoId]],
            ]);

        $video = $res->json('data.videos.0');

        return $video ? [
            'likes_count' => $video['like_count'] ?? 0,
            'comments_count' => $video['comment_count'] ?? 0,
            'views_count' => $video['view_count'] ?? 0,
        ] : null;
    }
}
