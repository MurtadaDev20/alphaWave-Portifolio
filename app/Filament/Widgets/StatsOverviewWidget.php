<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\ProjectRequest;
use App\Models\Service;
use App\Models\System;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return array_values(array_filter([
            Stat::make('إجمالي المشاريع', Project::count())->icon('heroicon-o-briefcase'),
            Stat::make('المشاريع المنشورة', Project::where('is_published', true)->count())->icon('heroicon-o-check-circle'),
            Stat::make('الخدمات', Service::count())->icon('heroicon-o-sparkles'),
            Stat::make('الأنظمة', System::count())->icon('heroicon-o-window'),
            auth()->user()->can('viewAny', ProjectRequest::class) ? Stat::make('طلبات مشاريع جديدة', ProjectRequest::where('status', 'new')->count())->icon('heroicon-o-inbox-stack')->color('warning') : null,
            auth()->user()->can('viewAny', ContactMessage::class) ? Stat::make('رسائل غير مقروءة', ContactMessage::where('is_read', false)->where('is_archived', false)->count())->icon('heroicon-o-envelope')->color('danger') : null,
        ]));
    }
}