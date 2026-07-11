<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    public const POLI_UMUM = 'Poli Umum';

    public const POLI_ANAK = 'Poli Anak';

    public const ALLOWED_NAMES = [
        self::POLI_UMUM,
        self::POLI_ANAK,
    ];

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('allowed_departments', function (Builder $builder): void {
            $builder->whereIn('name', self::ALLOWED_NAMES);
        });
    }

    public static function allowedOptions(): array
    {
        return [
            self::POLI_UMUM => self::POLI_UMUM,
            self::POLI_ANAK => self::POLI_ANAK,
        ];
    }

    public static function defaultDescriptions(): array
    {
        return [
            self::POLI_UMUM => 'Poli untuk pemeriksaan kesehatan umum pasien.',
            self::POLI_ANAK => 'Poli untuk pelayanan kesehatan anak.',
        ];
    }

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }
}