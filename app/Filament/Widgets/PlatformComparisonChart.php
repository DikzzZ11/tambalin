<?php

namespace App\Filament\Widgets;

use App\Enums\Platform;
use App\Models\Content;
use Filament\Widgets\ChartWidget;

class PlatformComparisonChart extends ChartWidget
{
    protected static ?int $sort = 4;
    protected static ?string $heading = 'Perbandingan TikTok vs Instagram';
    protected int|string|array $columnSpan = 2;
    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $totals = Content::query()
            ->selectRaw('platform, SUM(likes_count) l, SUM(comments_count) c, SUM(views_count) v')
            ->groupBy('platform')->get()->keyBy(fn ($r) => $r->platform->value);

        $series = fn (Platform $p) => [
            (int) ($totals[$p->value]->l ?? 0),
            (int) ($totals[$p->value]->c ?? 0),
            (int) ($totals[$p->value]->v ?? 0),
        ];

        return [
            'labels' => ['Suka', 'Komentar', 'Views'],
            'datasets' => [
                ['label' => 'TikTok', 'data' => $series(Platform::Tiktok), 'backgroundColor' => Platform::Tiktok->chartColor()],
                ['label' => 'Instagram', 'data' => $series(Platform::Instagram), 'backgroundColor' => Platform::Instagram->chartColor()],
            ],
        ];
    }
}
