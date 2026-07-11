<?php

namespace App\Filament\Widgets;

use App\Models\ProjectRequest;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ProjectsChartWidget extends ChartWidget
{
    protected static ?string $heading = 'طلبات المشاريع حسب الشهر';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn (int $monthsAgo): Carbon => now()->startOfMonth()->subMonths($monthsAgo));
        $counts = $months->map(fn (Carbon $month): int => ProjectRequest::whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->count());

        return [
            'datasets' => [
                [
                    'label' => 'طلبات المشاريع',
                    'data' => $counts->all(),
                    'borderColor' => '#55C878',
                    'backgroundColor' => '#55C87833',
                ],
            ],
            'labels' => $months->map(fn (Carbon $month): string => $month->format('Y-m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}