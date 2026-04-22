<?php

namespace App\Filament\Resources\HouseUserResource\Pages;

use App\Filament\Resources\HouseUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Actions\CreateAction;


class ListHouseUsers extends ListRecords
{
    protected static string $resource = HouseUserResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Crear Hogar Cliente'),
        ];
    }
}
