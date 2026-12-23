<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 8) as $i) {
            $this->make("https://www.tiktok.com/@bengkel{$i}/video/7{$i}00000000001", 'video', $i, null);
        }
        foreach (range(1, 8) as $i) {
            $this->make("https://www.instagram.com/reel/DemoReel{$i}/", $i % 2 ? 'video' : 'photo', null, $i);
        }
    }

    private function make(string $url, string $type, ?int $mitra, ?int $user): void
    {
        $content = Content::create([
            'url' => $url, 'media_type' => $type, 'mitra_id' => $mitra, 'user_id' => $user,
            'title' => 'Konten demo ' . ($mitra ?? $user), 'author_name' => $mitra ? "bengkel{$mitra}" : "user{$user}",
            'posted_at' => now()->subDays(rand(5, 28)),
            'likes_count' => 0, 'comments_count' => 0, 'views_count' => 0,
        ]);

        // Riwayat 30 hari agar grafik terisi
        $l = $c = $v = 0;
        foreach (range(29, 0) as $d) {
            $l += rand(5, 60); $c += rand(0, 12); $v += rand(100, 1500);
            $content->snapshots()->updateOrCreate(
                ['captured_on' => now()->subDays($d)->toDateString()],
                ['likes' => $l, 'comments' => $c, 'views' => $v],
            );
        }
        $content->updateQuietly(['likes_count' => $l, 'comments_count' => $c, 'views_count' => $v]);
    }
}
