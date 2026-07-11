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
        return [
            Stat::make('إجمالي المشاريع', Project::count())->icon('heroicon-o-briefcase'),
            Stat::make('المشاريع المنشورة', Project::where('is_published', true)->count())->icon('heroicon-o-check-circle'),
            Stat::make('الخدمات', Service::count())->icon('heroicon-o-sparkles'),
            Stat::make('الأنظمة', System::count())->icon('heroicon-o-window'),
            Stat::make('طلبات مشاريع جديدة', ProjectRequest::where('status', 'new')->count())->icon('heroicon-o-inbox-stack')->color('warning'),
            Stat::make('رسائل غير مقروءة', ContactMessage::where('is_read', false)->where('is_archived', false)->count())->icon('heroicon-o-envelope')->color('danger'),
        ];
    }
}