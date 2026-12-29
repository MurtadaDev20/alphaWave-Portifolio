<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProjectRequestResource;
use App\Models\ProjectRequest;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestProjectRequestsWidget extends BaseWidget
{
    protected static ?string $heading = 'أحدث طلبات المشاريع';
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', ProjectRequest::class) ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ProjectRequest::query()->latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('reference_number')->label('المرجع'),
                Tables\Columns\TextColumn::make('full_name')->label('العميل')->searchable(),
                Tables\Columns\TextColumn::make('project_type')->label('نوع المشروع'),
                Tables\Columns\TextColumn::make('status')->label('الحالة')->badge(),
                Tables\Columns\TextColumn::make('created_at')->label('أضيف في')->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')->label('عرض')->url(fn (ProjectRequest $record): string => ProjectRequestResource::getUrl('view', ['record' => $record])),
            ]);
    }
}