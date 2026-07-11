<?php

namespace App\Livewire\Patient;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class CreateAppointment extends Component
{
    public ?Patient $patient = null;

    public string $department_id = '';

    public string $doctor_id = '';

    public string $scheduled_at = '';

    public string $notes = '';

    public function mount(): void
    {
        $user = auth()->user();

        if (! $user || ! $user->hasRole('patient')) {
            $this->redirectRoute('patient.login', navigate: false);

            return;
        }

        $this->patient = $user->patient?->load('user');

        $this->scheduled_at = now()
            ->addDay()
            ->setTime(9, 0)
            ->format('Y-m-d\TH:i');
    }

    public function updatedDepartmentId(): void
    {
        $this->doctor_id = '';
    }

    public function getDepartmentsProperty(): Collection
    {
        $query = Department::query()
            ->orderBy('name');

        if (Schema::hasColumn('departments', 'is_active')) {
            $query->where('is_active', true);
        }

        return $query->get();
    }

    public function getDoctorsProperty(): Collection
    {
        if ($this->department_id === '') {
            return collect();
        }

        $query = Doctor::query()
            ->with([
                'user',
                'department',
            ])
            ->where('department_id', $this->department_id)
            ->orderBy('id');

        if (Schema::hasColumn('doctors', 'is_active')) {
            $query->where('is_active', true);
        }

        return $query->get();
    }

    public function save()
    {
        if (! $this->patient) {
            session()->flash('error', 'Data pasien tidak ditemukan.');

            return;
        }

        $this->validate(
            [
                'department_id' => ['required', 'exists:departments,id'],
                'doctor_id' => ['required', 'exists:doctors,id'],
                'scheduled_at' => ['required', 'date'],
                'notes' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'department_id.required' => 'Poli wajib dipilih.',
                'department_id.exists' => 'Poli yang dipilih tidak valid.',
                'doctor_id.required' => 'Dokter wajib dipilih.',
                'doctor_id.exists' => 'Dokter yang dipilih tidak valid.',
                'scheduled_at.required' => 'Jadwal kunjungan wajib diisi.',
                'scheduled_at.date' => 'Format jadwal kunjungan tidak valid.',
                'notes.max' => 'Catatan maksimal 1000 karakter.',
            ]
        );

        $schedule = Carbon::parse($this->scheduled_at);

        if ($schedule->lt(now()->addMinutes(30))) {
            throw ValidationException::withMessages([
                'scheduled_at' => 'Jadwal minimal 30 menit dari waktu sekarang.',
            ]);
        }

        $doctorQuery = Doctor::query()
            ->where('id', $this->doctor_id)
            ->where('department_id', $this->department_id);

        if (Schema::hasColumn('doctors', 'is_active')) {
            $doctorQuery->where('is_active', true);
        }

        if (! $doctorQuery->exists()) {
            throw ValidationException::withMessages([
                'doctor_id' => 'Dokter tidak sesuai dengan poli yang dipilih.',
            ]);
        }

        $data = [
            'patient_id' => $this->patient->id,
            'department_id' => (int) $this->department_id,
            'doctor_id' => (int) $this->doctor_id,
        ];

        if (Schema::hasColumn('appointments', 'schedule_at')) {
            $data['schedule_at'] = $schedule;
        }

        if (Schema::hasColumn('appointments', 'scheduled_at')) {
            $data['scheduled_at'] = $schedule;
        }

        if (Schema::hasColumn('appointments', 'appointment_at')) {
            $data['appointment_at'] = $schedule;
        }

        if (Schema::hasColumn('appointments', 'appointment_date')) {
            $data['appointment_date'] = $schedule;
        }

        if (Schema::hasColumn('appointments', 'date')) {
            $data['date'] = $schedule;
        }

        if (Schema::hasColumn('appointments', 'status')) {
            $data['status'] = 'pending';
        }

        if (Schema::hasColumn('appointments', 'notes')) {
            $data['notes'] = $this->notes;
        }

        if (Schema::hasColumn('appointments', 'complaint')) {
            $data['complaint'] = $this->notes;
        }

        if (Schema::hasColumn('appointments', 'description')) {
            $data['description'] = $this->notes;
        }

        Appointment::query()->create($data);

        session()->flash('success', 'Appointment berhasil dibuat dan menunggu konfirmasi petugas.');

        return $this->redirectRoute('patient.appointments', navigate: false);
    }

    public function render()
    {
        return view('livewire.patient.create-appointment', [
            'departments' => $this->departments,
            'doctors' => $this->doctors,
        ])->layout('layouts.patient');
    }
}