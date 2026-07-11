<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HostingRequestResource\Pages;
use App\Models\HostingRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Table;

class HostingRequestResource extends Resource
{
    protected static ?string $model = HostingRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-server-stack';
    protected static ?string $navigationGroup = 'الطلبات';
    protected static ?string $navigationLabel = 'طلبات الاستضافة';
    protected static ?string $modelLabel = 'طلب استضافة';
    protected static ?string $pluralModelLabel = 'طلبات الاستضافة';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('البيانات')->columns(2)->schema([
                Forms\Components\TextInput::make('full_name')->label('الاسم الكامل')->required(),
                Forms\Components\TextInput::make('email')->label('البريد الإلكتروني')->email()->required(),
                Forms\Components\TextInput::make('phone')->label('الهاتف'),
                Forms\Components\TextInput::make('service_type')->label('نوع الخدمة'),
                Forms\Components\TextInput::make('server_type')->label('نوع الخادم'),
                Forms\Components\TextInput::make('domain')->label('النطاق'),
                Forms\Components\Textarea::make('message')->label('الرسالة')->columnSpanFull(),
                Forms\Components\Select::make('status')->label('الحالة')->options(['new' => 'جديد', 'reviewed' => 'تمت المراجعة', 'contacted' => 'تم التواصل', 'completed' => 'مكتمل', 'archived' => 'مؤرشف'])->default('new'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label('الاسم')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('البريد')->searchable(),
                Tables\Columns\TextColumn::make('service_type')->label('الخدمة'),
                Tables\Columns\TextColumn::make('status')->label('الحالة')->badge(),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHostingRequests::route('/'),
            'create' => Pages\CreateHostingRequest::route('/create'),
            'view' => Pages\ViewHostingRequest::route('/{record}'),
            'edit' => Pages\EditHostingRequest::route('/{record}/edit'),
        ];
    }
}
