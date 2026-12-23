<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ContentStatsOverview;
use App\Filament\Widgets\InstagramTrendChart;
use App\Filament\Widgets\PlatformComparisonChart;
use App\Filament\Widgets\TiktokTrendChart;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Form $form): Form
    {
        return $form->schema([
            Section::make()->schema([
                DatePicker::make('startDate')->label('Dari tanggal')->default(now()->subDays(29)),
                DatePicker::make('endDate')->label('Sampai tanggal')->default(now()),
            ])->columns(2),
        ]);
    }

    public function getWidgets(): array
    {
        return [
            ContentStatsOverview::class,
            TiktokTrendChart::class,
            InstagramTrendChart::class,
            PlatformComparisonChart::class,
        ];
    }

    public function getColumns(): int|string|array
    {
        return 2;
    }
}