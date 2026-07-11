<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LinksRelationManager extends RelationManager
{
    protected static string $relationship = 'links';
    protected static ?string $title = 'روابط المشروع';
    protected static ?string $modelLabel = 'رابط';
    protected static ?string $pluralModelLabel = 'الروابط';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('label')->label('التسمية')->required(),
            Forms\Components\TextInput::make('url')->label('الرابط')->url()->required(),
            Forms\Components\Select::make('type')->label('النوع')->options([
                'external' => 'خارجي',
                'demo' => 'تجريبي',
                'source' => 'مصدر',
                'download' => 'تحميل',
            ])->default('external')->required(),
            Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('التسمية')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('النوع')->badge(),
                Tables\Columns\TextColumn::make('url')->label('الرابط')->limit(40),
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