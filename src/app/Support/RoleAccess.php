<?php

namespace App\Support;

use App\Models\User;

class RoleAccess
{
    public static function user(): ?User
    {
        /** @var User|null $user */
        $user = auth()->user();

        return $user;
    }

    public static function has(array|string $roles): bool
    {
        $user = self::user();

        if (! $user) {
            return false;
        }

        return $user->hasRole($roles);
    }

    public static function admin(): bool
    {
        return self::has('admin');
    }

    public static function medicalRecordStaff(): bool
    {
        return self::has([
            'admin',
            'rekam_medis',
        ]);
    }

    public static function clinicalStaff(): bool
    {
        return self::has([
            'admin',
            'doctor',
            'nurse',
        ]);
    }

    public static function doctor(): bool
    {
        return self::has([
            'admin',
            'doctor',
        ]);
    }

    public static function nurse(): bool
    {
        return self::has([
            'admin',
            'nurse',
        ]);
    }

    public static function canViewMasterData(): bool
    {
        return self::has([
            'admin',
            'rekam_medis',
            'doctor',
            'nurse',
        ]);
    }

    public static function canManagePatients(): bool
    {
        return self::has([
            'admin',
            'rekam_medis',
        ]);
    }

    public static function canManageAppointments(): bool
    {
        return self::has([
            'admin',
            'rekam_medis',
        ]);
    }

    public static function canViewAppointments(): bool
    {
        return self::has([
            'admin',
            'rekam_medis',
            'doctor',
            'nurse',
        ]);
    }

    public static function canManageVisits(): bool
    {
        return self::has([
            'admin',
            'rekam_medis',
            'doctor',
            'nurse',
        ]);
    }

    public static function canViewVisits(): bool
    {
        return self::has([
            'admin',
            'rekam_medis',
            'doctor',
            'nurse',
        ]);
    }

    public static function canManageVitalSigns(): bool
    {
        return self::has([
            'admin',
            'nurse',
        ]);
    }

    public static function canViewVitalSigns(): bool
    {
        return self::has([
            'admin',
            'doctor',
            'nurse',
        ]);
    }

    public static function canManageMedicalRecords(): bool
    {
        return self::has([
            'admin',
            'doctor',
        ]);
    }

    public static function canViewMedicalRecords(): bool
    {
        return self::has([
            'admin',
            'doctor',
            'nurse',
        ]);
    }

    public static function canManagePrescriptions(): bool
    {
        return self::has([
            'admin',
            'doctor',
        ]);
    }

    public static function canViewPrescriptions(): bool
    {
        return self::has([
            'admin',
            'doctor',
            'nurse',
        ]);
    }

    public static function canViewMonitoring(): bool
    {
        return self::admin();
    }

    public static function canManageUsers(): bool
    {
        return self::admin();
    }

    public static function canManageLaboratory(): bool
    {
        return false;
    }

    public static function canViewLaboratory(): bool
    {
        return false;
    }
}