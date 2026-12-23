<?php

namespace App\Filament\Widgets;

use App\Enums\Platform;
use App\Filament\Support\PlatformTrendChart;

class TiktokTrendChart extends PlatformTrendChart
{

    protected static ?int $sort = 2;

    protected static ?string $heading = 'TikTok - Konten Mitra Bengkel';

    protected function platform(): Platform
    {
        return Platform::Tiktok;

        
    }

    
}
