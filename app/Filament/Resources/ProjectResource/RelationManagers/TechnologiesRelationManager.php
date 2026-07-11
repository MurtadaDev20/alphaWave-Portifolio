<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class TechnologiesRelationManager extends RelationManager
{
    protected static string $relationship = 'technologies';
    protected static ?string $title = 'التقنيات';
    protected static ?string $modelLabel = 'تقنية';
    protected static ?string $pluralModelLabel = 'التقنيات';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')->label('الشعار')->disk('public'),
                Tables\Columns\TextColumn::make('name')->label('الاسم')->searchable(),
                Tables\Columns\IconColumn::make('is_published')->label('منشور')->boolean(),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()->label('ربط تقنية')->preloadRecordSelect()->recordSelectSearchColumns(['name']),
            ])
            ->actions([
                Tables\Actions\DetachAction::make()->label('فصل'),
            ]);
    }
}