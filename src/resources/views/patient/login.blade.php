@extends('layouts.patient')

@section('content')
    <div class="patient-login-modern">
        <style>
            .patient-login-modern {
                min-height: calc(100vh - 88px);
                padding: 42px 0 64px;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                color: #0b1c30;
            }

            .patient-login-modern * {
                box-sizing: border-box;
            }

            .patient-login-modern a {
                color: inherit;
                text-decoration: none;
            }

            .login-container {
                width: min(1180px, calc(100% - 40px));
                margin: 0 auto;
            }

            .login-grid {
                display: grid;
                grid-template-columns: 1.05fr 0.95fr;
                gap: 28px;
                align-items: stretch;
            }

            .intro-card {
                position: relative;
                overflow: hidden;
                min-height: 620px;
                padding: 38px;
                border-radius: 34px;
                background:
                    radial-gradient(circle at 14% 12%, rgba(37, 99, 235, 0.16), transparent 30%),
                    radial-gradient(circle at 88% 20%, rgba(20, 184, 166, 0.15), transparent 28%),
                    linear-gradient(135deg, #ffffff 0%, #eff4ff 56%, #e5eeff 100%);
                border: 1px solid #d3e4fe;
                box-shadow: 0 22px 70px rgba(15, 23, 42, 0.10);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            .intro-card::after {
                content: "";
                position: absolute;
                right: -90px;
                top: -90px;
                width: 280px;
                height: 280px;
                border-radius: 999px;
                background: rgba(37, 99, 235, 0.08);
            }

            .intro-content {
                position: relative;
                z-index: 2;
                max-width: 650px;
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

            .intro-title {
                margin: 0 0 18px;
                color: #0b1c30;
                font-size: clamp(38px, 5vw, 62px);
                line-height: 1.06;
                letter-spacing: -2px;
                font-weight: 950;
            }

            .intro-title span {
                color: #004ac6;
            }

            .intro-text {
                margin: 0;
                max-width: 620px;
                color: #434655;
                font-size: 16px;
                line-height: 1.85;
            }

            .benefit-grid {
                position: relative;
                z-index: 2;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
                margin-top: 34px;
            }

            .benefit-card {
                padding: 18px;
                min-height: 142px;
                border-radius: 22px;
                background: rgba(255, 255, 255, 0.86);
                border: 1px solid rgba(195, 198, 215, 0.8);
                box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
            }

            .benefit-icon {
                width: 44px;
                height: 44px;
                display: grid;
                place-items: center;
                margin-bottom: 12px;
                border-radius: 16px;
                color: #004ac6;
                background: #dbe1ff;
                font-size: 21px;
            }

            .benefit-title {
                margin-bottom: 6px;
                color: #0b1c30;
                font-size: 14px;
                font-weight: 950;
            }

            .benefit-text {
                margin: 0;
                color: #64748b;
                font-size: 12px;
                line-height: 1.6;
                font-weight: 650;
            }

            .intro-footer {
                position: relative;
                z-index: 2;
                color: #64748b;
                font-size: 13px;
                font-weight: 750;
            }

            .login-card {
                min-height: 620px;
                padding: 36px;
                border-radius: 34px;
                background: rgba(255, 255, 255, 0.96);
                border: 1px solid #d3e4fe;
                box-shadow: 0 22px 70px rgba(15, 23, 42, 0.10);
                display: flex;
                align-items: center;
            }

            .login-card-inner {
                width: 100%;
            }

            .login-title {
                margin: 0 0 8px;
                color: #0b1c30;
                font-size: 32px;
                line-height: 1.2;
                letter-spacing: -0.8px;
                font-weight: 950;
            }

            .login-subtitle {
                margin: 0 0 28px;
                color: #64748b;
                font-size: 15px;
                line-height: 1.7;
            }

            .alert-success {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                padding: 14px 16px;
                margin-bottom: 18px;
                border-radius: 18px;
                color: #065f46;
                background: #d1fae5;
                border: 1px solid #a7f3d0;
                font-size: 13px;
                line-height: 1.55;
                font-weight: 800;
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

            .form-group {
                margin-bottom: 18px;
            }

            .form-label {
                display: block;
                margin-bottom: 8px;
                color: #0b1c30;
                font-size: 14px;
                font-weight: 900;
            }

            .input-wrap {
                position: relative;
            }

            .input-icon {
                position: absolute;
                left: 15px;
                top: 50%;
                transform: translateY(-50%);
                color: #737686;
                font-size: 18px;
                pointer-events: none;
            }

            .form-input {
                width: 100%;
                min-height: 52px;
                padding: 0 15px 0 46px;
                border-radius: 16px;
                border: 1px solid #c3c6d7;
                background: #f8f9ff;
                color: #0b1c30;
                font-size: 14px;
                font-weight: 700;
                outline: none;
                transition: 0.18s ease;
            }

            .form-input::placeholder {
                color: #737686;
                opacity: 1;
            }

            .form-input:focus {
                border-color: #004ac6;
                background: #ffffff;
                box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            }

            .form-error {
                margin-top: 7px;
                color: #dc2626;
                font-size: 12px;
                font-weight: 850;
            }

            .form-options {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                margin: 6px 0 22px;
            }

            .remember-label {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: #434655;
                font-size: 13px;
                font-weight: 750;
                cursor: pointer;
            }

            .remember-checkbox {
                width: 17px;
                height: 17px;
                accent-color: #004ac6;
            }

            .forgot-info {
                color: #64748b;
                font-size: 12px;
                font-weight: 750;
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

            .register-link-box {
                margin-top: 16px;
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

            .register-link-box a {
                color: #004ac6;
                font-weight: 950;
            }

            @media (max-width: 1080px) {
                .login-grid {
                    grid-template-columns: 1fr;
                }

                .intro-card,
                .login-card {
                    min-height: auto;
                }

                .benefit-grid {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }
            }

            @media (max-width: 720px) {
                .patient-login-modern {
                    min-height: auto;
                    padding: 22px 0 42px;
                }

                .login-container {
                    width: min(100% - 28px, 560px);
                }

                .login-grid {
                    display: block;
                }

                .intro-card {
                    display: none !important;
                }

                .login-card {
                    min-height: auto;
                    padding: 24px;
                    border-radius: 26px;
                }

                .login-title {
                    font-size: 28px;
                    letter-spacing: -0.5px;
                }

                .login-subtitle {
                    margin-bottom: 22px;
                    font-size: 14px;
                }

                .form-options {
                    align-items: flex-start;
                    flex-direction: column;
                }
            }
        </style>

        <section class="login-container">
            <div class="login-grid">
                <div class="intro-card">
                    <div class="intro-content">
                        <div class="eyebrow">
                            <span class="eyebrow-dot"></span>
                            Portal Pasien Rumah Sakit
                        </div>

                        <h1 class="intro-title">
                            Akses layanan pasien jadi lebih <span>mudah</span>.
                        </h1>

                        <p class="intro-text">
                            Portal pasien membantu Anda membuat appointment, melihat status jadwal,
                            memantau riwayat kunjungan, melihat resep, dan mencetak ringkasan kunjungan
                            secara mandiri.
                        </p>

                        <div class="benefit-grid">
                            <div class="benefit-card">
                                <div class="benefit-icon">📅</div>
                                <div class="benefit-title">Appointment</div>
                                <p class="benefit-text">
                                    Buat dan pantau jadwal kunjungan melalui portal pasien.
                                </p>
                            </div>

                            <div class="benefit-card">
                                <div class="benefit-icon">🩺</div>
                                <div class="benefit-title">Riwayat Kunjungan</div>
                                <p class="benefit-text">
                                    Lihat data pemeriksaan dan riwayat pelayanan sebelumnya.
                                </p>
                            </div>

                            <div class="benefit-card">
                                <div class="benefit-icon">🖨️</div>
                                <div class="benefit-title">Cetak Ringkasan</div>
                                <p class="benefit-text">
                                    Ringkasan kunjungan dapat dicetak saat dibutuhkan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="intro-footer">
                        © {{ date('Y') }} Sistem Catatan Pasien Rumah Sakit Berbasis Website.
                    </div>
                </div>

                <div class="login-card">
                    <div class="login-card-inner">
                        <h2 class="login-title">
                            Masuk ke Portal Pasien
                        </h2>

                        <p class="login-subtitle">
                            Gunakan email dan password pasien yang sudah terdaftar pada sistem.
                        </p>

                        @if (session('success'))
                            <div class="alert-success">
                                <span>✅</span>

                                <div>
                                    {{ session('success') }}
                                </div>
                            </div>
                        @endif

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

                        <form method="POST" action="{{ route('patient.login.submit') }}">
                            @csrf

                            <div class="form-group">
                                <label for="email" class="form-label">
                                    Email
                                </label>

                                <div class="input-wrap">
                                    <span class="input-icon">✉</span>

                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        class="form-input"
                                        placeholder="Masukkan email"
                                        value="{{ old('email') }}"
                                        autocomplete="email"
                                        autofocus
                                        required
                                    >
                                </div>

                                @error('email')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">
                                    Password
                                </label>

                                <div class="input-wrap">
                                    <span class="input-icon">🔒</span>

                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        class="form-input"
                                        placeholder="Masukkan password"
                                        autocomplete="current-password"
                                        required
                                    >
                                </div>

                                @error('password')
                                    <div class="form-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-options">
                                <label class="remember-label">
                                    <input
                                        name="remember"
                                        type="checkbox"
                                        value="1"
                                        class="remember-checkbox"
                                        @checked(old('remember'))
                                    >

                                    <span>Ingat saya</span>
                                </label>

                                <div class="forgot-info">
                                    Lupa akun? Hubungi petugas.
                                </div>
                            </div>

                            <button type="submit" class="submit-button">
                                Login
                            </button>
                        </form>

                        <div class="register-link-box">
                            Belum punya akun?
                            <a href="{{ route('patient.register') }}">
                                Daftar akun pasien
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection