<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CounterResource\Pages;
use App\Models\Counter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CounterResource extends Resource
{
    protected static ?string $model = Counter::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'المحتوى';
    protected static ?string $navigationLabel = 'العدادات';
    protected static ?string $modelLabel = 'عداد';
    protected static ?string $pluralModelLabel = 'العدادات';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('البيانات')->columns(2)->schema([
                Forms\Components\TextInput::make('key')->label('المفتاح')->required(),
                Forms\Components\TextInput::make('label')->label('التسمية')->required(),
                Forms\Components\TextInput::make('value')->label('القيمة')->required(),
                Forms\Components\TextInput::make('suffix')->label('اللاحقة'),
                Forms\Components\TextInput::make('icon')->label('الأيقونة'),
                Forms\Components\Toggle::make('is_visible')->label('ظاهر')->default(true),
                Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('التسمية')->searchable(),
                Tables\Columns\TextColumn::make('value')->label('القيمة'),
                Tables\Columns\IconColumn::make('is_visible')->label('ظاهر')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('أضيف في')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCounters::route('/'),
            'create' => Pages\CreateCounter::route('/create'),
            'view' => Pages\ViewCounter::route('/{record}'),
            'edit' => Pages\EditCounter::route('/{record}/edit'),
        ];
    }
}
