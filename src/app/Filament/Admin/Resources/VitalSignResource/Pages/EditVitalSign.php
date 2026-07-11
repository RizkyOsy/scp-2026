<?php

namespace App\Filament\Admin\Resources\VitalSignResource\Pages;

use App\Filament\Admin\Resources\VitalSignResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVitalSign extends EditRecord
{
    protected static string $resource = VitalSignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
