@extends('layouts.patient')

@section('content')
    <div class="patient-register-modern">
        <style>
            .patient-register-modern {
                min-height: calc(100vh - 88px);
                padding: 42px 0 64px;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                color: #0b1c30;
            }

            .patient-register-modern * {
                box-sizing: border-box;
            }

            .patient-register-modern a {
                color: inherit;
                text-decoration: none;
            }

            .register-container {
                width: min(1180px, calc(100% - 40px));
                margin: 0 auto;
            }

            .register-grid {
                display: grid;
                grid-template-columns: 0.85fr 1.15fr;
                gap: 28px;
                align-items: stretch;
            }

            .info-card,
            .form-card {
                border-radius: 34px;
                border: 1px solid #d3e4fe;
                box-shadow: 0 22px 70px rgba(15, 23, 42, 0.10);
            }

            .info-card {
                position: relative;
                overflow: hidden;
                padding: 36px;
                background:
                    radial-gradient(circle at 15% 12%, rgba(37, 99, 235, 0.16), transparent 30%),
                    radial-gradient(circle at 88% 20%, rgba(20, 184, 166, 0.15), transparent 28%),
                    linear-gradient(135deg, #ffffff 0%, #eff4ff 56%, #e5eeff 100%);
            }

            .info-card::after {
                content: "";
                position: absolute;
                right: -90px;
                top: -90px;
                width: 280px;
                height: 280px;
                border-radius: 999px;
                background: rgba(37, 99, 235, 0.08);
            }

            .info-inner {
                position: relative;
                z-index: 2;
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                min-height: 34px;
                padding: 0 13px;
                border-radius: 999px;
                color: #003ea8;
                background: #dbe1ff;
                font-size: 12px;
                font-weight: 900;
                margin-bottom: 20px;
            }

            .eyebrow-dot {
                width: 9px;
                height: 9px;
                border-radius: 999px;
                background: #14b8a6;
                box-shadow: 0 0 0 5px rgba(20, 184, 166, 0.14);
            }

            .info-title {
                margin: 0 0 18px;
                color: #0b1c30;
                font-size: clamp(34px, 4vw, 50px);
                line-height: 1.08;
                letter-spacing: -1.4px;
                font-weight: 950;
            }

            .info-title span {
                color: #004ac6;
            }

            .info-text {
                margin: 0;
                color: #434655;
                font-size: 15px;
                line-height: 1.85;
            }

            .info-list {
                display: grid;
                gap: 14px;
                margin-top: 30px;
            }

            .info-item {
                display: grid;
                grid-template-columns: 44px 1fr;
                gap: 12px;
                align-items: start;
                padding: 15px;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.86);
                border: 1px solid rgba(195, 198, 215, 0.8);
            }

            .info-icon {
                width: 44px;
                height: 44px;
                display: grid;
                place-items: center;
                border-radius: 16px;
                color: #004ac6;
                background: #dbe1ff;
                font-size: 21px;
            }

            .info-item-title {
                margin-bottom: 4px;
                color: #0b1c30;
                font-size: 14px;
                font-weight: 950;
            }

            .info-item-text {
                margin: 0;
                color: #64748b;
                font-size: 12px;
                line-height: 1.6;
                font-weight: 650;
            }

            .form-card {
                padding: 36px;
                background: rgba(255, 255, 255, 0.96);
            }

            .register-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                min-height: 32px;
                padding: 0 12px;
                margin-bottom: 16px;
                border-radius: 999px;
                color: #006b5f;
                background: #ccfbf1;
                font-size: 12px;
                font-weight: 950;
            }

            .register-title {
                margin: 0 0 8px;
                color: #0b1c30;
                font-size: 32px;
                line-height: 1.2;
                letter-spacing: -0.8px;
                font-weight: 950;
            }

            .register-subtitle {
                margin: 0 0 28px;
                color: #64748b;
                font-size: 15px;
                line-height: 1.7;
            }

            .alert-error {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                padding: 14px 16px;
                margin-bottom: 18px;
                border-radius: 18px;
                color: #991b1b;
                background: #fee2e2;
                border: 1px solid #fecaca;
                font-size: 13px;
                line-height: 1.55;
                font-weight: 800;
            }

            .form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .form-group {
                display: grid;
                gap: 8px;
            }

            .form-group.full {
                grid-column: 1 / -1;
            }

            .form-label {
                color: #0b1c30;
                font-size: 14px;
                font-weight: 900;
            }

            .required {
                color: #dc2626;
            }

            .form-input,
            .form-select,
            .form-textarea {
                width: 100%;
                border-radius: 16px;
                border: 1px solid #c3c6d7;
                background: #f8f9ff;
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
                min-height: 110px;
                padding: 15px;
                resize: vertical;
                line-height: 1.6;
            }

            .form-input:focus,
            .form-select:focus,
            .form-textarea:focus {
                border-color: #004ac6;
                background: #ffffff;
                box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            }

            .form-error {
                color: #dc2626;
                font-size: 12px;
                font-weight: 850;
            }

            .submit-row {
                display: grid;
                gap: 14px;
                margin-top: 22px;
            }

            .submit-button {
                width: 100%;
                min-height: 54px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                border: 0;
                border-radius: 17px;
                color: #ffffff;
                background: linear-gradient(135deg, #004ac6, #003ea8);
                box-shadow: 0 16px 34px rgba(37, 99, 235, 0.26);
                font-size: 15px;
                font-weight: 950;
                cursor: pointer;
                transition: 0.18s ease;
            }

            .submit-button:hover {
                transform: translateY(-1px);
                box-shadow: 0 20px 42px rgba(37, 99, 235, 0.32);
            }

            .login-link-box {
                padding: 16px;
                border-radius: 18px;
                background: #f8f9ff;
                border: 1px solid #e2e8f0;
                text-align: center;
                color: #475569;
                font-size: 13px;
                line-height: 1.6;
                font-weight: 700;
            }

            .login-link-box a {
                color: #004ac6;
                font-weight: 950;
            }

            @media (max-width: 1080px) {
                .register-grid {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 720px) {
                .patient-register-modern {
                    padding: 24px 0 42px;
                }

                .register-container {
                    width: min(100% - 28px, 1180px);
                }

                .info-card,
                .form-card {
                    padding: 24px;
                    border-radius: 26px;
                }

                .form-grid {
                    grid-template-columns: 1fr;
                }

                .info-title {
                    font-size: 36px;
                }
            }
        </style>

        <section class="register-container">
            <div class="register-grid">
                <div class="info-card">
                    <div class="info-inner">
                        <div class="eyebrow">
                            <span class="eyebrow-dot"></span>
                            Registrasi Pasien
                        </div>

                        <h1 class="info-title">
                            Buat akun pasien untuk akses <span>portal</span>.
                        </h1>

                        <p class="info-text">
                            Setelah akun dibuat, pasien dapat masuk ke portal untuk membuat appointment,
                            memantau status jadwal, melihat riwayat kunjungan, dan mencetak ringkasan kunjungan.
                        </p>

                        <div class="info-list">
                            <div class="info-item">
                                <div class="info-icon">👤</div>

                                <div>
                                    <div class="info-item-title">
                                        Data Identitas
                                    </div>

                                    <p class="info-item-text">
                                        Nama, email, NIK, tanggal lahir, jenis kelamin, nomor HP, dan alamat pasien.
                                    </p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">🔐</div>

                                <div>
                                    <div class="info-item-title">
                                        Akun Portal
                                    </div>

                                    <p class="info-item-text">
                                        Email dan password digunakan untuk login ke portal pasien.
                                    </p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">🏥</div>

                                <div>
                                    <div class="info-item-title">
                                        Nomor Rekam Medis
                                    </div>

                                    <p class="info-item-text">
                                        Nomor rekam medis akan dibuat otomatis oleh sistem.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-card">
                    <div class="register-badge">
                        📝 Register Pasien
                    </div>

                    <h2 class="register-title">
                        Daftar Akun Pasien
                    </h2>

                    <p class="register-subtitle">
                        Lengkapi data berikut untuk membuat akun portal pasien.
                    </p>

                    @if ($errors->any())
                        <div class="alert-error">
                            <span>⚠️</span>

                            <div>
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('patient.register.submit') }}">
                        @csrf

                        <div class="form-grid">
                            <div class="form-group full">
                                <label for="name" class="form-label">
                                    Nama Lengkap <span class="required">*</span>
                                </label>

                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    class="form-input"
                                    value="{{ old('name') }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >

                                @error('name')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">
                                    Email <span class="required">*</span>
                                </label>

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="form-input"
                                    value="{{ old('email') }}"
                                    placeholder="contoh@email.com"
                                    required
                                >

                                @error('email')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="nik" class="form-label">
                                    NIK <span class="required">*</span>
                                </label>

                                <input
                                    id="nik"
                                    name="nik"
                                    type="text"
                                    class="form-input"
                                    value="{{ old('nik') }}"
                                    placeholder="Masukkan NIK"
                                    required
                                >

                                @error('nik')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="date_of_birth" class="form-label">
                                    Tanggal Lahir <span class="required">*</span>
                                </label>

                                <input
                                    id="date_of_birth"
                                    name="date_of_birth"
                                    type="date"
                                    class="form-input"
                                    value="{{ old('date_of_birth') }}"
                                    required
                                >

                                @error('date_of_birth')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="gender" class="form-label">
                                    Jenis Kelamin <span class="required">*</span>
                                </label>

                                <select
                                    id="gender"
                                    name="gender"
                                    class="form-select"
                                    required
                                >
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="male" @selected(old('gender') === 'male')>Laki-laki</option>
                                    <option value="female" @selected(old('gender') === 'female')>Perempuan</option>
                                </select>

                                @error('gender')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group full">
                                <label for="phone" class="form-label">
                                    No. HP <span class="required">*</span>
                                </label>

                                <input
                                    id="phone"
                                    name="phone"
                                    type="text"
                                    class="form-input"
                                    value="{{ old('phone') }}"
                                    placeholder="Contoh: 081234567890"
                                    required
                                >

                                @error('phone')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group full">
                                <label for="address" class="form-label">
                                    Alamat <span class="required">*</span>
                                </label>

                                <textarea
                                    id="address"
                                    name="address"
                                    class="form-textarea"
                                    placeholder="Masukkan alamat lengkap"
                                    required
                                >{{ old('address') }}</textarea>

                                @error('address')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">
                                    Password <span class="required">*</span>
                                </label>

                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="form-input"
                                    placeholder="Minimal 6 karakter"
                                    required
                                >

                                @error('password')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">
                                    Konfirmasi Password <span class="required">*</span>
                                </label>

                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    class="form-input"
                                    placeholder="Ulangi password"
                                    required
                                >
                            </div>
                        </div>

                        <div class="submit-row">
                            <button type="submit" class="submit-button">
                                Daftar Akun Pasien →
                            </button>

                            <div class="login-link-box">
                                Sudah punya akun?
                                <a href="{{ route('patient.login') }}">
                                    Login Portal Pasien
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
