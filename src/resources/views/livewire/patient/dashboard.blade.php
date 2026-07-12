<div class="patient-dashboard-page">
    <style>
        .patient-dashboard-page {
            min-height: calc(100vh - 88px);
            padding: 28px 0 58px;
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
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
            display: grid;
            gap: 24px;
        }

        .dashboard-hero {
            position: relative;
            overflow: hidden;
            border-radius: 34px;
            padding: 34px;
            background:
                radial-gradient(circle at 92% 12%, rgba(14, 165, 233, 0.16), transparent 30%),
                radial-gradient(circle at 10% 10%, rgba(37, 99, 235, 0.12), transparent 28%),
                linear-gradient(135deg, #ffffff 0%, #eff4ff 54%, #eafaf8 100%);
            border: 1px solid #d3e4fe;
            box-shadow: 0 22px 70px rgba(15, 23, 42, 0.08);
        }

        .dashboard-hero::after {
            content: "";
            position: absolute;
            right: -55px;
            top: -95px;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.08);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 26px;
            align-items: center;
        }

        .hero-main {
            min-width: 0;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 34px;
            padding: 0 14px;
            margin-bottom: 18px;
            border-radius: 999px;
            color: #004ac6;
            background: #dbeafe;
            font-size: 12px;
            font-weight: 950;
        }

        .hero-title {
            margin: 0 0 12px;
            color: #0b1c30;
            font-size: clamp(34px, 4vw, 52px);
            line-height: 1.08;
            letter-spacing: -1.5px;
            font-weight: 950;
        }

        .hero-title span {
            color: #004ac6;
        }

        .hero-description {
            max-width: 680px;
            margin: 0;
            color: #334155;
            font-size: 16px;
            line-height: 1.8;
            font-weight: 500;
        }

        .hero-actions {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            min-width: 520px;
        }

        .hero-action {
            min-height: 112px;
            display: grid;
            align-content: center;
            justify-items: start;
            gap: 8px;
            padding: 18px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid #cbd5e1;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
            transition: 0.18s ease;
        }

        .hero-action:hover {
            transform: translateY(-2px);
            border-color: #004ac6;
            box-shadow: 0 18px 38px rgba(37, 99, 235, 0.14);
        }

        .hero-action.primary {
            color: #ffffff;
            background: linear-gradient(135deg, #004ac6, #003ea8);
            border-color: transparent;
            box-shadow: 0 18px 38px rgba(37, 99, 235, 0.24);
        }

        .hero-action-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: #004ac6;
            background: #dbeafe;
            font-size: 18px;
        }

        .hero-action.primary .hero-action-icon {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.18);
        }

        .hero-action-title {
            font-size: 14px;
            line-height: 1.2;
            font-weight: 950;
        }

        .hero-action-text {
            margin: 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
            font-weight: 700;
        }

        .hero-action.primary .hero-action-text {
            color: rgba(255, 255, 255, 0.84);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            display: grid;
            grid-template-columns: 48px 1fr;
            gap: 14px;
            align-items: center;
            padding: 20px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #d3e4fe;
            box-shadow: 0 16px 42px rgba(15, 23, 42, 0.06);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 17px;
            color: #004ac6;
            background: #dbeafe;
            font-size: 22px;
        }

        .stat-label {
            margin-bottom: 4px;
            color: #64748b;
            font-size: 13px;
            font-weight: 800;
        }

        .stat-value {
            color: #0b1c30;
            font-size: 26px;
            line-height: 1;
            font-weight: 950;
            letter-spacing: -0.8px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 20px;
            align-items: start;
        }

        .content-card {
            overflow: hidden;
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid #d3e4fe;
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.07);
        }

        .content-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 20px 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .content-card-title {
            margin: 0;
            color: #0b1c30;
            font-size: 17px;
            font-weight: 950;
            letter-spacing: -0.3px;
        }

        .content-card-link {
            color: #004ac6;
            font-size: 13px;
            font-weight: 950;
        }

        .list-stack {
            display: grid;
            gap: 12px;
            padding: 18px;
        }

        .mini-item {
            display: grid;
            gap: 8px;
            padding: 16px;
            border-radius: 20px;
            background: #f8fbff;
            border: 1px solid #e2e8f0;
        }

        .mini-item-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .mini-title {
            color: #0b1c30;
            font-size: 14px;
            line-height: 1.35;
            font-weight: 950;
        }

        .mini-subtitle {
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
            font-weight: 700;
        }

        .status-badge {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 28px;
            padding: 0 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 950;
            text-transform: capitalize;
        }

        .status-badge.pending {
            color: #92400e;
            background: #fef3c7;
        }

        .status-badge.confirmed,
        .status-badge.completed {
            color: #065f46;
            background: #d1fae5;
        }

        .status-badge.cancelled {
            color: #991b1b;
            background: #fee2e2;
        }

        .status-badge.waiting,
        .status-badge.in_progress {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .empty-state {
            padding: 34px 22px;
            text-align: center;
            color: #64748b;
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 20px;
            color: #004ac6;
            background: #dbeafe;
            font-size: 26px;
        }

        .empty-title {
            margin-bottom: 6px;
            color: #0b1c30;
            font-size: 15px;
            font-weight: 950;
        }

        .empty-text {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 650;
        }

        .quick-profile {
            display: grid;
            gap: 12px;
            padding: 18px;
        }

        .profile-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 0;
            border-bottom: 1px dashed #cbd5e1;
        }

        .profile-row:last-child {
            border-bottom: 0;
        }

        .profile-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 850;
        }

        .profile-value {
            color: #0b1c30;
            font-size: 13px;
            line-height: 1.5;
            font-weight: 900;
            text-align: right;
        }

        @media (max-width: 1080px) {
            .hero-content {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                min-width: 0;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .patient-dashboard-page {
                min-height: calc(100vh - 74px);
                padding: 18px 0 38px;
            }

            .dashboard-shell {
                width: min(100% - 20px, 1180px);
                gap: 16px;
            }

            .dashboard-hero {
                padding: 22px;
                border-radius: 28px;
            }

            .dashboard-hero::after {
                right: -90px;
                top: -110px;
                width: 230px;
                height: 230px;
            }

            .hero-content {
                gap: 18px;
            }

            .hero-badge {
                min-height: 30px;
                margin-bottom: 12px;
                padding: 0 11px;
                font-size: 11px;
            }

            .hero-title {
                margin-bottom: 8px;
                font-size: 28px;
                line-height: 1.15;
                letter-spacing: -0.9px;
            }

            .hero-description {
                font-size: 13.5px;
                line-height: 1.65;
            }

            .hero-actions {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .hero-action {
                min-height: 74px;
                padding: 13px;
                border-radius: 18px;
                justify-items: center;
                text-align: center;
            }

            .hero-action.primary {
                grid-column: 1 / -1;
                min-height: 50px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            .hero-action.primary .hero-action-icon {
                display: none;
            }

            .hero-action-icon {
                width: 32px;
                height: 32px;
                border-radius: 12px;
                font-size: 15px;
            }

            .hero-action-title {
                font-size: 13px;
            }

            .hero-action-text {
                display: none;
            }

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                grid-template-columns: 1fr;
                justify-items: center;
                text-align: center;
                gap: 8px;
                padding: 14px 10px;
                border-radius: 20px;
            }

            .stat-icon {
                width: 38px;
                height: 38px;
                border-radius: 14px;
                font-size: 17px;
            }

            .stat-label {
                margin-bottom: 2px;
                font-size: 10.5px;
                line-height: 1.25;
            }

            .stat-value {
                font-size: 20px;
            }

            .content-grid {
                gap: 16px;
            }

            .content-card {
                border-radius: 24px;
            }

            .content-card-header {
                padding: 16px;
            }

            .content-card-title {
                font-size: 15px;
            }

            .content-card-link {
                font-size: 12px;
            }

            .list-stack {
                padding: 14px;
                gap: 10px;
            }

            .mini-item {
                padding: 14px;
                border-radius: 18px;
            }

            .mini-title {
                font-size: 13px;
            }

            .mini-subtitle {
                font-size: 11.5px;
            }

            .quick-profile {
                padding: 14px;
            }
        }

        @media (max-width: 420px) {
            .hero-title {
                font-size: 25px;
            }

            .hero-description {
                font-size: 13px;
            }
        }
    </style>

    @php
        $user = auth()->user();
        $patient = $patient ?? $user?->patient;

        $appointmentsCollection = collect($appointments ?? []);
        $visitsCollection = collect($visits ?? []);

        $appointmentCount = $appointmentsCollection->count();
        $visitCount = $visitsCollection->count();

        $pendingAppointmentCount = $appointmentsCollection
            ->filter(fn ($appointment) => data_get($appointment, 'status') === 'pending')
            ->count();

        $latestAppointments = $appointmentsCollection->take(3);
        $latestVisits = $visitsCollection->take(3);

        $formatDateTime = function ($value) {
            if (! $value) {
                return '-';
            }

            try {
                return \Illuminate\Support\Carbon::parse($value)->translatedFormat('d M Y, H:i');
            } catch (\Throwable $exception) {
                return $value;
            }
        };

        $formatDate = function ($value) {
            if (! $value) {
                return '-';
            }

            try {
                return \Illuminate\Support\Carbon::parse($value)->translatedFormat('d M Y');
            } catch (\Throwable $exception) {
                return $value;
            }
        };

        $statusLabel = function (?string $status) {
            return match ($status) {
                'pending' => 'Menunggu',
                'confirmed' => 'Dikonfirmasi',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                'waiting' => 'Menunggu',
                'in_progress' => 'Berjalan',
                default => $status ? str_replace('_', ' ', $status) : '-',
            };
        };
    @endphp

    <section class="dashboard-shell">
        <div class="dashboard-hero">
            <div class="hero-content">
                <div class="hero-main">
                    <div class="hero-badge">
                        👋 Portal Pasien Aktif
                    </div>

                    <h1 class="hero-title">
                        Halo, <span>{{ $user?->name ?? 'Pasien' }}</span>
                    </h1>

                    <p class="hero-description">
                        Pantau appointment, riwayat kunjungan, resep, dan ringkasan layanan kesehatan Anda
                        dalam satu halaman yang ringkas.
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ route('patient.appointments.create') }}" class="hero-action primary">
                        <span class="hero-action-icon">＋</span>

                        <span class="hero-action-title">
                            Buat Appointment
                        </span>

                        <p class="hero-action-text">
                            Ajukan jadwal kunjungan baru.
                        </p>
                    </a>

                    <a href="{{ route('patient.appointments') }}" class="hero-action">
                        <span class="hero-action-icon">📅</span>

                        <span class="hero-action-title">
                            Appointment
                        </span>

                        <p class="hero-action-text">
                            Lihat status jadwal Anda.
                        </p>
                    </a>

                    <a href="{{ route('patient.visits') }}" class="hero-action">
                        <span class="hero-action-icon">🩺</span>

                        <span class="hero-action-title">
                            Riwayat
                        </span>

                        <p class="hero-action-text">
                            Lihat data kunjungan.
                        </p>
                    </a>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📅</div>

                <div>
                    <div class="stat-label">
                        Appointment
                    </div>

                    <div class="stat-value">
                        {{ $appointmentCount }}
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⏳</div>

                <div>
                    <div class="stat-label">
                        Menunggu
                    </div>

                    <div class="stat-value">
                        {{ $pendingAppointmentCount }}
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🩺</div>

                <div>
                    <div class="stat-label">
                        Kunjungan
                    </div>

                    <div class="stat-value">
                        {{ $visitCount }}
                    </div>
                </div>
            </div>
        </div>

        <div class="content-grid">
            <div class="content-card">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        Appointment Terbaru
                    </h2>

                    <a href="{{ route('patient.appointments') }}" class="content-card-link">
                        Lihat Semua
                    </a>
                </div>

                @if ($latestAppointments->isNotEmpty())
                    <div class="list-stack">
                        @foreach ($latestAppointments as $appointment)
                            @php
                                $appointmentStatus = data_get($appointment, 'status');
                                $schedule = data_get($appointment, 'schedule_at')
                                    ?? data_get($appointment, 'scheduled_at')
                                    ?? data_get($appointment, 'appointment_at')
                                    ?? data_get($appointment, 'appointment_date')
                                    ?? data_get($appointment, 'date');
                            @endphp

                            <div class="mini-item">
                                <div class="mini-item-top">
                                    <div>
                                        <div class="mini-title">
                                            {{ data_get($appointment, 'department.name') ?? 'Poli' }}
                                        </div>

                                        <div class="mini-subtitle">
                                            {{ data_get($appointment, 'doctor.user.name') ?? data_get($appointment, 'doctor.name') ?? 'Dokter belum ditentukan' }}
                                            <br>
                                            {{ $formatDateTime($schedule) }}
                                        </div>
                                    </div>

                                    <span class="status-badge {{ $appointmentStatus }}">
                                        {{ $statusLabel($appointmentStatus) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>

                        <div class="empty-title">
                            Belum ada appointment
                        </div>

                        <p class="empty-text">
                            Buat appointment baru untuk memulai pelayanan.
                        </p>
                    </div>
                @endif
            </div>

            <div class="content-card">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        Riwayat Kunjungan
                    </h2>

                    <a href="{{ route('patient.visits') }}" class="content-card-link">
                        Lihat Semua
                    </a>
                </div>

                @if ($latestVisits->isNotEmpty())
                    <div class="list-stack">
                        @foreach ($latestVisits as $visit)
                            @php
                                $visitStatus = data_get($visit, 'status');
                                $visitDate = data_get($visit, 'visit_date')
                                    ?? data_get($visit, 'visited_at')
                                    ?? data_get($visit, 'created_at');
                            @endphp

                            <div class="mini-item">
                                <div class="mini-item-top">
                                    <div>
                                        <div class="mini-title">
                                            {{ data_get($visit, 'department.name') ?? 'Kunjungan Pasien' }}
                                        </div>

                                        <div class="mini-subtitle">
                                            {{ data_get($visit, 'doctor.user.name') ?? data_get($visit, 'doctor.name') ?? 'Dokter belum ditentukan' }}
                                            <br>
                                            {{ $formatDate($visitDate) }}
                                        </div>
                                    </div>

                                    <span class="status-badge {{ $visitStatus }}">
                                        {{ $statusLabel($visitStatus) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">🩺</div>

                        <div class="empty-title">
                            Belum ada kunjungan
                        </div>

                        <p class="empty-text">
                            Riwayat kunjungan akan muncul setelah pelayanan selesai.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <div class="content-card">
            <div class="content-card-header">
                <h2 class="content-card-title">
                    Data Pasien
                </h2>
            </div>

            <div class="quick-profile">
                <div class="profile-row">
                    <div class="profile-label">
                        Nomor Rekam Medis
                    </div>

                    <div class="profile-value">
                        {{ data_get($patient, 'medical_record_number')
                            ?? data_get($patient, 'medical_record_no')
                            ?? data_get($patient, 'mr_number')
                            ?? data_get($patient, 'code')
                            ?? '-' }}
                    </div>
                </div>

                <div class="profile-row">
                    <div class="profile-label">
                        NIK
                    </div>

                    <div class="profile-value">
                        {{ data_get($patient, 'nik') ?? data_get($patient, 'identity_number') ?? '-' }}
                    </div>
                </div>

                <div class="profile-row">
                    <div class="profile-label">
                        Tanggal Lahir
                    </div>

                    <div class="profile-value">
                        {{ $formatDate(
                            data_get($patient, 'date_of_birth')
                            ?? data_get($patient, 'birth_date')
                            ?? data_get($patient, 'dob')
                        ) }}
                    </div>
                </div>

                <div class="profile-row">
                    <div class="profile-label">
                        No. HP
                    </div>

                    <div class="profile-value">
                        {{ data_get($patient, 'phone') ?? data_get($patient, 'phone_number') ?? data_get($patient, 'whatsapp') ?? '-' }}
                    </div>
                </div>

                <div class="profile-row">
                    <div class="profile-label">
                        Alamat
                    </div>

                    <div class="profile-value">
                        {{ data_get($patient, 'address') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>