<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';
    protected static ?string $navigationGroup = 'التواصل';
    protected static ?string $navigationLabel = 'رسائل التواصل';
    protected static ?string $modelLabel = 'رسالة تواصل';
    protected static ?string $pluralModelLabel = 'رسائل التواصل';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('الرسالة')->columns(2)->schema([
                Forms\Components\TextInput::make('name')->label('الاسم')->required(),
                Forms\Components\TextInput::make('email')->label('البريد الإلكتروني')->email()->required(),
                Forms\Components\TextInput::make('phone')->label('الهاتف'),
                Forms\Components\TextInput::make('subject')->label('الموضوع')->required(),
                Forms\Components\TextInput::make('inquiry_type')->label('نوع الاستفسار'),
                Forms\Components\Textarea::make('message')->label('الرسالة')->required()->columnSpanFull(),
                Forms\Components\FileUpload::make('attachment_path')->label('المرفق')->disk('private')->visibility('private')->directory('contact-messages')->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])->maxSize(10240)->downloadable(),
                Forms\Components\Toggle::make('is_read')->label('مقروءة'),
                Forms\Components\Toggle::make('is_archived')->label('مؤرشفة'),
                Forms\Components\DateTimePicker::make('replied_at')->label('وقت الرد'),
                Forms\Components\Toggle::make('privacy_accepted')->label('وافق على الخصوصية')->disabled(),
                Forms\Components\TextInput::make('ip_address')->label('IP')->disabled(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\IconColumn::make('is_read')->label('مقروءة')->boolean(),
                Tables\Columns\IconColumn::make('is_archived')->label('مؤرشفة')->boolean(),
                Tables\Columns\TextColumn::make('name')->label('الاسم')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('البريد')->searchable(),
                Tables\Columns\TextColumn::make('subject')->label('الموضوع')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('created_at')->label('أضيفت في')->dateTime()->sortable(),
            ])
            ->filters([
                TrashedFilter::make()->label('المحذوفات'),
                Tables\Filters\TernaryFilter::make('is_read')->label('مقروءة'),
                Tables\Filters\TernaryFilter::make('is_archived')->label('مؤرشفة'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\Action::make('markRead')->label('تعليم كمقروءة')->authorize('update')->icon('heroicon-o-check-circle')->action(fn (ContactMessage $record) => $record->update(['is_read' => true])),
                Tables\Actions\Action::make('archive')->label('أرشفة')->authorize('update')->icon('heroicon-o-archive-box')->action(fn (ContactMessage $record) => $record->update(['is_archived' => true])),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'create' => Pages\CreateContactMessage::route('/create'),
            'view' => Pages\ViewContactMessage::route('/{record}'),
            'edit' => Pages\EditContactMessage::route('/{record}/edit'),
        ];
    }
}