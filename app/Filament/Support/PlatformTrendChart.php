<?php

namespace App\Filament\Support;

use App\Enums\Platform;
use App\Models\ContentSnapshot;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

abstract class PlatformTrendChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $maxHeight = '320px';

    abstract protected function platform(): Platform;

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $start = Carbon::parse($this->filters['startDate'] ?? now()->subDays(29))->toDateString();
        $end = Carbon::parse($this->filters['endDate'] ?? now())->toDateString();

        $rows = ContentSnapshot::query()
            ->join('contents', 'contents.id', '=', 'content_snapshots.content_id')
            ->where('contents.platform', $this->platform()->value)
            ->whereBetween('captured_on', [$start, $end])
            ->groupBy('captured_on')
            ->orderBy('captured_on')
            ->selectRaw('captured_on, SUM(likes) as likes, SUM(comments) as comments, SUM(views) as views')
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => Carbon::parse($r->captured_on)->format('d M'))->all(),
            'datasets' => [
                [
                    'label' => 'Suka',
                    'data' => $rows->pluck('likes')->map(fn ($v) => (int) $v)->all(),
                    'borderColor' => '#ef4444',
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Komentar',
                    'data' => $rows->pluck('comments')->map(fn ($v) => (int) $v)->all(),
                    'borderColor' => '#f59e0b',
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Views',
                    'data' => $rows->pluck('views')->map(fn ($v) => (int) $v)->all(),
                    'borderColor' => $this->platform()->chartColor(),
                    'yAxisID' => 'y1', // views di sumbu kanan karena skalanya jauh lebih besar
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['position' => 'left', 'beginAtZero' => true],
                'y1' => ['position' => 'right', 'beginAtZero' => true, 'grid' => ['drawOnChartArea' => false]],
            ],
        ];
    }
}
