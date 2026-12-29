<?php

namespace App\Filament\Resources\PageResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';
    protected static ?string $title = 'أقسام الصفحة';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('key')->label('المفتاح')->required(),
            Forms\Components\TextInput::make('title')->label('العنوان'),
            Forms\Components\TextInput::make('subtitle')->label('العنوان الفرعي'),
            Forms\Components\RichEditor::make('content')->label('المحتوى')->columnSpanFull(),
            Forms\Components\FileUpload::make('image')->label('الصورة')->disk('public')->directory('page-sections')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096),
            Forms\Components\FileUpload::make('background_image')->label('صورة الخلفية')->disk('public')->directory('page-sections/backgrounds')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096),
            Forms\Components\Repeater::make('buttons')->label('الأزرار')->schema([
                Forms\Components\TextInput::make('label')->label('النص'),
                Forms\Components\TextInput::make('route')->label('صفحة داخلية (مثل contact)'),
                Forms\Components\TextInput::make('url')->label('رابط خارجي')->rule('regex:~^(https?://|mailto:|tel:|/|#)~i'),
                Forms\Components\Select::make('variant')->label('النمط')->options(['primary' => 'رئيسي', 'secondary' => 'ثانوي'])->default('primary'),
            ])->columns(4)->columnSpanFull(),
            Forms\Components\KeyValue::make('settings')->label('الإعدادات')->columnSpanFull(),
            Forms\Components\Toggle::make('is_visible')->label('ظاهر')->default(true),
            Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')->label('المفتاح')->searchable(),
                Tables\Columns\TextColumn::make('title')->label('العنوان')->searchable(),
                Tables\Columns\IconColumn::make('is_visible')->label('ظاهر')->boolean(),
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