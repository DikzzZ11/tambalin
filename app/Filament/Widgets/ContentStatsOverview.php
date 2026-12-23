<?php

namespace App\Filament\Widgets;

use App\Enums\Platform;
use App\Models\Content;
use Carbon\Carbon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;
    
    protected int|string|array $columnSpan = 2;

    protected function getStats(): array
    {
        $start = Carbon::parse($this->filters['startDate'] ?? now()->subDays(29))->startOfDay();
        $end = Carbon::parse($this->filters['endDate'] ?? now())->endOfDay();

        $stats = [];
        foreach ([Platform::Tiktok, Platform::Instagram] as $platform) {
            $q = Content::where('platform', $platform)
                ->whereRaw('COALESCE(posted_at, created_at) BETWEEN ? AND ?', [$start, $end]);

            $stats[] = Stat::make($platform->getLabel() . ' - Total Konten', number_format($q->count()))
                ->description($platform->sourceLabel())->color($platform->getColor());
            $stats[] = Stat::make('Suka', number_format($q->sum('likes_count')))
                ->description($platform->getLabel())->color($platform->getColor());
            $stats[] = Stat::make('Komentar', number_format($q->sum('comments_count')))
                ->description($platform->getLabel())->color($platform->getColor());
            $stats[] = Stat::make('Views', number_format($q->sum('views_count')))
                ->description($platform->getLabel())->color($platform->getColor());
        }

        return $stats;
    }

    protected function getColumns(): int
    {
        return 4;
    }
}