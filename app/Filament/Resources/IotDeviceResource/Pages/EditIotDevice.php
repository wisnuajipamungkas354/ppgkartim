<?php

namespace App\Filament\Resources\IotDeviceResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\IotDeviceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIotDevice extends EditRecord
{
    protected static string $resource = IotDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
