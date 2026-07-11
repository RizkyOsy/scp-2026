<?php

namespace App\Livewire\Patient;

use App\Models\Appointment;
use App\Models\Patient;
use Livewire\Component;

class Appointments extends Component
{
    public ?Patient $patient = null;

    public string $status = '';

    public array $allowedStatuses = [
        'pending',
        'confirmed',
        'completed',
        'cancelled',
        'no_show',
    ];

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

    public function cancelAppointment(int $appointmentId): void
    {
        if (! $this->patient) {
            return;
        }

        $appointment = Appointment::query()
            ->where('patient_id', $this->patient->id)
            ->where('id', $appointmentId)
            ->first();

        if (! $appointment) {
            session()->flash('error', 'Appointment tidak ditemukan.');

            return;
        }

        if ($appointment->status !== 'pending') {
            session()->flash('error', 'Appointment hanya dapat dibatalkan ketika status masih pending.');

            return;
        }

        $appointment->update([
            'status' => 'cancelled',
        ]);

        session()->flash('success', 'Appointment berhasil dibatalkan.');
    }

    public function render()
    {
        $appointments = collect();

        $stats = [
            'total' => 0,
            'pending' => 0,
            'confirmed' => 0,
            'completed' => 0,
        ];

        if ($this->patient) {
            $appointments = Appointment::query()
                ->with([
                    'department',
                    'doctor.user',
                    'visit',
                ])
                ->where('patient_id', $this->patient->id)
                ->when($this->status !== '', function ($query) {
                    $query->where('status', $this->status);
                })
                ->latest()
                ->get();

            $stats = [
                'total' => Appointment::query()
                    ->where('patient_id', $this->patient->id)
                    ->count(),

                'pending' => Appointment::query()
                    ->where('patient_id', $this->patient->id)
                    ->where('status', 'pending')
                    ->count(),

                'confirmed' => Appointment::query()
                    ->where('patient_id', $this->patient->id)
                    ->where('status', 'confirmed')
                    ->count(),

                'completed' => Appointment::query()
                    ->where('patient_id', $this->patient->id)
                    ->where('status', 'completed')
                    ->count(),
            ];
        }

        return view('livewire.patient.appointments', [
            'appointments' => $appointments,
            'stats' => $stats,
        ])->layout('layouts.patient');
    }
}