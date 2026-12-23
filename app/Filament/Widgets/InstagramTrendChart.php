<?php

namespace App\Filament\Widgets;

use App\Enums\Platform;
use App\Filament\Support\PlatformTrendChart;

class InstagramTrendChart extends PlatformTrendChart
{
    protected static ?int $sort = 3;
    
    protected static ?string $heading = 'Instagram - Konten User Aplikasi';

    protected function platform(): Platform
    {
        return Platform::Instagram;
    }
}
