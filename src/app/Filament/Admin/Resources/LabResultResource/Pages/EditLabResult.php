<?php

namespace App\Filament\Admin\Resources\LabResultResource\Pages;

use App\Filament\Admin\Resources\LabResultResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLabResult extends EditRecord
{
    protected static string $resource = LabResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
