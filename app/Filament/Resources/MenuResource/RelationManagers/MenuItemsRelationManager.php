<?php

namespace App\Filament\Resources\MenuResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MenuItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'allItems';
    protected static ?string $title = 'عناصر القائمة';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('parent_id')
                ->label('العنصر الأب')
                ->options(fn (): array => $this->getOwnerRecord()->allItems()->pluck('title', 'id')->all())
                ->searchable()
                ->preload(),
            Forms\Components\TextInput::make('title')->label('العنوان')->required(),
            Forms\Components\TextInput::make('url')->label('الرابط')->rule('regex:~^(https?://|mailto:|tel:|/|#)~i'),
            Forms\Components\TextInput::make('route_name')->label('اسم المسار'),
            Forms\Components\Select::make('target')->label('طريقة الفتح')->options(['_self' => 'نفس النافذة', '_blank' => 'نافذة جديدة'])->default('_self'),
            Forms\Components\TextInput::make('icon')->label('الأيقونة'),
            Forms\Components\Toggle::make('is_visible')->label('ظاهر')->default(true),
            Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('parent')->orderBy('parent_id')->orderBy('sort_order'))
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('العنوان')->searchable(),
                Tables\Columns\TextColumn::make('parent.title')->label('العنصر الأب'),
                Tables\Columns\TextColumn::make('url')->label('الرابط')->rule('regex:~^(https?://|mailto:|tel:|/|#)~i')->limit(35),
                Tables\Columns\IconColumn::make('is_visible')->label('ظاهر')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()->label('إضافة')])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ]);
    }
}