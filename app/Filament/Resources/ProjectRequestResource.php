<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectRequestResource\Pages;
use App\Filament\Resources\ProjectRequestResource\RelationManagers;
use App\Models\ProjectRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectRequestResource extends Resource
{
    protected static ?string $model = ProjectRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-inbox-stack';
    protected static ?string $navigationGroup = 'الطلبات';
    protected static ?string $navigationLabel = 'طلبات المشاريع';
    protected static ?string $modelLabel = 'طلب مشروع';
    protected static ?string $pluralModelLabel = 'طلبات المشاريع';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات العميل')->columns(3)->schema([
                Forms\Components\TextInput::make('reference_number')->label('رقم المرجع')->disabled(),
                Forms\Components\TextInput::make('full_name')->label('الاسم الكامل')->required(),
                Forms\Components\TextInput::make('company_name')->label('الشركة'),
                Forms\Components\TextInput::make('phone')->label('الهاتف')->required(),
                Forms\Components\TextInput::make('whatsapp')->label('واتساب'),
                Forms\Components\TextInput::make('email')->label('البريد الإلكتروني')->email()->required(),
                Forms\Components\Select::make('assigned_to')->label('المسؤول')->relationship('assignee', 'name')->searchable()->preload(),
            ]),
            Forms\Components\Section::make('تفاصيل الطلب')->columns(3)->schema([
                Forms\Components\TextInput::make('project_type')->label('نوع المشروع'),
                Forms\Components\TextInput::make('project_status_type')->label('مرحلة المشروع'),
                Forms\Components\Textarea::make('idea_description')->label('وصف الفكرة')->required()->columnSpanFull(),
                Forms\Components\Textarea::make('required_features')->label('المميزات المطلوبة')->columnSpanFull(),
                Forms\Components\TextInput::make('user_types')->label('أنواع المستخدمين'),
                Forms\Components\TextInput::make('expected_users')->label('عدد المستخدمين المتوقع'),
                Forms\Components\Toggle::make('has_design')->label('لديه تصميم'),
                Forms\Components\Toggle::make('has_domain')->label('لديه نطاق'),
                Forms\Components\Toggle::make('has_hosting')->label('لديه استضافة'),
                Forms\Components\TextInput::make('server_type')->label('نوع الخادم'),
                Forms\Components\TextInput::make('budget')->label('الميزانية'),
                Forms\Components\TextInput::make('timeline')->label('المدة المتوقعة'),
                Forms\Components\TextInput::make('preferred_contact')->label('طريقة التواصل المفضلة'),
                Forms\Components\FileUpload::make('attachment_path')->label('المرفق')->disk('private')->visibility('private')->directory('project-requests')->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])->maxSize(10240)->downloadable(),
            ]),
            Forms\Components\Section::make('إدارة الطلب')->columns(2)->schema([
                Forms\Components\Select::make('status')->label('الحالة')->options([
                    'new' => 'جديد',
                    'reviewed' => 'تمت المراجعة',
                    'contacted' => 'تم التواصل',
                    'waiting_client' => 'بانتظار العميل',
                    'approved' => 'مقبول',
                    'in_progress' => 'قيد التنفيذ',
                    'completed' => 'مكتمل',
                    'rejected' => 'مرفوض',
                    'archived' => 'مؤرشف',
                ])->required(),
                Forms\Components\Toggle::make('is_important')->label('مهم'),
                Forms\Components\Toggle::make('privacy_accepted')->label('وافق على الخصوصية')->disabled(),
                Forms\Components\TextInput::make('ip_address')->label('IP')->disabled(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\IconColumn::make('is_important')->label('مهم')->boolean(),
                Tables\Columns\TextColumn::make('reference_number')->label('المرجع')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('full_name')->label('العميل')->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('الهاتف')->searchable(),
                Tables\Columns\TextColumn::make('project_type')->label('نوع المشروع'),
                Tables\Columns\TextColumn::make('status')->label('الحالة')->badge(),
                Tables\Columns\TextColumn::make('assignee.name')->label('المسؤول'),
                Tables\Columns\TextColumn::make('created_at')->label('أضيف في')->dateTime()->sortable(),
            ])
            ->filters([
                TrashedFilter::make()->label('المحذوفات'),
                Tables\Filters\SelectFilter::make('status')->label('الحالة')->options([
                    'new' => 'جديد',
                    'reviewed' => 'تمت المراجعة',
                    'contacted' => 'تم التواصل',
                    'waiting_client' => 'بانتظار العميل',
                    'approved' => 'مقبول',
                    'in_progress' => 'قيد التنفيذ',
                    'completed' => 'مكتمل',
                    'rejected' => 'مرفوض',
                    'archived' => 'مؤرشف',
                ]),
                Tables\Filters\TernaryFilter::make('is_important')->label('مهم'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل الحالة'),
                Tables\Actions\Action::make('toggleImportant')->label('تمييز')->authorize('update')->icon('heroicon-o-star')->action(fn (ProjectRequest $record) => $record->update(['is_important' => ! $record->is_important])),
                Tables\Actions\Action::make('whatsapp')->label('واتساب')->icon('heroicon-o-chat-bubble-left-right')->url(fn (ProjectRequest $record): ?string => whatsapp_url($record->whatsapp ?: $record->phone))->openUrlInNewTab(),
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
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\NotesRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjectRequests::route('/'),
            'create' => Pages\CreateProjectRequest::route('/create'),
            'view' => Pages\ViewProjectRequest::route('/{record}'),
            'edit' => Pages\EditProjectRequest::route('/{record}/edit'),
        ];
    }
}
