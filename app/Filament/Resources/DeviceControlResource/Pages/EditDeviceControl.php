<?php

namespace App\Filament\Resources\DeviceControlResource\Pages;

use App\Filament\Resources\DeviceControlResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDeviceControl extends EditRecord
{
    protected static string $resource = DeviceControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

     public function getTitle(): string
    {
        return 'Editar Control Dispositivos';
    }

}
