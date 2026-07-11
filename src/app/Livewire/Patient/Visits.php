<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use App\Models\Visit;
use Livewire\Component;

class Visits extends Component
{
    public ?Patient $patient = null;

    public string $status = '';

    public function mount(): void
    {
        $user = auth()->user();

        if (! $user || ! $user->hasRole('patient')) {
            $this->redirectRoute('patient.login', navigate: false);

            return;
        }

        $this->patient = $user->patient?->load('user');
    }

    public function resetFilter(): void
    {
        $this->status = '';
    }

    public function render()
    {
        $visits = collect();

        $stats = [
            'total' => 0,
            'waiting' => 0,
            'in_progress' => 0,
            'completed' => 0,
        ];

        if ($this->patient) {
            $visits = Visit::query()
                ->with([
                    'department',
                    'doctor.user',
                    'vitalSign',
                    'medicalRecord',
                    'prescriptions.items.medicine',
                    'attachments.uploadedBy',
                ])
                ->where('patient_id', $this->patient->id)
                ->when($this->status !== '', function ($query) {
                    $query->where('status', $this->status);
                })
                ->latest()
                ->get();

            $stats = [
                'total' => Visit::query()
                    ->where('patient_id', $this->patient->id)
                    ->count(),

                'waiting' => Visit::query()
                    ->where('patient_id', $this->patient->id)
                    ->where('status', 'waiting')
                    ->count(),

                'in_progress' => Visit::query()
                    ->where('patient_id', $this->patient->id)
                    ->where('status', 'in_progress')
                    ->count(),

                'completed' => Visit::query()
                    ->where('patient_id', $this->patient->id)
                    ->where('status', 'completed')
                    ->count(),
            ];
        }

        return view('livewire.patient.visits', [
            'visits' => $visits,
            'stats' => $stats,
        ])->layout('layouts.patient');
    }
}