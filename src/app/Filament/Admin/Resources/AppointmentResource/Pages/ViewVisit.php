<?php

namespace App\Filament\Admin\Resources\VisitResource\Pages;

use App\Filament\Admin\Resources\VisitResource;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\AttachmentsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\MedicalRecordsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\PrescriptionsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\VitalSignsRelationManager;
use App\Support\RoleAccess;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewVisit extends ViewRecord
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

            Actions\EditAction::make()
                ->visible(fn (): bool => RoleAccess::canManageVisits()),
        ];
    }

    public function getRelationManagers(): array
    {
        return [
            VitalSignsRelationManager::class,
            MedicalRecordsRelationManager::class,
            PrescriptionsRelationManager::class,
            AttachmentsRelationManager::class,
        ];
    }
}