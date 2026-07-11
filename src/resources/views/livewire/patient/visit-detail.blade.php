<div class="visit-detail-page">
    <style>
        .visit-detail-page {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0f172a;
        }

        .visit-detail-page * {
            box-sizing: border-box;
        }

        .visit-detail-page a {
            color: inherit;
            text-decoration: none;
        }

        .detail-shell {
            min-height: calc(100vh - 88px);
            padding: 34px 0 56px;
        }

        .detail-container {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
        }

        .page-hero {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 24px;
            padding: 28px;
            border-radius: 32px;
            background:
                radial-gradient(circle at 8% 15%, rgba(37, 99, 235, 0.14), transparent 28%),
                radial-gradient(circle at 90% 18%, rgba(20, 184, 166, 0.14), transparent 26%),
                linear-gradient(135deg, #ffffff 0%, #eff4ff 52%, #e5eeff 100%);
            border: 1px solid #d3e4fe;
            box-shadow: 0 18px 52px rgba(15, 23, 42, 0.08);
            margin-bottom: 22px;
        }

        .page-hero::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -80px;
            width: 220px;
            height: 220px;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.08);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 30px;
            padding: 0 12px;
            border-radius: 999px;
            color: #003ea8;
            background: #dbe1ff;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 14px;
        }

        .hero-title {
            margin: 0 0 8px;
            color: #0b1c30;
            font-size: clamp(30px, 4vw, 44px);
            line-height: 1.12;
            letter-spacing: -1.2px;
            font-weight: 950;
        }

        .hero-title span {
            color: #004ac6;
        }

        .hero-description {
            margin: 0;
            max-width: 720px;
            color: #434655;
            font-size: 15px;
            line-height: 1.75;
        }

        .hero-actions {
            position: relative;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-primary,
        .btn-secondary,
        .btn-soft {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border-radius: 14px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 950;
            cursor: pointer;
            transition: 0.18s ease;
            white-space: nowrap;
        }

        .btn-primary {
            color: #ffffff;
            background: linear-gradient(135deg, #004ac6, #003ea8);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.24);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 36px rgba(37, 99, 235, 0.30);
        }

        .btn-secondary {
            color: #004ac6;
            background: #ffffff;
            border-color: #c3c6d7;
        }

        .btn-secondary:hover {
            background: #eff4ff;
            border-color: #004ac6;
        }

        .btn-soft {
            color: #003ea8;
            background: #dbe1ff;
        }

        .btn-soft:hover {
            background: #b4c5ff;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 30px;
            padding: 0 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 950;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .status-waiting {
            color: #92400e;
            background: #fef3c7;
        }

        .status-in_progress {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .status-completed {
            color: #166534;
            background: #dcfce7;
        }

        .status-cancelled {
            color: #991b1b;
            background: #fee2e2;
        }

        .top-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .panel-card {
            overflow: hidden;
            border-radius: 26px;
            background: #ffffff;
            border: 1px solid #d3e4fe;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.06);
        }

        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 22px 14px;
        }

        .panel-title {
            margin: 0 0 6px;
            color: #0b1c30;
            font-size: 22px;
            line-height: 1.2;
            font-weight: 950;
            letter-spacing: -0.4px;
        }

        .panel-description {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .panel-body {
            padding: 0 22px 22px;
        }

        .identity-box {
            display: grid;
            grid-template-columns: 108px 1fr;
            gap: 20px;
            align-items: center;
            padding: 18px;
            border-radius: 22px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
            margin-bottom: 16px;
        }

        .patient-avatar {
            width: 104px;
            height: 104px;
            display: grid;
            place-items: center;
            border-radius: 28px;
            color: #004ac6;
            background: linear-gradient(135deg, #dbe1ff, #ccfbf1);
            font-size: 34px;
            font-weight: 950;
            letter-spacing: -1px;
        }

        .patient-name {
            margin: 0 0 6px;
            color: #0b1c30;
            font-size: 24px;
            line-height: 1.15;
            font-weight: 950;
            letter-spacing: -0.6px;
        }

        .patient-code {
            color: #434655;
            font-size: 14px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .detail-list {
            display: grid;
            overflow: hidden;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 14px;
            padding: 13px 14px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-label {
            color: #0b1c30;
            font-size: 13px;
            font-weight: 900;
        }

        .detail-value {
            color: #434655;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.55;
        }

        .section-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 18px;
        }

        .full-card {
            margin-bottom: 18px;
        }

        .vital-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .vital-item {
            display: grid;
            grid-template-columns: 46px 1fr;
            gap: 12px;
            align-items: center;
            padding: 14px;
            border-radius: 18px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
        }

        .vital-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: #004ac6;
            background: #dbe1ff;
            font-size: 20px;
        }

        .vital-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 4px;
        }

        .vital-value {
            color: #0b1c30;
            font-size: 15px;
            font-weight: 950;
            line-height: 1.35;
        }

        .medical-grid {
            display: grid;
            gap: 12px;
        }

        .medical-item {
            padding: 15px;
            border-radius: 18px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
        }

        .medical-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 950;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 7px;
        }

        .medical-value {
            color: #0b1c30;
            font-size: 13px;
            line-height: 1.7;
            font-weight: 700;
        }

        .prescription-list,
        .attachment-list {
            display: grid;
            gap: 12px;
        }

        .prescription-card,
        .attachment-card {
            padding: 16px;
            border-radius: 20px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
        }

        .prescription-top,
        .attachment-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 12px;
        }

        .prescription-title,
        .attachment-title {
            margin: 0 0 5px;
            color: #0b1c30;
            font-size: 15px;
            font-weight: 950;
            line-height: 1.35;
        }

        .prescription-subtitle,
        .attachment-subtitle {
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
            font-weight: 700;
        }

        .medicine-table-wrap {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }

        .medicine-table {
            width: 100%;
            min-width: 640px;
            border-collapse: collapse;
        }

        .medicine-table th {
            padding: 12px;
            color: #434655;
            background: #f8f9ff;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            font-weight: 950;
            text-align: left;
        }

        .medicine-table td {
            padding: 12px;
            color: #0b1c30;
            border-bottom: 1px solid #eef2f7;
            font-size: 13px;
            line-height: 1.5;
            vertical-align: top;
        }

        .medicine-table tr:last-child td {
            border-bottom: 0;
        }

        .empty-state {
            padding: 26px;
            border-radius: 20px;
            background: #f8f9ff;
            border: 1px dashed #c3c6d7;
            text-align: center;
        }

        .empty-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            margin: 0 auto 12px;
            border-radius: 18px;
            color: #004ac6;
            background: #dbe1ff;
            font-size: 24px;
        }

        .empty-title {
            margin: 0 0 6px;
            color: #0b1c30;
            font-size: 15px;
            font-weight: 950;
        }

        .empty-text {
            max-width: 480px;
            margin: 0 auto;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        @media (max-width: 1100px) {
            .page-hero,
            .top-grid,
            .section-grid {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 720px) {
            .detail-shell {
                padding: 22px 0 40px;
            }

            .detail-container {
                width: min(100% - 28px, 1180px);
            }

            .page-hero {
                padding: 22px;
                border-radius: 26px;
            }

            .hero-actions {
                display: grid;
                grid-template-columns: 1fr;
            }

            .btn-primary,
            .btn-secondary,
            .btn-soft {
                width: 100%;
            }

            .identity-box,
            .detail-row,
            .vital-grid {
                grid-template-columns: 1fr;
            }

            .patient-avatar {
                margin: 0 auto;
            }

            .identity-box {
                text-align: center;
            }

            .prescription-top,
            .attachment-top {
                flex-direction: column;
            }
        }
    </style>

    @php
        $patient = data_get($visit, 'patient');
        $patientName = data_get($patient, 'user.name')
            ?? data_get($patient, 'name')
            ?? 'Pasien';

        $initials = collect(explode(' ', $patientName))
            ->filter()
            ->map(fn ($word) => mb_substr($word, 0, 1))
            ->take(2)
            ->implode('');

        $medicalRecordNumber = data_get($patient, 'medical_record_number')
            ?? data_get($patient, 'medical_record_no')
            ?? data_get($patient, 'mr_number')
            ?? data_get($patient, 'code')
            ?? '-';

        $nik = data_get($patient, 'nik')
            ?? data_get($patient, 'identity_number')
            ?? '-';

        $phone = data_get($patient, 'phone')
            ?? data_get($patient, 'phone_number')
            ?? data_get($patient, 'whatsapp')
            ?? '-';

        $address = data_get($patient, 'address')
            ?? '-';

        $departmentName = data_get($visit, 'department.name')
            ?? '-';

        $doctorName = data_get($visit, 'doctor.user.name')
            ?? data_get($visit, 'doctor.name')
            ?? '-';

        $visitStatus = data_get($visit, 'status');

        $complaint = data_get($visit, 'complaint')
            ?? data_get($visit, 'chief_complaint')
            ?? data_get($visit, 'notes')
            ?? '-';

        $vitalSign = data_get($visit, 'vitalSign');
        $medicalRecord = data_get($visit, 'medicalRecord');
        $prescriptions = data_get($visit, 'prescriptions') ?? collect();
        $attachments = data_get($visit, 'attachments') ?? collect();

        $formatDateTime = function ($value) {
            if (! $value) {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($value)->translatedFormat('d M Y H:i');
            } catch (\Throwable $th) {
                return $value;
            }
        };

        $visitDateValue = data_get($visit, 'visited_at')
            ?? data_get($visit, 'visit_date')
            ?? data_get($visit, 'date')
            ?? data_get($visit, 'created_at');

        $statusClass = match ($visitStatus) {
            'waiting' => 'status-waiting',
            'in_progress' => 'status-in_progress',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
            default => 'status-waiting',
        };

        $statusLabel = match ($visitStatus) {
            'waiting' => 'Waiting',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => $visitStatus ? ucfirst(str_replace('_', ' ', $visitStatus)) : '-',
        };

        $visitsUrl = \Illuminate\Support\Facades\Route::has('patient.visits')
            ? route('patient.visits')
            : url('/patient/visits');

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('patient.dashboard')
            ? route('patient.dashboard')
            : url('/patient/dashboard');

        $printUrl = \Illuminate\Support\Facades\Route::has('patient.visits.print')
            ? route('patient.visits.print', $visit)
            : url('/patient/visits/' . data_get($visit, 'id') . '/print');

        $valueOrDash = function ($value, $suffix = '') {
            if ($value === null || $value === '') {
                return '-';
            }

            return trim($value . ' ' . $suffix);
        };
    @endphp

    <section class="detail-shell">
        <div class="detail-container">
            <div class="page-hero">
                <div class="hero-content">
                    <div class="hero-badge">
                        🩺 Detail Kunjungan Pasien
                    </div>

                    <h1 class="hero-title">
                        Detail <span>Kunjungan</span>
                    </h1>

                    <p class="hero-description">
                        Ringkasan lengkap data kunjungan pasien, tanda vital, catatan medis,
                        resep, dan lampiran yang tercatat pada sistem.
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ $dashboardUrl }}" class="btn-secondary">
                        🏠 Dashboard
                    </a>

                    <a href="{{ $visitsUrl }}" class="btn-secondary">
                        Kembali
                    </a>

                    <a href="{{ $printUrl }}" class="btn-primary">
                        🖨️ Cetak Ringkasan
                    </a>
                </div>
            </div>

            <div class="top-grid">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">
                                Data Pasien
                            </h2>

                            <p class="panel-description">
                                Identitas pasien yang terhubung dengan kunjungan.
                            </p>
                        </div>
                    </div>

                    <div class="panel-body">
                        <div class="identity-box">
                            <div class="patient-avatar">
                                {{ $initials ?: 'P' }}
                            </div>

                            <div>
                                <h3 class="patient-name">
                                    {{ $patientName }}
                                </h3>

                                <div class="patient-code">
                                    {{ $medicalRecordNumber }}
                                </div>

                                <span class="status-pill status-completed">
                                    Pasien Aktif
                                </span>
                            </div>
                        </div>

                        <div class="detail-list">
                            <div class="detail-row">
                                <div class="detail-label">No. Rekam Medis</div>
                                <div class="detail-value">{{ $medicalRecordNumber }}</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">NIK</div>
                                <div class="detail-value">{{ $nik }}</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">No. HP</div>
                                <div class="detail-value">{{ $phone }}</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Alamat</div>
                                <div class="detail-value">{{ $address }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">
                                Data Kunjungan
                            </h2>

                            <p class="panel-description">
                                Informasi kunjungan dan status pelayanan pasien.
                            </p>
                        </div>

                        <span class="status-pill {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="panel-body">
                        <div class="detail-list">
                            <div class="detail-row">
                                <div class="detail-label">Tanggal Kunjungan</div>
                                <div class="detail-value">{{ $formatDateTime($visitDateValue) }}</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Poli</div>
                                <div class="detail-value">{{ $departmentName }}</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Dokter</div>
                                <div class="detail-value">{{ $doctorName }}</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Status</div>
                                <div class="detail-value">{{ $statusLabel }}</div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">Keluhan</div>
                                <div class="detail-value">{{ $complaint }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-grid">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">
                                Tanda Vital
                            </h2>

                            <p class="panel-description">
                                Data pemeriksaan awal pasien.
                            </p>
                        </div>
                    </div>

                    <div class="panel-body">
                        @if ($vitalSign)
                            <div class="vital-grid">
                                <div class="vital-item">
                                    <div class="vital-icon">🩸</div>
                                    <div>
                                        <div class="vital-label">Tekanan Darah</div>
                                        <div class="vital-value">
                                            {{ $valueOrDash(data_get($vitalSign, 'blood_pressure')) }}
                                        </div>
                                    </div>
                                </div>

                                <div class="vital-item">
                                    <div class="vital-icon">🌡️</div>
                                    <div>
                                        <div class="vital-label">Suhu Tubuh</div>
                                        <div class="vital-value">
                                            {{ $valueOrDash(data_get($vitalSign, 'temperature'), '°C') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="vital-item">
                                    <div class="vital-icon">❤️</div>
                                    <div>
                                        <div class="vital-label">Nadi</div>
                                        <div class="vital-value">
                                            {{ $valueOrDash(data_get($vitalSign, 'pulse'), 'bpm') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="vital-item">
                                    <div class="vital-icon">🫁</div>
                                    <div>
                                        <div class="vital-label">Respirasi</div>
                                        <div class="vital-value">
                                            {{ $valueOrDash(data_get($vitalSign, 'respiratory_rate'), 'x/menit') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="vital-item">
                                    <div class="vital-icon">⚖️</div>
                                    <div>
                                        <div class="vital-label">Berat Badan</div>
                                        <div class="vital-value">
                                            {{ $valueOrDash(data_get($vitalSign, 'weight'), 'kg') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="vital-item">
                                    <div class="vital-icon">📏</div>
                                    <div>
                                        <div class="vital-label">Tinggi Badan</div>
                                        <div class="vital-value">
                                            {{ $valueOrDash(data_get($vitalSign, 'height'), 'cm') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-icon">🩺</div>
                                <h3 class="empty-title">Belum Ada Data Tanda Vital</h3>
                                <p class="empty-text">
                                    Data tanda vital akan tampil setelah perawat mengisi pemeriksaan awal.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">
                                Catatan Medis
                            </h2>

                            <p class="panel-description">
                                Ringkasan hasil pemeriksaan dokter.
                            </p>
                        </div>
                    </div>

                    <div class="panel-body">
                        @if ($medicalRecord)
                            <div class="medical-grid">
                                <div class="medical-item">
                                    <div class="medical-label">Diagnosis</div>
                                    <div class="medical-value">
                                        {{ data_get($medicalRecord, 'diagnosis') ?? '-' }}
                                    </div>
                                </div>

                                <div class="medical-item">
                                    <div class="medical-label">Subjective</div>
                                    <div class="medical-value">
                                        {{ data_get($medicalRecord, 'subjective') ?? data_get($medicalRecord, 'soap_subjective') ?? '-' }}
                                    </div>
                                </div>

                                <div class="medical-item">
                                    <div class="medical-label">Objective</div>
                                    <div class="medical-value">
                                        {{ data_get($medicalRecord, 'objective') ?? data_get($medicalRecord, 'soap_objective') ?? '-' }}
                                    </div>
                                </div>

                                <div class="medical-item">
                                    <div class="medical-label">Assessment</div>
                                    <div class="medical-value">
                                        {{ data_get($medicalRecord, 'assessment') ?? data_get($medicalRecord, 'soap_assessment') ?? '-' }}
                                    </div>
                                </div>

                                <div class="medical-item">
                                    <div class="medical-label">Plan</div>
                                    <div class="medical-value">
                                        {{ data_get($medicalRecord, 'plan') ?? data_get($medicalRecord, 'soap_plan') ?? '-' }}
                                    </div>
                                </div>

                                <div class="medical-item">
                                    <div class="medical-label">Tindakan</div>
                                    <div class="medical-value">
                                        {{ data_get($medicalRecord, 'treatment') ?? data_get($medicalRecord, 'action') ?? data_get($medicalRecord, 'procedure') ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-icon">📋</div>
                                <h3 class="empty-title">Belum Ada Catatan Medis</h3>
                                <p class="empty-text">
                                    Catatan medis akan tampil setelah dokter mengisi hasil pemeriksaan.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="panel-card full-card">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">
                            Resep
                        </h2>

                        <p class="panel-description">
                            Daftar resep dan obat yang diberikan pada kunjungan ini.
                        </p>
                    </div>
                </div>

                <div class="panel-body">
                    @if ($prescriptions->isNotEmpty())
                        <div class="prescription-list">
                            @foreach ($prescriptions as $prescription)
                                @php
                                    $items = data_get($prescription, 'items') ?? collect();
                                @endphp

                                <div class="prescription-card">
                                    <div class="prescription-top">
                                        <div>
                                            <h3 class="prescription-title">
                                                Resep #{{ $loop->iteration }}
                                            </h3>

                                            <div class="prescription-subtitle">
                                                Status: {{ data_get($prescription, 'status') ? ucfirst(data_get($prescription, 'status')) : '-' }}
                                            </div>
                                        </div>
                                    </div>

                                    @if ($items->isNotEmpty())
                                        <div class="medicine-table-wrap">
                                            <table class="medicine-table">
                                                <thead>
                                                    <tr>
                                                        <th>Obat</th>
                                                        <th>Dosis</th>
                                                        <th>Jumlah</th>
                                                        <th>Aturan Pakai</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($items as $item)
                                                        <tr>
                                                            <td>
                                                                {{ data_get($item, 'medicine.name') ?? data_get($item, 'medicine_name') ?? '-' }}
                                                            </td>

                                                            <td>
                                                                {{ data_get($item, 'dosage') ?? data_get($item, 'dose') ?? '-' }}
                                                            </td>

                                                            <td>
                                                                {{ data_get($item, 'quantity') ?? data_get($item, 'qty') ?? '-' }}
                                                            </td>

                                                            <td>
                                                                {{ data_get($item, 'instructions') ?? data_get($item, 'usage_rule') ?? data_get($item, 'notes') ?? '-' }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="empty-state">
                                            <div class="empty-icon">💊</div>
                                            <h3 class="empty-title">Belum Ada Item Obat</h3>
                                            <p class="empty-text">
                                                Resep ini belum memiliki item obat.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">💊</div>
                            <h3 class="empty-title">Belum Ada Resep</h3>
                            <p class="empty-text">
                                Resep akan tampil setelah dokter membuat resep untuk kunjungan ini.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="panel-card full-card">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">
                            Lampiran
                        </h2>

                        <p class="panel-description">
                            Dokumen pendukung yang terhubung dengan kunjungan ini.
                        </p>
                    </div>
                </div>

                <div class="panel-body">
                    @if ($attachments->isNotEmpty())
                        <div class="attachment-list">
                            @foreach ($attachments as $attachment)
                                <div class="attachment-card">
                                    <div class="attachment-top">
                                        <div>
                                            <h3 class="attachment-title">
                                                {{ data_get($attachment, 'original_name') ?? data_get($attachment, 'file_name') ?? data_get($attachment, 'filename') ?? 'Lampiran' }}
                                            </h3>

                                            <div class="attachment-subtitle">
                                                {{ data_get($attachment, 'description') ?? 'Dokumen pendukung kunjungan.' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">📎</div>
                            <h3 class="empty-title">Belum Ada Lampiran</h3>
                            <p class="empty-text">
                                Lampiran akan tampil apabila petugas mengunggah dokumen pendukung kunjungan.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>