<?php

namespace App\Livewire\Patient;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Support\Collection;
use Livewire\Component;

class Dashboard extends Component
{
    public ?Patient $patient = null;

    public Collection $appointments;

    public Collection $visits;

    public array $stats = [
        'total_appointments' => 0,
        'confirmed_appointments' => 0,
        'total_visits' => 0,
        'completed_visits' => 0,
    ];

    public function mount(): void
    {
        $user = auth()->user();

        if (! $user || ! $user->hasRole('patient')) {
            $this->redirectRoute('patient.login', navigate: false);

            return;
        }

        $this->patient = $user->patient?->load('user');

        $this->appointments = collect();
        $this->visits = collect();

        if (! $this->patient) {
            return;
        }

        $this->appointments = Appointment::query()
            ->with([
                'department',
                'doctor.user',
                'visit',
            ])
            ->where('patient_id', $this->patient->id)
            ->latest()
            ->limit(5)
            ->get();

        $this->visits = Visit::query()
            ->with([
                'department',
                'doctor.user',
                'vitalSign',
                'medicalRecord',
                'prescriptions.items.medicine',
                'attachments.uploadedBy',
            ])
            ->where('patient_id', $this->patient->id)
            ->latest()
            ->limit(5)
            ->get();

        $this->stats = [
            'total_appointments' => Appointment::query()
                ->where('patient_id', $this->patient->id)
                ->count(),

            'confirmed_appointments' => Appointment::query()
                ->where('patient_id', $this->patient->id)
                ->where('status', 'confirmed')
                ->count(),

            'total_visits' => Visit::query()
                ->where('patient_id', $this->patient->id)
                ->count(),

            'completed_visits' => Visit::query()
                ->where('patient_id', $this->patient->id)
                ->where('status', 'completed')
                ->count(),
        ];
    }

    public function logout()
    {
        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('patient.login', navigate: false);
    }

    public function render()
    {
        return view('livewire.patient.dashboard')
            ->layout('layouts.patient');
    }
}