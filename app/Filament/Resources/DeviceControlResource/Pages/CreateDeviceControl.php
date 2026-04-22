<?php

namespace App\Filament\Resources\DeviceControlResource\Pages;

use App\Filament\Resources\DeviceControlResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDeviceControl extends CreateRecord
{
    protected static string $resource = DeviceControlResource::class;


    public function getTitle(): string
    {
        return 'Crear Control Dispositivos';
    }
}
