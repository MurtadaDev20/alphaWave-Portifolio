<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SystemResource\Pages;
use App\Filament\Resources\SystemResource\RelationManagers;
use App\Models\System;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Table;

class SystemResource extends Resource
{
    protected static ?string $model = System::class;
    protected static ?string $navigationIcon = 'heroicon-o-window';
    protected static ?string $navigationGroup = 'المحتوى';
    protected static ?string $navigationLabel = 'الأنظمة';
    protected static ?string $modelLabel = 'نظام';
    protected static ?string $pluralModelLabel = 'الأنظمة';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('البيانات')->columns(2)->schema([
                Forms\Components\TextInput::make('name')->label('الاسم')->required(),
                Forms\Components\TextInput::make('slug')->label('الرابط المختصر')->required()->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('icon')->label('الأيقونة'),
                Forms\Components\FileUpload::make('image')->label('الصورة')->disk('public')->directory('systems')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096),
                Forms\Components\Textarea::make('short_description')->label('وصف مختصر')->columnSpanFull(),
                Forms\Components\RichEditor::make('description')->label('الوصف')->columnSpanFull(),
                Forms\Components\TagsInput::make('features')->label('مميزات مختصرة')->columnSpanFull(),
                Forms\Components\TagsInput::make('target_audiences')->label('الفئات المستهدفة')->columnSpanFull(),
                Forms\Components\Select::make('status')->label('الحالة')->options(['available' => 'متاح', 'coming_soon' => 'قريبا', 'beta' => 'تجريبي'])->default('available'),
                Forms\Components\Toggle::make('is_published')->label('منشور')->default(true),
                Forms\Components\Toggle::make('is_featured')->label('مميز'),
                Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
                Forms\Components\TextInput::make('seo_title')->label('عنوان SEO'),
                Forms\Components\Textarea::make('seo_description')->label('وصف SEO'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('status')->label('الحالة')->badge(),
                Tables\Columns\IconColumn::make('is_featured')->label('مميز')->boolean(),
                Tables\Columns\IconColumn::make('is_published')->label('منشور')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('أضيف في')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()->label('المحذوفات'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
                Tables\Actions\RestoreAction::make()->label('استعادة'),
                Tables\Actions\ForceDeleteAction::make()->label('حذف نهائي'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف'),
                    Tables\Actions\RestoreBulkAction::make()->label('استعادة'),
                    Tables\Actions\ForceDeleteBulkAction::make()->label('حذف نهائي'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\FeaturesRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSystems::route('/'),
            'create' => Pages\CreateSystem::route('/create'),
            'view' => Pages\ViewSystem::route('/{record}'),
            'edit' => Pages\EditSystem::route('/{record}/edit'),
        ];
    }
}
