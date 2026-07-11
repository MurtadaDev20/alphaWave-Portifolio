<?php

namespace App\Filament\Resources\ProjectRequestResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class NotesRelationManager extends RelationManager
{
    protected static string $relationship = 'notes';
    protected static ?string $title = 'ملاحظات الطلب';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('note')->label('الملاحظة')->required()->columnSpanFull(),
            Forms\Components\Toggle::make('is_internal')->label('داخلية')->default(true),
            Forms\Components\Hidden::make('user_id')->default(fn () => auth()->id()),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('المستخدم'),
                Tables\Columns\TextColumn::make('note')->label('الملاحظة')->limit(80),
                Tables\Columns\IconColumn::make('is_internal')->label('داخلية')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->label('أضيفت في')->dateTime()->sortable(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()->label('إضافة ملاحظة')])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}