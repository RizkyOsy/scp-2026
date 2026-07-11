<?php

namespace App\Filament\Admin\Resources\VisitResource\Pages;

use App\Filament\Admin\Resources\VisitResource;
use App\Models\Visit;
use Filament\Resources\Pages\Page;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrintVisit extends Page
{
    protected static string $resource = VisitResource::class;

    protected static string $view = 'filament.admin.resources.visit-resource.pages.print-visit';

    public ?Visit $record = null;

    public function mount(int|string $record): void
    {
        $query = Visit::query()
            ->withoutGlobalScopes()
            ->with([
                'patient',
                'patient.user',
                'department',
                'doctor',
                'doctor.user',
                'vitalSign',
                'medicalRecord',
                'prescriptions',
                'prescriptions.items',
                'prescriptions.items.medicine',
                'attachments',
                'attachments.uploadedBy',
            ]);

        if (in_array(SoftDeletes::class, class_uses_recursive(Visit::class), true)) {
            $query->withTrashed();
        }

        $visit = (clone $query)
            ->whereKey($record)
            ->first();

        if (! $visit && is_numeric($record)) {
            $visit = (clone $query)
                ->where('id', (int) $record)
                ->first();
        }

        if (! $visit) {
            abort(404, 'Data kunjungan tidak ditemukan.');
        }

        $this->record = $visit;
    }

    public function getTitle(): string
    {
        return 'Cetak Ringkasan Kunjungan';
    }

    protected function getViewData(): array
    {
        return [
            'visit' => $this->record,
        ];
    }
}