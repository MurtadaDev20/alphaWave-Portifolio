<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialLinkResource\Pages;
use App\Models\SocialLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;
    protected static ?string $navigationIcon = 'heroicon-o-share';
    protected static ?string $navigationGroup = 'التواصل';
    protected static ?string $navigationLabel = 'روابط التواصل';
    protected static ?string $modelLabel = 'رابط تواصل';
    protected static ?string $pluralModelLabel = 'روابط التواصل';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('البيانات')->columns(2)->schema([
                Forms\Components\TextInput::make('platform')->label('المنصة')->required(),
                Forms\Components\TextInput::make('url')->label('الرابط')->url()->required(),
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
                Tables\Columns\TextColumn::make('platform')->label('المنصة')->searchable(),
                Tables\Columns\TextColumn::make('url')->label('الرابط')->limit(40),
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
            'index' => Pages\ListSocialLinks::route('/'),
            'create' => Pages\CreateSocialLink::route('/create'),
            'view' => Pages\ViewSocialLink::route('/{record}'),
            'edit' => Pages\EditSocialLink::route('/{record}/edit'),
        ];
    }
}
