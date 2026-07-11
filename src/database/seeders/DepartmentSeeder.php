<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Visit;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $descriptions = Department::defaultDescriptions();

        $poliUmum = Department::withoutGlobalScopes()->updateOrCreate(
            ['name' => Department::POLI_UMUM],
            [
                'description' => $descriptions[Department::POLI_UMUM],
                'is_active' => true,
            ]
        );

        Department::withoutGlobalScopes()->updateOrCreate(
            ['name' => Department::POLI_ANAK],
            [
                'description' => $descriptions[Department::POLI_ANAK],
                'is_active' => true,
            ]
        );

        Department::withoutGlobalScopes()
            ->whereNotIn('name', Department::ALLOWED_NAMES)
            ->update([
                'is_active' => false,
            ]);

        Doctor::query()
            ->whereNotIn('department_id', Department::withoutGlobalScopes()
                ->whereIn('name', Department::ALLOWED_NAMES)
                ->pluck('id')
                ->toArray()
            )
            ->update([
                'department_id' => $poliUmum->id,
            ]);

        Appointment::query()
            ->whereNotIn('department_id', Department::withoutGlobalScopes()
                ->whereIn('name', Department::ALLOWED_NAMES)
                ->pluck('id')
                ->toArray()
            )
            ->update([
                'department_id' => $poliUmum->id,
            ]);

        Visit::query()
            ->whereNotIn('department_id', Department::withoutGlobalScopes()
                ->whereIn('name', Department::ALLOWED_NAMES)
                ->pluck('id')
                ->toArray()
            )
            ->update([
                'department_id' => $poliUmum->id,
            ]);
    }
}