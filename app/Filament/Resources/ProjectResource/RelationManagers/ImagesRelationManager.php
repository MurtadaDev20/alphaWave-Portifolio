<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';
    protected static ?string $title = 'صور المشروع';
    protected static ?string $modelLabel = 'صورة';
    protected static ?string $pluralModelLabel = 'الصور';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('path')->label('الصورة')->disk('public')->directory('projects/images')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)->required(),
            Forms\Components\TextInput::make('title')->label('العنوان'),
            Forms\Components\Textarea::make('description')->label('الوصف'),
            Forms\Components\TextInput::make('alt_text')->label('النص البديل'),
            Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
            Forms\Components\Toggle::make('is_primary')->label('الصورة الرئيسية'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('path')->label('الصورة')->disk('public'),
                Tables\Columns\TextColumn::make('title')->label('العنوان')->searchable(),
                Tables\Columns\IconColumn::make('is_primary')->label('رئيسية')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()->label('إضافة')])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->defaultSort('sort_order');
    }
}