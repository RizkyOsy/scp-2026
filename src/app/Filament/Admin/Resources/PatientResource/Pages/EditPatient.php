<?php

namespace App\Filament\Admin\Resources\PatientResource\Pages;

use App\Filament\Admin\Resources\PatientResource;
use App\Filament\Admin\Resources\PatientResource\RelationManagers\AppointmentsRelationManager;
use App\Filament\Admin\Resources\PatientResource\RelationManagers\VisitsRelationManager;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPatient extends EditRecord
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),

            Actions\DeleteAction::make()
                ->visible(fn (): bool => auth()->user()->hasRole('admin')),
        ];
    }

    public function getRelationManagers(): array
    {
        return [
            AppointmentsRelationManager::class,
            VisitsRelationManager::class,
        ];
    }
}