<div class="patient-login-page">
    <style>
        .patient-login-page {
            min-height: 100vh;
            margin: -24px;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0b1c30;
            background:
                radial-gradient(circle at 8% 8%, rgba(37, 99, 235, 0.12), transparent 28%),
                radial-gradient(circle at 92% 18%, rgba(20, 184, 166, 0.12), transparent 26%),
                linear-gradient(135deg, #f8f9ff 0%, #eff4ff 48%, #e5eeff 100%);
        }

        .patient-login-page * {
            box-sizing: border-box;
        }

        .patient-login-page a {
            color: inherit;
            text-decoration: none;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
        }

        .login-left {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px 48px;
            overflow: hidden;
        }

        .login-left::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            left: -170px;
            bottom: -170px;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.08);
        }

        .login-left::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            right: 80px;
            top: 90px;
            border-radius: 999px;
            background: rgba(20, 184, 166, 0.08);
        }

        .brand-row {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: #ffffff;
            background: linear-gradient(135deg, #004ac6, #006b5f);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.24);
            font-size: 20px;
            font-weight: 900;
        }

        .brand-title {
            display: block;
            color: #004ac6;
            font-size: 17px;
            line-height: 1.1;
            font-weight: 900;
            letter-spacing: -0.3px;
        }

        .brand-subtitle {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 12px;
            color: #004ac6;
            background: rgba(255, 255, 255, 0.74);
            border: 1px solid #c3c6d7;
            font-size: 13px;
            font-weight: 800;
            transition: 0.18s ease;
        }

        .back-home:hover {
            background: #ffffff;
            border-color: #004ac6;
        }

        .hero-copy {
            position: relative;
            z-index: 2;
            max-width: 660px;
            padding: 70px 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            margin-bottom: 22px;
            border-radius: 999px;
            color: #003ea8;
            background: rgba(219, 234, 254, 0.96);
            font-size: 13px;
            font-weight: 900;
        }

        .eyebrow-icon {
            width: 23px;
            height: 23px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            color: #ffffff;
            background: linear-gradient(135deg, #004ac6, #006b5f);
            font-size: 12px;
        }

        .hero-title {
            margin: 0 0 20px;
            color: #0b1c30;
            font-size: clamp(38px, 5vw, 62px);
            line-height: 1.06;
            letter-spacing: -2px;
            font-weight: 950;
        }

        .hero-title span {
            color: #004ac6;
        }

        .hero-description {
            margin: 0;
            max-width: 590px;
            color: #434655;
            font-size: 17px;
            line-height: 1.85;
        }

        .benefit-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 32px;
        }

        .benefit-card {
            min-height: 132px;
            padding: 18px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(195, 198, 215, 0.8);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
        }

        .benefit-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            margin-bottom: 12px;
            border-radius: 15px;
            color: #004ac6;
            background: #dbe1ff;
            font-size: 20px;
        }

        .benefit-title {
            margin-bottom: 6px;
            color: #0b1c30;
            font-size: 14px;
            font-weight: 900;
        }

        .benefit-text {
            margin: 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.55;
        }

        .left-footer {
            position: relative;
            z-index: 2;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }

        .login-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 48px;
            background: rgba(255, 255, 255, 0.56);
            backdrop-filter: blur(22px);
            border-left: 1px solid rgba(195, 198, 215, 0.65);
        }

        .login-card {
            width: 100%;
            max-width: 470px;
            padding: 34px;
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(195, 198, 215, 0.85);
            box-shadow: 0 28px 80px rgba(15, 23, 42, 0.13);
        }

        .login-card-header {
            margin-bottom: 28px;
        }

        .login-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            margin-bottom: 16px;
            border-radius: 999px;
            color: #006b5f;
            background: #ccfbf1;
            font-size: 12px;
            font-weight: 900;
        }

        .login-title {
            margin: 0 0 8px;
            color: #0b1c30;
            font-size: 30px;
            line-height: 1.2;
            letter-spacing: -0.7px;
            font-weight: 950;
        }

        .login-subtitle {
            margin: 0;
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #0b1c30;
            font-size: 14px;
            font-weight: 850;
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
            min-height: 50px;
            padding: 0 15px 0 46px;
            border-radius: 16px;
            border: 1px solid #c3c6d7;
            background: #f8f9ff;
            color: #0b1c30;
            font-size: 14px;
            font-weight: 650;
            outline: none;
            transition: 0.18s ease;
        }

        .form-input::placeholder {
            color: #8a8d9d;
            font-weight: 500;
        }

        .form-input:focus {
            border-color: #004ac6;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .form-error {
            margin-top: 7px;
            color: #ba1a1a;
            font-size: 12px;
            font-weight: 750;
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
            min-height: 52px;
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

        .submit-button:disabled {
            opacity: 0.72;
            cursor: not-allowed;
            transform: none;
        }

        .login-note {
            margin-top: 20px;
            padding: 16px;
            border-radius: 18px;
            color: #434655;
            background: #eff4ff;
            border: 1px solid #d3e4fe;
            font-size: 13px;
            line-height: 1.65;
        }

        .admin-link-box {
            margin-top: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }

        .admin-link-title {
            color: #0b1c30;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 4px;
        }

        .admin-link-text {
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
        }

        .admin-link {
            flex-shrink: 0;
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 0 13px;
            border-radius: 12px;
            color: #004ac6;
            background: #dbe1ff;
            font-size: 12px;
            font-weight: 900;
            transition: 0.18s ease;
        }

        .admin-link:hover {
            background: #c7d2fe;
        }

        @media (max-width: 1080px) {
            .patient-login-page {
                margin: -16px;
            }

            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-left {
                min-height: auto;
                padding: 26px;
            }

            .login-right {
                padding: 26px;
                border-left: 0;
                border-top: 1px solid rgba(195, 198, 215, 0.65);
            }

            .hero-copy {
                padding: 48px 0 28px;
            }

            .benefit-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 720px) {
            .patient-login-page {
                margin: -12px;
            }

            .brand-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .hero-title {
                font-size: 38px;
                letter-spacing: -1.1px;
            }

            .hero-description {
                font-size: 15px;
            }

            .benefit-grid {
                grid-template-columns: 1fr;
            }

            .login-right {
                padding: 18px;
            }

            .login-card {
                padding: 24px;
                border-radius: 26px;
            }

            .form-options {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-link-box {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-link {
                width: 100%;
            }
        }
    </style>

    <main class="login-shell">
        <section class="login-left">
            <div class="brand-row">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-logo">+</span>

                    <span>
                        <span class="brand-title">MedCare Hospital</span>
                        <span class="brand-subtitle">Sistem Catatan Pasien</span>
                    </span>
                </a>

                <a href="{{ route('home') }}" class="back-home">
                    ← Kembali ke Beranda
                </a>
            </div>

            <div class="hero-copy">
                <div class="eyebrow">
                    <span class="eyebrow-icon">✓</span>
                    Portal Pasien Rumah Sakit
                </div>

                <h1 class="hero-title">
                    Akses riwayat pelayanan pasien dengan lebih <span>mudah</span>.
                </h1>

                <p class="hero-description">
                    Portal pasien membantu pasien membuat appointment, melihat status appointment,
                    memantau riwayat kunjungan, melihat resep, dan mencetak ringkasan kunjungan
                    secara mandiri.
                </p>

                <div class="benefit-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon">📅</div>

                        <div class="benefit-title">
                            Appointment
                        </div>

                        <p class="benefit-text">
                            Buat dan pantau appointment langsung dari portal pasien.
                        </p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon">📋</div>

                        <div class="benefit-title">
                            Riwayat Kunjungan
                        </div>

                        <p class="benefit-text">
                            Lihat riwayat pemeriksaan dan data pelayanan sebelumnya.
                        </p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon">🖨️</div>

                        <div class="benefit-title">
                            Cetak Ringkasan
                        </div>

                        <p class="benefit-text">
                            Ringkasan kunjungan dapat dicetak saat dibutuhkan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="left-footer">
                © {{ date('Y') }} Sistem Catatan Pasien Rumah Sakit Berbasis Website.
            </div>
        </section>

        <section class="login-right">
            <div class="login-card">
                <div class="login-card-header">
                    <div class="login-badge">
                        👤 Login Pasien
                    </div>

                    <h2 class="login-title">
                        Masuk ke Portal Pasien
                    </h2>

                    <p class="login-subtitle">
                        Gunakan email dan password pasien yang telah terdaftar pada sistem.
                    </p>
                </div>

                <form wire:submit.prevent="login">
                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email
                        </label>

                        <div class="input-wrap">
                            <span class="input-icon">✉</span>

                            <input
                                wire:model.defer="email"
                                id="email"
                                type="email"
                                class="form-input"
                                placeholder="contoh@email.com"
                                autocomplete="email"
                                autofocus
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
                                wire:model.defer="password"
                                id="password"
                                type="password"
                                class="form-input"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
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
                                wire:model.defer="remember"
                                type="checkbox"
                                class="remember-checkbox"
                            >

                            <span>Ingat saya</span>
                        </label>

                        <div class="forgot-info">
                            Lupa akun? Hubungi petugas.
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="submit-button"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="login">
                            Masuk Portal Pasien
                        </span>

                        <span wire:loading wire:target="login">
                            Memproses...
                        </span>

                        <span>→</span>
                    </button>
                </form>

                <div class="login-note">
                    Portal ini hanya untuk pasien. Admin, dokter, perawat, dan petugas rekam medis
                    masuk melalui halaman Admin Panel.
                </div>

                <div class="admin-link-box">
                    <div>
                        <div class="admin-link-title">
                            Pengguna internal rumah sakit?
                        </div>

                        <div class="admin-link-text">
                            Masuk melalui Admin Panel sesuai hak akses.
                        </div>
                    </div>

                    <a href="/admin" class="admin-link">
                        Admin Panel
                    </a>
                </div>
            </div>
        </section>
    </main>
</div>