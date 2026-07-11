<?php

namespace App\Filament\Resources\HostingRequestResource\Pages;

use App\Filament\Resources\HostingRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHostingRequest extends ViewRecord
{
    protected static string $resource = HostingRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
        ];
    }
}
