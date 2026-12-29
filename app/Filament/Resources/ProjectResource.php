<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'المشاريع';
    protected static ?string $navigationLabel = 'المشاريع';
    protected static ?string $modelLabel = 'مشروع';
    protected static ?string $pluralModelLabel = 'المشاريع';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات المشروع')->columns(2)->schema([
                Forms\Components\TextInput::make('name')->label('اسم المشروع')->required()->maxLength(255),
                Forms\Components\TextInput::make('slug')->label('الرابط المختصر')->required()->unique(ignoreRecord: true)->maxLength(255),
                Forms\Components\Select::make('category_id')->label('التصنيف')->relationship('category', 'name')->searchable()->preload(),
                Forms\Components\Select::make('status')->label('الحالة')->options([
                    'planning' => 'تخطيط',
                    'in_progress' => 'قيد التنفيذ',
                    'completed' => 'مكتمل',
                    'on_hold' => 'متوقف مؤقتا',
                    'archived' => 'مؤرشف',
                ])->required(),
                Forms\Components\Textarea::make('short_description')->label('وصف مختصر')->columnSpanFull(),
                Forms\Components\RichEditor::make('description')->label('الوصف')->columnSpanFull(),
                Forms\Components\RichEditor::make('problem')->label('المشكلة')->columnSpanFull(),
                Forms\Components\RichEditor::make('solution')->label('الحل')->columnSpanFull(),
                Forms\Components\TagsInput::make('goals')->label('الأهداف')->columnSpanFull(),
                Forms\Components\RichEditor::make('results')->label('النتائج')->columnSpanFull(),
            ]),
            Forms\Components\Section::make('العميل والروابط')->columns(3)->schema([
                Forms\Components\TextInput::make('client_name')->label('اسم العميل'),
                Forms\Components\Toggle::make('show_client_name')->label('إظهار اسم العميل')->default(true),
                Forms\Components\TextInput::make('duration')->label('المدة'),
                Forms\Components\DatePicker::make('start_date')->label('تاريخ البداية'),
                Forms\Components\DatePicker::make('end_date')->label('تاريخ النهاية'),
                Forms\Components\TextInput::make('live_url')->label('رابط مباشر')->url(),
                Forms\Components\TextInput::make('demo_url')->label('رابط تجريبي')->url(),
                Forms\Components\TextInput::make('github_url')->label('رابط GitHub')->url(),
                Forms\Components\TextInput::make('video_url')->label('رابط الفيديو')->url(),
                Forms\Components\TextInput::make('demo_username')->label('اسم مستخدم التجربة'),
                Forms\Components\TextInput::make('demo_password')->label('كلمة مرور التجربة'),
            ]),
            Forms\Components\Section::make('النشر و SEO')->columns(3)->schema([
                Forms\Components\Toggle::make('is_featured')->label('مميز'),
                Forms\Components\Toggle::make('is_published')->label('منشور')->default(true),
                Forms\Components\TextInput::make('sort_order')->label('ترتيب العرض')->numeric()->default(0),
                Forms\Components\TextInput::make('seo_title')->label('عنوان SEO'),
                Forms\Components\Textarea::make('seo_description')->label('وصف SEO'),
                Forms\Components\TextInput::make('seo_keywords')->label('كلمات SEO'),
                Forms\Components\FileUpload::make('og_image')->label('صورة المشاركة')->disk('public')->directory('projects/seo')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('اسم المشروع')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->label('التصنيف')->sortable(),
                Tables\Columns\TextColumn::make('status')->label('الحالة')->badge()->formatStateUsing(fn (?string $state): string => match ($state) {
                    'planning' => 'تخطيط',
                    'in_progress' => 'قيد التنفيذ',
                    'completed' => 'مكتمل',
                    'on_hold' => 'متوقف مؤقتا',
                    'archived' => 'مؤرشف',
                    default => $state ?? '-',
                }),
                Tables\Columns\IconColumn::make('is_featured')->label('مميز')->boolean(),
                Tables\Columns\IconColumn::make('is_published')->label('منشور')->boolean(),
                Tables\Columns\TextColumn::make('views_count')->label('المشاهدات')->sortable(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('أضيف في')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()->label('المحذوفات'),
                Tables\Filters\TernaryFilter::make('is_published')->label('منشور'),
                Tables\Filters\TernaryFilter::make('is_featured')->label('مميز'),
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
            ])
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ImagesRelationManager::class,
            RelationManagers\FeaturesRelationManager::class,
            RelationManagers\LinksRelationManager::class,
            RelationManagers\TechnologiesRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'view' => Pages\ViewProject::route('/{record}'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
