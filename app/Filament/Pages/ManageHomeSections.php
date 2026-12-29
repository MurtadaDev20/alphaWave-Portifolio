<?php

namespace App\Filament\Pages;

use App\Models\PageSection;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ManageHomeSections extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';
    protected static ?string $navigationGroup = 'الإعدادات';
    protected static ?string $navigationLabel = 'أقسام الرئيسية';
    protected static ?string $title = 'أقسام الصفحة الرئيسية';
    protected static string $view = 'filament.pages.manage-home-sections';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('update page') || auth()->user()?->can('manage_settings') || false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(PageSection::query()->whereNull('page_id'))
            ->columns([
                Tables\Columns\TextColumn::make('key')->label('المفتاح')->searchable(),
                Tables\Columns\TextColumn::make('title')->label('العنوان')->searchable(),
                Tables\Columns\TextColumn::make('subtitle')->label('العنوان الفرعي')->limit(40),
                Tables\Columns\IconColumn::make('is_visible')->label('ظاهر')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة قسم')->form($this->sectionForm())->mutateFormDataUsing(fn (array $data): array => array_merge($data, ['page_id' => null])),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل')->form($this->sectionForm()),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->orderBy('sort_order')->orderBy('id'));
    }

    private function sectionForm(): array
    {
        return [
            Forms\Components\TextInput::make('key')->label('المفتاح')->required(),
            Forms\Components\TextInput::make('title')->label('العنوان'),
            Forms\Components\TextInput::make('subtitle')->label('العنوان الفرعي'),
            Forms\Components\RichEditor::make('content')->label('المحتوى')->columnSpanFull(),
            Forms\Components\FileUpload::make('image')->label('الصورة')->disk('public')->directory('home-sections')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096),
            Forms\Components\FileUpload::make('background_image')->label('صورة الخلفية')->disk('public')->directory('home-sections/backgrounds')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096),
            Forms\Components\Repeater::make('buttons')->label('الأزرار')->schema([
                Forms\Components\TextInput::make('label')->label('النص'),
                Forms\Components\TextInput::make('route')->label('صفحة داخلية (مثل contact)'),
                Forms\Components\TextInput::make('url')->label('رابط خارجي')->rule('regex:~^(https?://|mailto:|tel:|/|#)~i'),
                Forms\Components\Select::make('variant')->label('النمط')->options(['primary' => 'رئيسي', 'secondary' => 'ثانوي'])->default('primary'),
            ])->columns(4)->columnSpanFull(),
            Forms\Components\Toggle::make('is_visible')->label('ظاهر')->default(true),
            Forms\Components\TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
        ];
    }
}