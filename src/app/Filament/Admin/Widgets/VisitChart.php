<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Visit;
use App\Support\RoleAccess;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class VisitChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Kunjungan 7 Hari Terakhir';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->check() && RoleAccess::canViewVisits();
    }

    protected function getData(): array
    {
        $labels = [];
        $visitData = [];

        $user = RoleAccess::user();
        $doctorId = $user?->doctor?->id;

        $period = CarbonPeriod::create(
            now()->subDays(6)->startOfDay(),
            now()->startOfDay()
        );

        foreach ($period as $date) {
            $labels[] = $date->format('d M');

            $query = Visit::query()
                ->whereDate('visit_date', $date->toDateString());

            if ($user?->hasRole('doctor') && $doctorId) {
                $query->where('doctor_id', $doctorId);
            }

            $visitData[] = $query->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kunjungan',
                    'data' => $visitData,
                    'tension' => 0.3,
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}