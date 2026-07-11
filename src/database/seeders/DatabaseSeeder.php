<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@hospital.test'],
            [
                'name' => 'Admin Rumah Sakit',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $rekamMedis = User::query()->updateOrCreate(
            ['email' => 'rekam@hospital.test'],
            [
                'name' => 'Petugas Rekam Medis',
                'password' => Hash::make('password'),
                'role' => 'rekam_medis',
                'is_active' => true,
            ]
        );

        $doctorUser = User::query()->updateOrCreate(
            ['email' => 'doctor@hospital.test'],
            [
                'name' => 'Dr. Andi Saputra',
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'is_active' => true,
            ]
        );

        $nurse = User::query()->updateOrCreate(
            ['email' => 'nurse@hospital.test'],
            [
                'name' => 'Perawat Siti Aminah',
                'password' => Hash::make('password'),
                'role' => 'nurse',
                'is_active' => true,
            ]
        );

        $management = User::query()->updateOrCreate(
            ['email' => 'management@hospital.test'],
            [
                'name' => 'Manajemen RS',
                'password' => Hash::make('password'),
                'role' => 'management',
                'is_active' => true,
            ]
        );

        $patientUser = User::query()->updateOrCreate(
            ['email' => 'patient@hospital.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'patient',
                'is_active' => true,
            ]
        );

        $poliUmum = Department::query()->updateOrCreate(
            ['name' => 'Poli Umum'],
            [
                'description' => 'Pelayanan pemeriksaan umum pasien.',
                'is_active' => true,
            ]
        );

        $poliAnak = Department::query()->updateOrCreate(
            ['name' => 'Poli Anak'],
            [
                'description' => 'Pelayanan kesehatan anak.',
                'is_active' => true,
            ]
        );

        $poliGigi = Department::query()->updateOrCreate(
            ['name' => 'Poli Gigi'],
            [
                'description' => 'Pelayanan kesehatan gigi dan mulut.',
                'is_active' => true,
            ]
        );

        $doctor = Doctor::query()->updateOrCreate(
            ['sip_number' => 'SIP-001-2026'],
            [
                'user_id' => $doctorUser->id,
                'department_id' => $poliUmum->id,
                'specialization' => 'Dokter Umum',
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );

        $patient = Patient::query()->updateOrCreate(
            ['mr_number' => 'RM-2026-0001'],
            [
                'user_id' => $patientUser->id,
                'nik' => '3671010101010001',
                'name' => 'Budi Santoso',
                'dob' => '2000-01-01',
                'gender' => 'male',
                'phone' => '081111111111',
                'address' => 'Tangerang',
            ]
        );

        Medicine::query()->updateOrCreate(
            ['name' => 'Paracetamol'],
            [
                'unit' => 'Tablet',
                'stock' => 100,
                'description' => 'Obat penurun demam dan nyeri.',
            ]
        );

        Medicine::query()->updateOrCreate(
            ['name' => 'Amoxicillin'],
            [
                'unit' => 'Kapsul',
                'stock' => 80,
                'description' => 'Antibiotik sesuai resep dokter.',
            ]
        );

        Medicine::query()->updateOrCreate(
            ['name' => 'Cetirizine'],
            [
                'unit' => 'Tablet',
                'stock' => 60,
                'description' => 'Obat alergi sesuai anjuran dokter.',
            ]
        );

        $appointment = Appointment::query()->updateOrCreate(
            [
                'patient_id' => $patient->id,
                'schedule_at' => now()->addDay()->setTime(9, 0),
            ],
            [
                'doctor_id' => $doctor->id,
                'department_id' => $poliUmum->id,
                'status' => 'confirmed',
                'notes' => 'Kontrol kesehatan umum.',
            ]
        );

        Visit::query()->updateOrCreate(
            [
                'appointment_id' => $appointment->id,
            ],
            [
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'department_id' => $poliUmum->id,
                'visit_date' => now(),
                'status' => 'waiting',
                'complaint' => 'Demam dan pusing ringan.',
            ]
        );
    }
}