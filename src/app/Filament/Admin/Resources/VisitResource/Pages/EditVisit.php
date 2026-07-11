<?php

namespace App\Filament\Admin\Resources\VisitResource\Pages;

use App\Filament\Admin\Resources\VisitResource;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\AttachmentsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\LabRequestsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\MedicalRecordsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\PrescriptionsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\VitalSignsRelationManager;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVisit extends EditRecord
{
    protected static string $resource = VisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('print')
                ->label('Cetak Ringkasan')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn (): string => VisitResource::getUrl('print', ['record' => $this->record]))
                ->openUrlInNewTab(),

            Actions\DeleteAction::make()
                ->visible(fn (): bool => auth()->user()->hasRole('admin')),
        ];
    }

    public function getRelationManagers(): array
    {
        return [
            VitalSignsRelationManager::class,
            MedicalRecordsRelationManager::class,
            PrescriptionsRelationManager::class,
            LabRequestsRelationManager::class,
            AttachmentsRelationManager::class,
        ];
    }
}