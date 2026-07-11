<?php

namespace App\Filament\Resources\HostingRequestResource\Pages;

use App\Filament\Resources\HostingRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHostingRequests extends ListRecords
{
    protected static string $resource = HostingRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة'),
        ];
    }
}
