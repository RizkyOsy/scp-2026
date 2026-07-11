<div class="visits-page">
    <style>
        .visits-page {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0f172a;
        }

        .visits-page * {
            box-sizing: border-box;
        }

        .visits-page a {
            color: inherit;
            text-decoration: none;
        }

        .visits-shell {
            min-height: calc(100vh - 88px);
            padding: 34px 0 56px;
        }

        .visits-container {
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
            max-width: 680px;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            min-height: 150px;
            padding: 20px;
            border-radius: 24px;
            background: #ffffff;
            border: 1px solid #d3e4fe;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.06);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            right: -34px;
            top: -34px;
            width: 96px;
            height: 96px;
            border-radius: 999px;
            background: #eff4ff;
        }

        .stat-icon {
            position: relative;
            z-index: 2;
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: #004ac6;
            background: #dbe1ff;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .stat-icon.yellow {
            color: #92400e;
            background: #fef3c7;
        }

        .stat-icon.blue {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .stat-icon.green {
            color: #166534;
            background: #dcfce7;
        }

        .stat-label {
            position: relative;
            z-index: 2;
            color: #434655;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .stat-value {
            position: relative;
            z-index: 2;
            color: #020617;
            font-size: 34px;
            line-height: 1;
            letter-spacing: -0.8px;
            font-weight: 950;
        }

        .panel-card {
            overflow: hidden;
            border-radius: 26px;
            background: #ffffff;
            border: 1px solid #d3e4fe;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.06);
        }

        .panel-header {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: end;
            padding: 22px;
            border-bottom: 1px solid #e2e8f0;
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

        .filter-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-select {
            min-height: 44px;
            min-width: 190px;
            padding: 0 14px;
            border-radius: 14px;
            border: 1px solid #c3c6d7;
            color: #0f172a;
            background: #ffffff;
            font-size: 13px;
            font-weight: 850;
            outline: none;
        }

        .filter-select:focus {
            border-color: #004ac6;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .reset-button {
            min-height: 44px;
            padding: 0 14px;
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .reset-button:hover {
            background: #eff6ff;
            border-color: #1d4ed8;
        }

        .panel-body {
            padding: 22px;
        }

        .visit-list {
            display: grid;
            gap: 14px;
        }

        .visit-card {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 18px;
            align-items: center;
            padding: 18px;
            border-radius: 22px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
            transition: 0.18s ease;
        }

        .visit-card:hover {
            transform: translateY(-1px);
            border-color: #b4c5ff;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }

        .visit-title {
            margin: 0 0 8px;
            color: #0b1c30;
            font-size: 17px;
            font-weight: 950;
            letter-spacing: -0.3px;
        }

        .visit-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            color: #64748b;
            font-size: 12px;
            font-weight: 750;
            margin-bottom: 10px;
        }

        .visit-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .summary-item {
            padding: 12px;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }

        .summary-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 900;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .summary-value {
            color: #0b1c30;
            font-size: 13px;
            line-height: 1.5;
            font-weight: 850;
        }

        .visit-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 28px;
            padding: 0 10px;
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

        .empty-state {
            padding: 34px;
            border-radius: 22px;
            background: #f8f9ff;
            border: 1px dashed #c3c6d7;
            text-align: center;
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            margin: 0 auto 13px;
            border-radius: 20px;
            color: #004ac6;
            background: #dbe1ff;
            font-size: 26px;
        }

        .empty-title {
            margin: 0 0 7px;
            color: #0b1c30;
            font-size: 17px;
            font-weight: 950;
        }

        .empty-text {
            max-width: 520px;
            margin: 0 auto 18px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        @media (max-width: 1100px) {
            .page-hero,
            .panel-header,
            .visit-card {
                grid-template-columns: 1fr;
            }

            .hero-actions,
            .visit-actions {
                justify-content: flex-start;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .visit-summary {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .visits-shell {
                padding: 22px 0 40px;
            }

            .visits-container {
                width: min(100% - 28px, 1180px);
            }

            .page-hero {
                padding: 22px;
                border-radius: 26px;
            }

            .hero-actions,
            .stats-grid,
            .filter-wrap {
                display: grid;
                grid-template-columns: 1fr;
            }

            .btn-primary,
            .btn-secondary,
            .btn-soft,
            .filter-select,
            .reset-button {
                width: 100%;
            }
        }
    </style>

    @php
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('patient.dashboard')
            ? route('patient.dashboard')
            : url('/patient/dashboard');

        $appointmentsUrl = \Illuminate\Support\Facades\Route::has('patient.appointments')
            ? route('patient.appointments')
            : url('/patient/appointments');

        $createAppointmentUrl = \Illuminate\Support\Facades\Route::has('patient.appointments.create')
            ? route('patient.appointments.create')
            : url('/patient/appointments/create');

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

        $visitDateValue = function ($visit) {
            return data_get($visit, 'visited_at')
                ?? data_get($visit, 'visit_date')
                ?? data_get($visit, 'date')
                ?? data_get($visit, 'created_at');
        };

        $statusClass = function ($status) {
            return match ($status) {
                'waiting' => 'status-waiting',
                'in_progress' => 'status-in_progress',
                'completed' => 'status-completed',
                'cancelled' => 'status-cancelled',
                default => 'status-waiting',
            };
        };

        $statusLabel = function ($status) {
            return match ($status) {
                'waiting' => 'Waiting',
                'in_progress' => 'In Progress',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
                default => $status ? ucfirst(str_replace('_', ' ', $status)) : '-',
            };
        };
    @endphp

    <section class="visits-shell">
        <div class="visits-container">
            <div class="page-hero">
                <div class="hero-content">
                    <div class="hero-badge">
                        🩺 Riwayat Kunjungan
                    </div>

                    <h1 class="hero-title">
                        Riwayat <span>Kunjungan</span>
                    </h1>

                    <p class="hero-description">
                        Pantau data kunjungan, dokter pemeriksa, catatan medis, resep,
                        dan ringkasan pelayanan pasien yang tercatat pada sistem.
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ $dashboardUrl }}" class="btn-secondary">
                        🏠 Dashboard
                    </a>

                    <a href="{{ $appointmentsUrl }}" class="btn-secondary">
                        📅 Appointment Saya
                    </a>

                    <a href="{{ $createAppointmentUrl }}" class="btn-primary">
                        ＋ Buat Appointment
                    </a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        🩺
                    </div>

                    <div class="stat-label">
                        Total Kunjungan
                    </div>

                    <div class="stat-value">
                        {{ $stats['total'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon yellow">
                        ⏳
                    </div>

                    <div class="stat-label">
                        Waiting
                    </div>

                    <div class="stat-value">
                        {{ $stats['waiting'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon blue">
                        🏥
                    </div>

                    <div class="stat-label">
                        In Progress
                    </div>

                    <div class="stat-value">
                        {{ $stats['in_progress'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        ✅
                    </div>

                    <div class="stat-label">
                        Completed
                    </div>

                    <div class="stat-value">
                        {{ $stats['completed'] ?? 0 }}
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">
                            Daftar Kunjungan
                        </h2>

                        <p class="panel-description">
                            Data kunjungan yang terhubung dengan akun pasien Anda.
                        </p>
                    </div>

                    <div class="filter-wrap">
                        <select wire:model.live="status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="waiting">Waiting</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>

                        <button
                            type="button"
                            wire:click="resetFilter"
                            class="reset-button"
                        >
                            Reset
                        </button>
                    </div>
                </div>

                <div class="panel-body">
                    @if ($visits->isNotEmpty())
                        <div class="visit-list">
                            @foreach ($visits as $visit)
                                @php
                                    $visitStatus = data_get($visit, 'status');

                                    $detailUrl = \Illuminate\Support\Facades\Route::has('patient.visits.show')
                                        ? route('patient.visits.show', $visit)
                                        : url('/patient/visits/' . data_get($visit, 'id'));

                                    $printUrl = \Illuminate\Support\Facades\Route::has('patient.visits.print')
                                        ? route('patient.visits.print', $visit)
                                        : url('/patient/visits/' . data_get($visit, 'id') . '/print');

                                    $diagnosis = data_get($visit, 'medicalRecord.diagnosis')
                                        ?? data_get($visit, 'medicalRecord.assessment')
                                        ?? 'Belum ada diagnosis';

                                    $prescriptionCount = data_get($visit, 'prescriptions')
                                        ? data_get($visit, 'prescriptions')->count()
                                        : 0;

                                    $attachmentCount = data_get($visit, 'attachments')
                                        ? data_get($visit, 'attachments')->count()
                                        : 0;
                                @endphp

                                <div class="visit-card">
                                    <div>
                                        <h3 class="visit-title">
                                            {{ data_get($visit, 'department.name') ?? 'Kunjungan Pasien' }}
                                        </h3>

                                        <div class="visit-meta">
                                            <span>📅 {{ $formatDateTime($visitDateValue($visit)) }}</span>
                                            <span>👨‍⚕️ {{ data_get($visit, 'doctor.user.name') ?? data_get($visit, 'doctor.name') ?? '-' }}</span>
                                            <span>🏥 {{ data_get($visit, 'department.name') ?? '-' }}</span>
                                        </div>

                                        <div class="visit-summary">
                                            <div class="summary-item">
                                                <div class="summary-label">
                                                    Diagnosis
                                                </div>

                                                <div class="summary-value">
                                                    {{ $diagnosis }}
                                                </div>
                                            </div>

                                            <div class="summary-item">
                                                <div class="summary-label">
                                                    Resep
                                                </div>

                                                <div class="summary-value">
                                                    {{ $prescriptionCount }} data resep
                                                </div>
                                            </div>

                                            <div class="summary-item">
                                                <div class="summary-label">
                                                    Lampiran
                                                </div>

                                                <div class="summary-value">
                                                    {{ $attachmentCount }} dokumen
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="visit-actions">
                                        <span class="status-pill {{ $statusClass($visitStatus) }}">
                                            {{ $statusLabel($visitStatus) }}
                                        </span>

                                        <a href="{{ $detailUrl }}" class="btn-secondary">
                                            Detail
                                        </a>

                                        <a href="{{ $printUrl }}" class="btn-soft">
                                            Cetak
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                🩺
                            </div>

                            <h3 class="empty-title">
                                Riwayat Kunjungan Tidak Ditemukan
                            </h3>

                            <p class="empty-text">
                                Belum ada kunjungan yang sesuai dengan filter saat ini.
                                Riwayat kunjungan akan tampil setelah appointment diproses oleh petugas.
                            </p>

                            <a href="{{ $createAppointmentUrl }}" class="btn-primary">
                                ＋ Buat Appointment
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>