<?php

namespace App\Filament\Resources\DeviceFamilyResource\Pages;

use App\Filament\Resources\DeviceFamilyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDeviceFamilies extends ListRecords
{
    protected static string $resource = DeviceFamilyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
