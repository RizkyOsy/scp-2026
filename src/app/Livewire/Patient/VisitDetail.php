<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use App\Models\Visit;
use Livewire\Component;

class VisitDetail extends Component
{
    public ?Patient $patient = null;

    public int $visitId = 0;

    public function mount($visit): void
    {
        $user = auth()->user();

        if (! $user || ! $user->hasRole('patient')) {
            $this->redirectRoute('patient.login', navigate: false);

            return;
        }

        $this->patient = $user->patient?->load('user');

        if (! $this->patient) {
            abort(403);
        }

        $visitId = $visit instanceof Visit
            ? $visit->id
            : (int) $visit;

        $visitExists = Visit::query()
            ->where('id', $visitId)
            ->where('patient_id', $this->patient->id)
            ->exists();

        if (! $visitExists) {
            abort(404);
        }

        $this->visitId = $visitId;
    }

    public function render()
    {
        $visit = Visit::query()
            ->with([
                'patient.user',
                'department',
                'doctor.user',
                'vitalSign',
                'medicalRecord',
                'prescriptions.items.medicine',
                'attachments.uploadedBy',
            ])
            ->where('id', $this->visitId)
            ->where('patient_id', $this->patient?->id)
            ->firstOrFail();

        return view('livewire.patient.visit-detail', [
            'visit' => $visit,
        ])->layout('layouts.patient');
    }
}