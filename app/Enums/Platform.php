<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Platform: string implements HasLabel, HasColor
{
    case Tiktok = 'tiktok';
    case Instagram = 'instagram';

    public function getLabel(): string
    {
        return match ($this) {
            self::Tiktok => 'TikTok',
            self::Instagram => 'Instagram',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Tiktok => 'danger',
            self::Instagram => 'primary',
        };
    }

    /** Asal konten: TikTok = mitra bengkel, Instagram = user aplikasi */
    public function sourceType(): string
    {
        return match ($this) {
            self::Tiktok => 'mitra_bengkel',
            self::Instagram => 'user_aplikasi',
        };
    }

    public function sourceLabel(): string
    {
        return match ($this) {
            self::Tiktok => 'Konten Mitra Bengkel',
            self::Instagram => 'Konten User Aplikasi',
        };
    }

    public function chartColor(): string
    {
        return match ($this) {
            self::Tiktok => '#ffffff',
            self::Instagram => '#F77737',
        };
    }

    public static function fromUrl(?string $url): ?self
    {
        $host = strtolower((string) parse_url((string) $url, PHP_URL_HOST));

        return match (true) {
            str_contains($host, 'tiktok.com') => self::Tiktok,
            str_contains($host, 'instagram.com') => self::Instagram,
            default => null,
        };
    }
}
