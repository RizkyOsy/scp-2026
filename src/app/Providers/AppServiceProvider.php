<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\LabRequest;
use App\Models\LabResult;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\RecordAttachment;
use App\Models\User;
use App\Models\Visit;
use App\Models\VitalSign;
use App\Observers\AuditLogObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        User::observe(AuditLogObserver::class);
        Department::observe(AuditLogObserver::class);
        Doctor::observe(AuditLogObserver::class);
        Patient::observe(AuditLogObserver::class);
        Medicine::observe(AuditLogObserver::class);
        Appointment::observe(AuditLogObserver::class);
        Visit::observe(AuditLogObserver::class);
        VitalSign::observe(AuditLogObserver::class);
        MedicalRecord::observe(AuditLogObserver::class);
        Prescription::observe(AuditLogObserver::class);
        PrescriptionItem::observe(AuditLogObserver::class);
        LabRequest::observe(AuditLogObserver::class);
        LabResult::observe(AuditLogObserver::class);
        RecordAttachment::observe(AuditLogObserver::class);
    }
}