<?php

namespace App\Filament\Admin\Resources\PrescriptionItemResource\Pages;

use App\Filament\Admin\Resources\PrescriptionItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPrescriptionItems extends ListRecords
{
    protected static string $resource = PrescriptionItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
