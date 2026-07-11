<div class="create-appointment-page">
    <style>
        .create-appointment-page {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0f172a;
        }

        .create-appointment-page * {
            box-sizing: border-box;
        }

        .create-appointment-page a {
            color: inherit;
            text-decoration: none;
        }

        .create-shell {
            min-height: calc(100vh - 88px);
            padding: 34px 0 56px;
        }

        .create-container {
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

        .content-grid {
            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            gap: 18px;
        }

        .panel-card {
            overflow: hidden;
            border-radius: 26px;
            background: #ffffff;
            border: 1px solid #d3e4fe;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.06);
        }

        .panel-header {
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

        .steps-list {
            display: grid;
            gap: 12px;
        }

        .step-card {
            display: grid;
            grid-template-columns: 46px 1fr;
            gap: 14px;
            align-items: flex-start;
            padding: 16px;
            border-radius: 20px;
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
        }

        .step-number {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: #ffffff;
            background: linear-gradient(135deg, #004ac6, #006b5f);
            font-size: 16px;
            font-weight: 950;
        }

        .step-kicker {
            color: #64748b;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 4px;
        }

        .step-title {
            margin: 0 0 5px;
            color: #0b1c30;
            font-size: 15px;
            font-weight: 950;
        }

        .step-text {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.55;
        }

        .status-card {
            margin-top: 14px;
            padding: 16px;
            border-radius: 20px;
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .status-title {
            margin: 0 0 5px;
            font-size: 14px;
            font-weight: 950;
        }

        .status-text {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 700;
        }

        .form-card {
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

        .form-grid {
            display: grid;
            gap: 18px;
        }

        .form-group {
            display: grid;
            gap: 8px;
        }

        .form-label {
            color: #0b1c30;
            font-size: 13px;
            font-weight: 950;
        }

        .required {
            color: #dc2626;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            border: 1px solid #c3c6d7;
            border-radius: 16px;
            background: #ffffff;
            color: #0b1c30;
            font-size: 14px;
            font-weight: 700;
            outline: none;
            transition: 0.18s ease;
        }

        .form-input,
        .form-select {
            min-height: 52px;
            padding: 0 15px;
        }

        .form-textarea {
            min-height: 132px;
            padding: 15px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #004ac6;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .form-help {
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
            font-weight: 700;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            font-weight: 850;
        }

        .doctor-preview {
            padding: 14px;
            border-radius: 18px;
            background: #eff4ff;
            border: 1px solid #d3e4fe;
            color: #434655;
            font-size: 13px;
            line-height: 1.6;
        }

        .submit-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding-top: 6px;
        }

        .submit-note {
            max-width: 430px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.55;
            font-weight: 700;
        }

        @media (max-width: 1100px) {
            .page-hero,
            .content-grid {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 720px) {
            .create-shell {
                padding: 22px 0 40px;
            }

            .create-container {
                width: min(100% - 28px, 1180px);
            }

            .page-hero {
                padding: 22px;
                border-radius: 26px;
            }

            .hero-actions,
            .submit-row {
                display: grid;
                grid-template-columns: 1fr;
            }

            .btn-primary,
            .btn-secondary,
            .btn-soft {
                width: 100%;
            }

            .step-card {
                grid-template-columns: 1fr;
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

        $minSchedule = now()->addMinutes(30)->format('Y-m-d\TH:i');
    @endphp

    <section class="create-shell">
        <div class="create-container">
            <div class="page-hero">
                <div class="hero-content">
                    <div class="hero-badge">
                        ＋ Buat Appointment
                    </div>

                    <h1 class="hero-title">
                        Ajukan Jadwal <span>Kunjungan</span>
                    </h1>

                    <p class="hero-description">
                        Pilih poli, dokter, dan jadwal kunjungan. Appointment yang dibuat dari portal pasien
                        akan masuk dengan status pending dan menunggu konfirmasi petugas.
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ $dashboardUrl }}" class="btn-secondary">
                        🏠 Dashboard
                    </a>

                    <a href="{{ $appointmentsUrl }}" class="btn-secondary">
                        📅 Appointment Saya
                    </a>
                </div>
            </div>

            <div class="content-grid">
                <div class="panel-card">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            Langkah Appointment
                        </h2>

                        <p class="panel-description">
                            Ikuti urutan berikut agar pengajuan jadwal pemeriksaan lebih jelas.
                        </p>
                    </div>

                    <div class="panel-body">
                        <div class="steps-list">
                            <div class="step-card">
                                <div class="step-number">1</div>

                                <div>
                                    <div class="step-kicker">
                                        Langkah Pertama
                                    </div>

                                    <h3 class="step-title">
                                        Pilih Poli
                                    </h3>

                                    <p class="step-text">
                                        Tentukan poli tujuan sesuai kebutuhan pemeriksaan pasien.
                                    </p>
                                </div>
                            </div>

                            <div class="step-card">
                                <div class="step-number">2</div>

                                <div>
                                    <div class="step-kicker">
                                        Langkah Kedua
                                    </div>

                                    <h3 class="step-title">
                                        Pilih Dokter
                                    </h3>

                                    <p class="step-text">
                                        Dokter yang muncul akan mengikuti poli yang sudah dipilih.
                                    </p>
                                </div>
                            </div>

                            <div class="step-card">
                                <div class="step-number">3</div>

                                <div>
                                    <div class="step-kicker">
                                        Langkah Ketiga
                                    </div>

                                    <h3 class="step-title">
                                        Pilih Jadwal
                                    </h3>

                                    <p class="step-text">
                                        Jadwal kunjungan minimal 30 menit dari waktu sekarang.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="status-card">
                            <h3 class="status-title">
                                Status Awal: Pending
                            </h3>

                            <p class="status-text">
                                Appointment akan masuk sebagai pending dan perlu dikonfirmasi oleh petugas rekam medis.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="form-card">
                        <div style="margin-bottom: 20px;">
                            <h2 class="panel-title">
                                Form Appointment
                            </h2>

                            <p class="panel-description">
                                Lengkapi data berikut untuk mengajukan jadwal kunjungan.
                            </p>
                        </div>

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

                        <form wire:submit.prevent="save">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="department_id" class="form-label">
                                        Poli <span class="required">*</span>
                                    </label>

                                    <select
                                        wire:model.live="department_id"
                                        id="department_id"
                                        class="form-select"
                                    >
                                        <option value="">Pilih Poli</option>

                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('department_id')
                                        <div class="form-error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="doctor_id" class="form-label">
                                        Dokter <span class="required">*</span>
                                    </label>

                                    <select
                                        wire:model.live="doctor_id"
                                        id="doctor_id"
                                        class="form-select"
                                        @disabled($department_id === '')
                                    >
                                        <option value="">
                                            {{ $department_id === '' ? 'Pilih poli terlebih dahulu' : 'Pilih Dokter' }}
                                        </option>

                                        @foreach ($doctors as $doctor)
                                            <option value="{{ $doctor->id }}">
                                                {{ data_get($doctor, 'user.name') ?? data_get($doctor, 'name') ?? 'Dokter' }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @if ($department_id !== '' && $doctors->isEmpty())
                                        <div class="doctor-preview">
                                            Belum ada dokter aktif untuk poli yang dipilih.
                                        </div>
                                    @endif

                                    @error('doctor_id')
                                        <div class="form-error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="scheduled_at" class="form-label">
                                        Jadwal Kunjungan <span class="required">*</span>
                                    </label>

                                    <input
                                        wire:model.defer="scheduled_at"
                                        id="scheduled_at"
                                        type="datetime-local"
                                        min="{{ $minSchedule }}"
                                        class="form-input"
                                    >

                                    <div class="form-help">
                                        Minimal jadwal adalah 30 menit dari waktu sekarang.
                                    </div>

                                    @error('scheduled_at')
                                        <div class="form-error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="notes" class="form-label">
                                        Catatan Keluhan
                                    </label>

                                    <textarea
                                        wire:model.defer="notes"
                                        id="notes"
                                        class="form-textarea"
                                        placeholder="Contoh: kontrol kesehatan umum, demam, batuk, atau keluhan lain..."
                                    ></textarea>

                                    <div class="form-help">
                                        Catatan ini membantu dokter dan petugas memahami kebutuhan kunjungan.
                                    </div>

                                    @error('notes')
                                        <div class="form-error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="submit-row">
                                    <div class="submit-note">
                                        Setelah dikirim, appointment akan masuk ke daftar appointment Anda
                                        dan menunggu konfirmasi petugas.
                                    </div>

                                    <button
                                        type="submit"
                                        class="btn-primary"
                                        wire:loading.attr="disabled"
                                    >
                                        <span wire:loading.remove wire:target="save">
                                            Kirim Appointment
                                        </span>

                                        <span wire:loading wire:target="save">
                                            Menyimpan...
                                        </span>

                                        <span>→</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>