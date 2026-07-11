<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use App\Support\RoleAccess;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HospitalStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->check() && RoleAccess::has([
            'admin',
            'rekam_medis',
            'doctor',
            'nurse',
        ]);
    }

    protected function getStats(): array
    {
        $user = RoleAccess::user();

        if ($user?->hasRole('doctor')) {
            return $this->getDoctorStats();
        }

        if ($user?->hasRole('nurse')) {
            return $this->getNurseStats();
        }

        if ($user?->hasRole('rekam_medis')) {
            return $this->getMedicalRecordStaffStats();
        }

        return $this->getAdminStats();
    }

    private function getAdminStats(): array
    {
        $today = now()->toDateString();

        return [
            Stat::make('Total Pasien', number_format(Patient::query()->count()))
                ->description('Semua pasien terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Total Dokter', number_format(Doctor::query()->count()))
                ->description('Dokter di sistem')
                ->descriptionIcon('heroicon-m-user-circle')
                ->color('success'),

            Stat::make('Appointment Hari Ini', number_format(
                Appointment::query()->whereDate('schedule_at', $today)->count()
            ))
                ->description('Jadwal pasien hari ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('warning'),

            Stat::make('Kunjungan Hari Ini', number_format(
                Visit::query()->whereDate('visit_date', $today)->count()
            ))
                ->description('Total kunjungan hari ini')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('info'),

            Stat::make('Kunjungan Waiting', number_format(
                Visit::query()->where('status', 'waiting')->count()
            ))
                ->description('Pasien menunggu pelayanan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Kunjungan Selesai', number_format(
                Visit::query()->where('status', 'completed')->count()
            ))
                ->description('Kunjungan completed')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('User Aktif', number_format(
                User::query()
                    ->where('is_active', true)
                    ->whereIn('role', ['admin', 'rekam_medis', 'doctor', 'nurse', 'patient'])
                    ->count()
            ))
                ->description('Akun aktif di sistem')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }

    private function getMedicalRecordStaffStats(): array
    {
        $today = now()->toDateString();

        return [
            Stat::make('Total Pasien', number_format(Patient::query()->count()))
                ->description('Data pasien terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Appointment Pending', number_format(
                Appointment::query()->where('status', 'pending')->count()
            ))
                ->description('Menunggu konfirmasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Appointment Hari Ini', number_format(
                Appointment::query()->whereDate('schedule_at', $today)->count()
            ))
                ->description('Jadwal hari ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),

            Stat::make('Kunjungan Hari Ini', number_format(
                Visit::query()->whereDate('visit_date', $today)->count()
            ))
                ->description('Kunjungan dibuat hari ini')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('success'),
        ];
    }

    private function getDoctorStats(): array
    {
        $user = RoleAccess::user();
        $doctorId = $user?->doctor?->id;
        $today = now()->toDateString();

        if (! $doctorId) {
            return [
                Stat::make('Akun Dokter', 'Belum Terhubung')
                    ->description('Akun ini belum punya data dokter')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color('danger'),
            ];
        }

        return [
            Stat::make('Appointment Saya Hari Ini', number_format(
                Appointment::query()
                    ->where('doctor_id', $doctorId)
                    ->whereDate('schedule_at', $today)
                    ->count()
            ))
                ->description('Jadwal dokter hari ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),

            Stat::make('Kunjungan Saya Hari Ini', number_format(
                Visit::query()
                    ->where('doctor_id', $doctorId)
                    ->whereDate('visit_date', $today)
                    ->count()
            ))
                ->description('Kunjungan dokter hari ini')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('primary'),

            Stat::make('Sedang Berjalan', number_format(
                Visit::query()
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'in_progress')
                    ->count()
            ))
                ->description('Status in progress')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('warning'),

            Stat::make('Selesai', number_format(
                Visit::query()
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'completed')
                    ->count()
            ))
                ->description('Kunjungan completed')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }

    private function getNurseStats(): array
    {
        $today = now()->toDateString();

        return [
            Stat::make('Kunjungan Hari Ini', number_format(
                Visit::query()->whereDate('visit_date', $today)->count()
            ))
                ->description('Total kunjungan hari ini')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('primary'),

            Stat::make('Menunggu', number_format(
                Visit::query()->where('status', 'waiting')->count()
            ))
                ->description('Pasien belum mulai diperiksa')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Dalam Pemeriksaan', number_format(
                Visit::query()->where('status', 'in_progress')->count()
            ))
                ->description('Status in progress')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('info'),

            Stat::make('Selesai', number_format(
                Visit::query()->where('status', 'completed')->count()
            ))
                ->description('Kunjungan completed')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}