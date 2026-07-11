<div class="patient-dashboard-page">
    <style>
        .patient-dashboard-page {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0b1c30;
        }

        .patient-dashboard-page * {
            box-sizing: border-box;
        }

        .patient-dashboard-page a {
            color: inherit;
            text-decoration: none;
        }

        .dashboard-shell {
            min-height: calc(100vh - 88px);
            padding: 34px 0 56px;
        }

        .dashboard-container {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
        }

        .dashboard-hero {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 28px;
            align-items: center;
            padding: 28px;
            border-radius: 32px;
            background:
                radial-gradient(circle at 8% 15%, rgba(37, 99, 235, 0.14), transparent 28%),
                radial-gradient(circle at 88% 18%, rgba(20, 184, 166, 0.14), transparent 26%),
                linear-gradient(135deg, #ffffff 0%, #eff4ff 52%, #e5eeff 100%);
            border: 1px solid #d3e4fe;
            box-shadow: 0 18px 52px rgba(15, 23, 42, 0.08);
            margin-bottom: 22px;
        }

        .dashboard-hero::after {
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
            padding: 8px 12px;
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
            max-width: 700px;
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
        .btn-danger,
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

        .btn-danger {
            color: #ffffff;
            background: #dc2626;
            box-shadow: 0 12px 28px rgba(220, 38, 38, 0.18);
        }

        .btn-danger:hover {
            background: #b91c1c;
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
            min-height: 154px;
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

        .stat-icon.green {
            color: #006b5f;
            background: #ccfbf1;
        }

        .stat-icon.purple {
            color: #6d28d9;
            background: #ede9fe;
        }

        .stat-icon.orange {
            color: #c2410c;
            background: #ffedd5;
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

        .content-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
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
            font-size: 20px;
            line-height: 1.25;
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

        .profile-box {
            display: grid;
            grid-template-columns: 116px 1fr;
            gap: 22px;
            align-items: center;
            padding: 18px;
            border-radius: 22px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
            margin-bottom: 16px;
        }

        .profile-avatar {
            width: 108px;
            height: 108px;
            display: grid;
            place-items: center;
            border-radius: 28px;
            color: #004ac6;
            background: linear-gradient(135deg, #dbe1ff, #ccfbf1);
            font-size: 34px;
            font-weight: 950;
            letter-spacing: -1px;
        }

        .profile-name {
            margin: 0 0 6px;
            color: #0b1c30;
            font-size: 24px;
            line-height: 1.15;
            font-weight: 950;
            letter-spacing: -0.6px;
        }

        .profile-number {
            color: #434655;
            font-size: 14px;
            font-weight: 900;
            margin-bottom: 10px;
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
        }

        .status-active,
        .status-confirmed,
        .status-completed {
            color: #166534;
            background: #dcfce7;
        }

        .status-pending,
        .status-waiting {
            color: #92400e;
            background: #fef3c7;
        }

        .status-cancelled {
            color: #991b1b;
            background: #fee2e2;
        }

        .status-in_progress {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .status-draft {
            color: #6d28d9;
            background: #ede9fe;
        }

        .profile-detail {
            display: grid;
            gap: 0;
            border-radius: 18px;
            overflow: hidden;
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
            font-weight: 650;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        .data-table th {
            padding: 14px 14px;
            color: #434655;
            background: #f8f9ff;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            text-align: left;
            font-weight: 950;
        }

        .data-table td {
            padding: 15px 14px;
            color: #0b1c30;
            border-bottom: 1px solid #eef2f7;
            font-size: 13px;
            vertical-align: top;
        }

        .data-table tr:last-child td {
            border-bottom: 0;
        }

        .data-table strong {
            color: #0b1c30;
            font-weight: 950;
        }

        .table-muted {
            color: #64748b;
            font-size: 12px;
            margin-top: 4px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .quick-card {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 78px;
            padding: 14px;
            border-radius: 18px;
            border: 1px solid #d3e4fe;
            background: #eff4ff;
            transition: 0.18s ease;
        }

        .quick-card:hover {
            transform: translateY(-1px);
            border-color: #004ac6;
            background: #dbe1ff;
        }

        .quick-card.green {
            border-color: #a7f3d0;
            background: #ecfdf5;
        }

        .quick-card.green:hover {
            background: #d1fae5;
        }

        .quick-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: #004ac6;
            background: #ffffff;
            font-size: 20px;
        }

        .quick-title {
            color: #0b1c30;
            font-size: 14px;
            font-weight: 950;
            margin-bottom: 3px;
        }

        .quick-text {
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
        }

        .visits-panel {
            margin-top: 18px;
        }

        .visit-list {
            display: grid;
            gap: 12px;
        }

        .visit-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 18px;
            align-items: center;
            padding: 16px;
            border-radius: 20px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
        }

        .visit-title {
            margin: 0 0 7px;
            color: #0b1c30;
            font-size: 15px;
            font-weight: 950;
        }

        .visit-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
        }

        .empty-state {
            padding: 28px;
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
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 1100px) {
            .dashboard-hero,
            .content-grid {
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
            .dashboard-shell {
                padding: 22px 0 40px;
            }

            .dashboard-container {
                width: min(100% - 28px, 1180px);
            }

            .dashboard-hero {
                padding: 22px;
                border-radius: 26px;
            }

            .hero-actions,
            .quick-grid,
            .stats-grid {
                grid-template-columns: 1fr;
                display: grid;
            }

            .btn-primary,
            .btn-secondary,
            .btn-danger,
            .btn-soft {
                width: 100%;
            }

            .profile-box {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .profile-avatar {
                margin: 0 auto;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 4px;
            }

            .visit-item {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $user = auth()->user();

        $patientName = data_get($patient, 'user.name')
            ?? data_get($patient, 'name')
            ?? data_get($user, 'name')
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

        $birthDate = data_get($patient, 'date_of_birth')
            ?? data_get($patient, 'birth_date')
            ?? data_get($patient, 'dob');

        $gender = data_get($patient, 'gender')
            ?? data_get($patient, 'sex')
            ?? '-';

        $phone = data_get($patient, 'phone')
            ?? data_get($patient, 'phone_number')
            ?? data_get($patient, 'whatsapp')
            ?? '-';

        $address = data_get($patient, 'address')
            ?? '-';

        $formatDate = function ($value) {
            if (! $value) {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($value)->translatedFormat('d M Y');
            } catch (\Throwable $th) {
                return $value;
            }
        };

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

        $visitDateValue = function ($visit) {
            return data_get($visit, 'visited_at')
                ?? data_get($visit, 'visit_date')
                ?? data_get($visit, 'date')
                ?? data_get($visit, 'created_at');
        };

        $statusClass = function ($status) {
            return match ($status) {
                'confirmed' => 'status-confirmed',
                'completed' => 'status-completed',
                'pending' => 'status-pending',
                'waiting' => 'status-waiting',
                'cancelled' => 'status-cancelled',
                'in_progress' => 'status-in_progress',
                'draft' => 'status-draft',
                default => 'status-pending',
            };
        };

        $statusLabel = function ($status) {
            return match ($status) {
                'confirmed' => 'Confirmed',
                'completed' => 'Completed',
                'pending' => 'Pending',
                'waiting' => 'Waiting',
                'cancelled' => 'Cancelled',
                'in_progress' => 'In Progress',
                'draft' => 'Draft',
                default => $status ? ucfirst(str_replace('_', ' ', $status)) : '-',
            };
        };

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('patient.dashboard')
            ? route('patient.dashboard')
            : url('/patient/dashboard');

        $appointmentsUrl = \Illuminate\Support\Facades\Route::has('patient.appointments')
            ? route('patient.appointments')
            : url('/patient/appointments');

        $createAppointmentUrl = \Illuminate\Support\Facades\Route::has('patient.appointments.create')
            ? route('patient.appointments.create')
            : url('/patient/appointments/create');

        $visitsUrl = \Illuminate\Support\Facades\Route::has('patient.visits')
            ? route('patient.visits')
            : url('/patient/visits');
    @endphp

    <section class="dashboard-shell">
        <div class="dashboard-container">
            <div class="dashboard-hero">
                <div class="hero-content">
                    <div class="hero-badge">
                        👋 Portal Pasien Aktif
                    </div>

                    <h1 class="hero-title">
                        Halo, <span>{{ $patientName }}</span>
                    </h1>

                    <p class="hero-description">
                        Berikut ringkasan appointment, kunjungan, dan data pelayanan kesehatan Anda.
                        Pantau jadwal, riwayat pemeriksaan, resep, dan ringkasan kunjungan dari satu halaman.
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ $createAppointmentUrl }}" class="btn-primary">
                        ＋ Buat Appointment
                    </a>

                    <a href="{{ $appointmentsUrl }}" class="btn-secondary">
                        📅 Appointment Saya
                    </a>

                    <a href="{{ $visitsUrl }}" class="btn-secondary">
                        🩺 Riwayat Kunjungan
                    </a>

                    <button
                        type="button"
                        wire:click="logout"
                        class="btn-danger"
                    >
                        Logout
                    </button>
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
                        {{ $stats['total_appointments'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        ✅
                    </div>

                    <div class="stat-label">
                        Appointment Confirmed
                    </div>

                    <div class="stat-value">
                        {{ $stats['confirmed_appointments'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">
                        🩺
                    </div>

                    <div class="stat-label">
                        Total Kunjungan
                    </div>

                    <div class="stat-value">
                        {{ $stats['total_visits'] ?? 0 }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        🏥
                    </div>

                    <div class="stat-label">
                        Kunjungan Selesai
                    </div>

                    <div class="stat-value">
                        {{ $stats['completed_visits'] ?? 0 }}
                    </div>
                </div>
            </div>

            <div class="content-grid">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">
                                Profil Pasien
                            </h2>

                            <p class="panel-description">
                                Informasi identitas pasien yang terdaftar pada sistem.
                            </p>
                        </div>
                    </div>

                    <div class="panel-body">
                        <div class="profile-box">
                            <div class="profile-avatar">
                                {{ $initials ?: 'P' }}
                            </div>

                            <div>
                                <h3 class="profile-name">
                                    {{ $patientName }}
                                </h3>

                                <div class="profile-number">
                                    {{ $medicalRecordNumber }}
                                </div>

                                <span class="status-pill status-active">
                                    Pasien Aktif
                                </span>
                            </div>
                        </div>

                        <div class="profile-detail">
                            <div class="detail-row">
                                <div class="detail-label">
                                    NIK
                                </div>

                                <div class="detail-value">
                                    {{ $nik }}
                                </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">
                                    Tanggal Lahir
                                </div>

                                <div class="detail-value">
                                    {{ $formatDate($birthDate) }}
                                </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">
                                    Jenis Kelamin
                                </div>

                                <div class="detail-value">
                                    {{ $gender === 'male' ? 'Laki-laki' : ($gender === 'female' ? 'Perempuan' : $gender) }}
                                </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">
                                    No. HP
                                </div>

                                <div class="detail-value">
                                    {{ $phone }}
                                </div>
                            </div>

                            <div class="detail-row">
                                <div class="detail-label">
                                    Alamat
                                </div>

                                <div class="detail-value">
                                    {{ $address }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">
                                Appointment Terbaru
                            </h2>

                            <p class="panel-description">
                                Daftar appointment terakhir pasien.
                            </p>
                        </div>

                        <a href="{{ $appointmentsUrl }}" class="btn-soft">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="panel-body">
                        @if ($appointments->isNotEmpty())
                            <div class="table-wrap">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Jadwal</th>
                                            <th>Poli</th>
                                            <th>Dokter</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($appointments as $appointment)
                                            @php
                                                $appointmentStatus = data_get($appointment, 'status');
                                            @endphp

                                            <tr>
                                                <td>
                                                    <strong>
                                                        {{ $formatDateTime($appointmentDateValue($appointment)) }}
                                                    </strong>

                                                    <div class="table-muted">
                                                        {{ data_get($appointment, 'notes') ?? data_get($appointment, 'complaint') ?? 'Tidak ada catatan.' }}
                                                    </div>
                                                </td>

                                                <td>
                                                    {{ data_get($appointment, 'department.name') ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ data_get($appointment, 'doctor.user.name') ?? data_get($appointment, 'doctor.name') ?? '-' }}
                                                </td>

                                                <td>
                                                    <span class="status-pill {{ $statusClass($appointmentStatus) }}">
                                                        {{ $statusLabel($appointmentStatus) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="quick-grid">
                                <a href="{{ $createAppointmentUrl }}" class="quick-card green">
                                    <div class="quick-icon">
                                        📅
                                    </div>

                                    <div>
                                        <div class="quick-title">
                                            Buat Janji Temu
                                        </div>

                                        <div class="quick-text">
                                            Booking pemeriksaan dengan dokter.
                                        </div>
                                    </div>
                                </a>

                                <a href="{{ $visitsUrl }}" class="quick-card">
                                    <div class="quick-icon">
                                        🖨️
                                    </div>

                                    <div>
                                        <div class="quick-title">
                                            Cetak Ringkasan
                                        </div>

                                        <div class="quick-text">
                                            Lihat dan cetak riwayat kunjungan.
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-icon">
                                    📅
                                </div>

                                <h3 class="empty-title">
                                    Belum Ada Appointment
                                </h3>

                                <p class="empty-text">
                                    Anda belum memiliki appointment. Buat appointment baru untuk memulai jadwal pemeriksaan.
                                </p>

                                <div style="margin-top: 16px;">
                                    <a href="{{ $createAppointmentUrl }}" class="btn-primary">
                                        Buat Appointment
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="panel-card visits-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">
                            Riwayat Kunjungan Terbaru
                        </h2>

                        <p class="panel-description">
                            Ringkasan kunjungan dan pemeriksaan pasien yang terakhir tercatat.
                        </p>
                    </div>

                    <a href="{{ $visitsUrl }}" class="btn-soft">
                        Lihat Semua
                    </a>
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
                                @endphp

                                <div class="visit-item">
                                    <div>
                                        <h3 class="visit-title">
                                            {{ data_get($visit, 'department.name') ?? 'Kunjungan Pasien' }}
                                        </h3>

                                        <div class="visit-meta">
                                            <span>
                                                📅 {{ $formatDateTime($visitDateValue($visit)) }}
                                            </span>

                                            <span>
                                                👨‍⚕️ {{ data_get($visit, 'doctor.user.name') ?? data_get($visit, 'doctor.name') ?? '-' }}
                                            </span>

                                            <span>
                                                📝 {{ data_get($visit, 'medicalRecord.diagnosis') ?? 'Diagnosis belum tersedia' }}
                                            </span>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                        <span class="status-pill {{ $statusClass($visitStatus) }}">
                                            {{ $statusLabel($visitStatus) }}
                                        </span>

                                        <a href="{{ $detailUrl }}" class="btn-secondary">
                                            Detail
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
                                Belum Ada Riwayat Kunjungan
                            </h3>

                            <p class="empty-text">
                                Riwayat kunjungan akan tampil setelah appointment Anda diproses menjadi kunjungan oleh petugas.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>