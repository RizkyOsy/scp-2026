<div class="appointments-page">
    <style>
        .appointments-page {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0f172a;
        }

        .appointments-page * {
            box-sizing: border-box;
        }

        .appointments-page a {
            color: inherit;
            text-decoration: none;
        }

        .appointments-shell {
            min-height: calc(100vh - 88px);
            padding: 34px 0 56px;
        }

        .appointments-container {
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
        .btn-soft,
        .btn-danger {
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

        .btn-danger {
            color: #ffffff;
            background: #ef4444;
            box-shadow: 0 12px 26px rgba(239, 68, 68, 0.18);
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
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

        .stat-icon.green {
            color: #166534;
            background: #dcfce7;
        }

        .stat-icon.blue {
            color: #1d4ed8;
            background: #dbeafe;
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

        .flash-message {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 18px;
            font-size: 13px;
            line-height: 1.55;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .flash-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .flash-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }

        .appointment-table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        .appointment-table th {
            padding: 15px 16px;
            color: #434655;
            background: #f8f9ff;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            text-align: left;
            font-weight: 950;
            white-space: nowrap;
        }

        .appointment-table td {
            padding: 16px;
            color: #0b1c30;
            border-bottom: 1px solid #eef2f7;
            font-size: 13px;
            vertical-align: top;
        }

        .appointment-table tr:last-child td {
            border-bottom: 0;
        }

        .appointment-table strong {
            color: #0b1c30;
            font-weight: 950;
        }

        .table-muted {
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
            margin-top: 4px;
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

        .status-pending {
            color: #92400e;
            background: #fef3c7;
        }

        .status-confirmed {
            color: #166534;
            background: #dcfce7;
        }

        .status-completed {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .status-cancelled {
            color: #991b1b;
            background: #fee2e2;
        }

        .status-no_show {
            color: #6b21a8;
            background: #f3e8ff;
        }

        .visit-pill {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 0 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 950;
            color: #166534;
            background: #dcfce7;
            white-space: nowrap;
        }

        .visit-pill.empty {
            color: #64748b;
            background: #f1f5f9;
        }

        .action-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .small-button {
            min-height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 11px;
            border-radius: 11px;
            border: 1px solid transparent;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .small-danger {
            color: #ffffff;
            background: #ef4444;
        }

        .small-danger:hover {
            background: #dc2626;
        }

        .small-muted {
            color: #64748b;
            background: #f1f5f9;
            border-color: #e2e8f0;
            cursor: default;
        }

        .info-card {
            display: grid;
            grid-template-columns: 54px 1fr;
            gap: 14px;
            align-items: flex-start;
            padding: 18px;
            border-radius: 22px;
            background: #eff4ff;
            border: 1px solid #d3e4fe;
            margin-top: 18px;
        }

        .info-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            color: #004ac6;
            background: #dbe1ff;
            font-size: 24px;
        }

        .info-title {
            margin: 0 0 6px;
            color: #0b1c30;
            font-size: 18px;
            font-weight: 950;
            letter-spacing: -0.3px;
        }

        .info-text {
            margin: 0;
            color: #434655;
            font-size: 13px;
            line-height: 1.7;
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
            .panel-header {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                justify-content: flex-start;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 720px) {
            .appointments-shell {
                padding: 22px 0 40px;
            }

            .appointments-container {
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
            .btn-danger,
            .filter-select,
            .reset-button {
                width: 100%;
            }

            .info-card {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('patient.dashboard')
            ? route('patient.dashboard')
            : url('/patient/dashboard');

        $createAppointmentUrl = \Illuminate\Support\Facades\Route::has('patient.appointments.create')
            ? route('patient.appointments.create')
            : url('/patient/appointments/create');

        $visitsUrl = \Illuminate\Support\Facades\Route::has('patient.visits')
            ? route('patient.visits')
            : url('/patient/visits');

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

        $appointmentDateValue = function ($appointment) {
            return data_get($appointment, 'scheduled_at')
                ?? data_get($appointment, 'appointment_at')
                ?? data_get($appointment, 'appointment_date')
                ?? data_get($appointment, 'date')
                ?? data_get($appointment, 'created_at');
        };

        $statusClass = function ($status) {
            return match ($status) {
                'pending' => 'status-pending',
                'confirmed' => 'status-confirmed',
                'completed' => 'status-completed',
                'cancelled' => 'status-cancelled',
                'no_show' => 'status-no_show',
                default => 'status-pending',
            };
        };

        $statusLabel = function ($status) {
            return match ($status) {
                'pending' => 'Pending',
                'confirmed' => 'Confirmed',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
                'no_show' => 'No Show',
                default => $status ? ucfirst(str_replace('_', ' ', $status)) : '-',
            };
        };
    @endphp

    <section class="appointments-shell">
        <div class="appointments-container">
            <div class="page-hero">
                <div class="hero-content">
                    <div class="hero-badge">
                        📅 Appointment Pasien
                    </div>

                    <h1 class="hero-title">
                        Appointment <span>Saya</span>
                    </h1>

                    <p class="hero-description">
                        Kelola dan pantau seluruh appointment yang pernah Anda buat.
                        Gunakan filter status untuk melihat appointment tertentu.
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ $dashboardUrl }}" class="btn-secondary">
                        🏠 Dashboard
                    </a>

                    <a href="{{ $createAppointmentUrl }}" class="btn-primary">
                        ＋ Buat Appointment
                    </a>

                    <a href="{{ $visitsUrl }}" class="btn-secondary">
                        🩺 Riwayat Kunjungan
                    </a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        📅
                    </div>

                    <div class="stat-label">
                        Total Appointment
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
                        Pending
                    </div>

                    <div class="stat-value">
                        {{ $stats['pending'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        ✅
                    </div>

                    <div class="stat-label">
                        Confirmed
                    </div>

                    <div class="stat-value">
                        {{ $stats['confirmed'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon blue">
                        🏁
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
                            Daftar Appointment
                        </h2>

                        <p class="panel-description">
                            Data appointment yang terhubung dengan akun pasien Anda.
                        </p>
                    </div>

                    <div class="filter-wrap">
                        <select wire:model.live="status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="no_show">No Show</option>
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
                    @if (session()->has('success'))
                        <div class="flash-message flash-success">
                            <span>✅</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="flash-message flash-error">
                            <span>⚠️</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if ($appointments->isNotEmpty())
                        <div class="table-wrap">
                            <table class="appointment-table">
                                <thead>
                                    <tr>
                                        <th>Jadwal</th>
                                        <th>Poli</th>
                                        <th>Dokter</th>
                                        <th>Status</th>
                                        <th>Catatan</th>
                                        <th>Visit</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($appointments as $appointment)
                                        @php
                                            $appointmentStatus = data_get($appointment, 'status');
                                            $visit = data_get($appointment, 'visit');
                                            $notes = data_get($appointment, 'notes')
                                                ?? data_get($appointment, 'complaint')
                                                ?? data_get($appointment, 'description')
                                                ?? '-';
                                        @endphp

                                        <tr>
                                            <td>
                                                <strong>
                                                    {{ $formatDateTime($appointmentDateValue($appointment)) }}
                                                </strong>

                                                <div class="table-muted">
                                                    Dibuat {{ $formatDateTime(data_get($appointment, 'created_at')) }}
                                                </div>
                                            </td>

                                            <td>
                                                <strong>
                                                    {{ data_get($appointment, 'department.name') ?? '-' }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ data_get($appointment, 'doctor.user.name') ?? data_get($appointment, 'doctor.name') ?? '-' }}
                                            </td>

                                            <td>
                                                <span class="status-pill {{ $statusClass($appointmentStatus) }}">
                                                    {{ $statusLabel($appointmentStatus) }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $notes }}
                                            </td>

                                            <td>
                                                @if ($visit)
                                                    <span class="visit-pill">
                                                        Sudah dibuat
                                                    </span>
                                                @else
                                                    <span class="visit-pill empty">
                                                        Belum dibuat
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="action-group">
                                                    @if ($appointmentStatus === 'pending')
                                                        <button
                                                            type="button"
                                                            wire:click="cancelAppointment({{ $appointment->id }})"
                                                            wire:confirm="Yakin ingin membatalkan appointment ini?"
                                                            class="small-button small-danger"
                                                        >
                                                            Batalkan
                                                        </button>
                                                    @else
                                                        <span class="small-button small-muted">
                                                            -
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                📅
                            </div>

                            <h3 class="empty-title">
                                Appointment Tidak Ditemukan
                            </h3>

                            <p class="empty-text">
                                Belum ada appointment yang sesuai dengan filter saat ini.
                                Buat appointment baru untuk mengajukan jadwal pemeriksaan.
                            </p>

                            <a href="{{ $createAppointmentUrl }}" class="btn-primary">
                                ＋ Buat Appointment
                            </a>
                        </div>
                    @endif

                    <div class="info-card">
                        <div class="info-icon">
                            💡
                        </div>

                        <div>
                            <h3 class="info-title">
                                Informasi Appointment
                            </h3>

                            <p class="info-text">
                                Appointment dengan status <strong>pending</strong> masih menunggu konfirmasi petugas.
                                Anda hanya dapat membatalkan appointment selama statusnya masih pending.
                                Appointment yang sudah dikonfirmasi akan diproses oleh petugas rumah sakit.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>