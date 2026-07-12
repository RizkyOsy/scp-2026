<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Catatan Pasien Rumah Sakit Berbasis Website</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #004ac6;
            --primary-dark: #003ea8;
            --secondary: #14b8a6;
            --secondary-soft: #ccfbf1;
            --text: #0b1c30;
            --muted: #64748b;
            --soft: #eff4ff;
            --border: #d3e4fe;
            --white: #ffffff;
            --shadow: 0 22px 70px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.08), transparent 30%),
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.08), transparent 28%),
                linear-gradient(135deg, #f8fbff 0%, #eef6ff 48%, #f7fffd 100%);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page-shell {
            width: min(100% - 32px, 1680px);
            margin: 0 auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 50;
            width: 100%;
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid rgba(211, 228, 254, 0.9);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .header-inner {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-logo {
            width: 32px;
            height: 32px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: #ffffff;
            background: linear-gradient(135deg, #0ea5e9, #004ac6);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.22);
            font-size: 18px;
            font-weight: 950;
        }

        .brand-text {
            display: grid;
            gap: 2px;
            min-width: 0;
        }

        .brand-title {
            color: var(--primary);
            font-size: 22px;
            line-height: 1.1;
            font-weight: 950;
            letter-spacing: -0.6px;
            white-space: nowrap;
        }

        .brand-subtitle {
            display: none;
            color: #475569;
            font-size: 13px;
            line-height: 1.2;
            font-weight: 800;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 34px;
        }

        .nav-link {
            position: relative;
            color: #334155;
            font-size: 14px;
            font-weight: 850;
            transition: 0.18s ease;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: -27px;
            width: 0;
            height: 3px;
            border-radius: 999px;
            background: var(--primary);
            transform: translateX(-50%);
            transition: 0.18s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .login-button {
            position: relative;
            overflow: hidden;
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 22px 0 18px;
            border-radius: 999px;
            color: #ffffff;
            background:
                radial-gradient(circle at 20% 15%, rgba(255, 255, 255, 0.34), transparent 28%),
                linear-gradient(135deg, #0ea5e9 0%, var(--primary) 52%, var(--primary-dark) 100%);
            border: 1px solid rgba(255, 255, 255, 0.42);
            box-shadow:
                0 16px 34px rgba(37, 99, 235, 0.24),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
            font-size: 14px;
            font-weight: 950;
            letter-spacing: -0.2px;
            transition: 0.2s ease;
        }

        .login-button::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                120deg,
                transparent 0%,
                rgba(255, 255, 255, 0.28) 45%,
                transparent 70%
            );
            transform: translateX(-120%);
            transition: 0.45s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow:
                0 22px 46px rgba(37, 99, 235, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.32);
        }

        .login-button:hover::before {
            transform: translateX(120%);
        }

        .login-button-icon,
        .login-button-text {
            position: relative;
            z-index: 2;
        }

        .login-button-icon {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            color: var(--primary);
            background: rgba(255, 255, 255, 0.92);
            font-size: 14px;
            line-height: 1;
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.08);
        }

        .login-button-text-mobile {
            display: none;
        }

        .hero-section {
            min-height: 675px;
            display: flex;
            align-items: center;
            padding: 62px 0 64px;
            background: #edf4ff;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 64px;
            align-items: center;
        }

        .hero-content {
            max-width: 760px;
        }

        .hero-title {
            margin: 0 0 30px;
            color: var(--text);
            font-size: clamp(48px, 4.8vw, 68px);
            line-height: 1.08;
            letter-spacing: -2.2px;
            font-weight: 950;
        }

        .hero-description {
            max-width: 720px;
            margin: 0 0 38px;
            color: #334155;
            font-size: 19px;
            line-height: 1.75;
            font-weight: 500;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        .primary-button,
        .secondary-button {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 950;
            transition: 0.18s ease;
        }

        .primary-button {
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 18px 36px rgba(37, 99, 235, 0.22);
        }

        .primary-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 22px 44px rgba(37, 99, 235, 0.30);
        }

        .secondary-button {
            color: var(--primary);
            background: #ffffff;
            border: 1px solid var(--primary);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.04);
        }

        .secondary-button:hover {
            background: #eff6ff;
            transform: translateY(-1px);
        }

        .hero-image-wrap {
            position: relative;
            min-height: 470px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-image-back {
            position: absolute;
            width: 88%;
            height: 86%;
            border-radius: 26px;
            background: rgba(37, 99, 235, 0.09);
            transform: rotate(3deg);
            z-index: 1;
        }

        .hero-image-card {
            position: relative;
            z-index: 2;
            width: min(100%, 700px);
            padding: 18px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(211, 228, 254, 0.95);
            box-shadow: 0 26px 60px rgba(15, 23, 42, 0.12);
        }

        .hero-image-frame {
            padding: 14px;
            border-radius: 20px;
            background: #eef4ff;
        }

        .hero-image {
            width: 100%;
            height: 360px;
            display: block;
            object-fit: cover;
            border-radius: 18px;
        }

        .section {
            padding: 64px 0;
        }

        .section-head {
            max-width: 780px;
            margin: 0 auto 38px;
            text-align: center;
        }

        .section-title {
            margin: 0 0 16px;
            color: var(--text);
            font-size: clamp(32px, 3vw, 46px);
            line-height: 1.12;
            letter-spacing: -1.2px;
            font-weight: 950;
        }

        .section-description {
            margin: 0;
            color: #475569;
            font-size: 17px;
            line-height: 1.75;
            font-weight: 500;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
        }

        .features-row {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 22px;
            grid-column: 1 / -1;
        }

        .feature-card {
            position: relative;
            overflow: hidden;
            min-height: 220px;
            padding: 34px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--border);
            box-shadow: 0 18px 48px rgba(15, 23, 42, 0.06);
            transition: 0.18s ease;
        }

        .feature-card::after {
            content: "";
            position: absolute;
            right: -72px;
            top: -72px;
            width: 170px;
            height: 170px;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.045);
            pointer-events: none;
        }

        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.10);
        }

        .feature-card-horizontal {
            display: grid;
            grid-template-columns: 58px 1fr;
            gap: 22px;
            align-items: center;
        }

        .feature-icon-plain {
            position: relative;
            z-index: 2;
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            color: var(--primary);
        }

        .feature-icon-plain.green {
            color: #0f766e;
        }

        .feature-card-horizontal .feature-icon-plain {
            margin-bottom: 0;
        }

        .feature-content {
            position: relative;
            z-index: 2;
        }

        .feature-title {
            position: relative;
            z-index: 2;
            margin: 0 0 12px;
            color: var(--text);
            font-size: 24px;
            line-height: 1.25;
            letter-spacing: -0.5px;
            font-weight: 950;
        }

        .feature-description {
            position: relative;
            z-index: 2;
            margin: 0;
            color: #334155;
            font-size: 16px;
            line-height: 1.7;
            font-weight: 500;
        }

        .feature-svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .benefits-section {
            padding: 64px 0;
            background: rgba(255, 255, 255, 0.42);
        }

        .benefits-card {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 34px;
            align-items: center;
            padding: 42px;
            border-radius: 28px;
            background:
                radial-gradient(circle at 8% 12%, rgba(20, 184, 166, 0.12), transparent 30%),
                linear-gradient(135deg, #ffffff 0%, #eff4ff 100%);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .benefit-title {
            margin: 0 0 14px;
            color: var(--text);
            font-size: clamp(30px, 3vw, 48px);
            line-height: 1.12;
            letter-spacing: -1.4px;
            font-weight: 950;
        }

        .benefit-title span {
            color: var(--primary);
        }

        .benefit-description {
            margin: 0;
            color: #475569;
            font-size: 16px;
            line-height: 1.85;
        }

        .benefit-list {
            display: grid;
            gap: 14px;
        }

        .benefit-item {
            display: grid;
            grid-template-columns: 46px 1fr;
            gap: 14px;
            align-items: flex-start;
            padding: 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid rgba(211, 228, 254, 0.95);
        }

        .benefit-item-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: var(--primary);
            background: #dbeafe;
            font-size: 22px;
        }

        .benefit-item-title {
            margin: 0 0 6px;
            color: var(--text);
            font-size: 16px;
            line-height: 1.3;
            font-weight: 950;
        }

        .benefit-item-text {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.65;
            font-weight: 650;
        }

        .cta-section {
            padding: 64px 0;
        }

        .cta-card {
            position: relative;
            overflow: hidden;
            padding: 48px;
            border-radius: 28px;
            color: #ffffff;
            background:
                radial-gradient(circle at 12% 10%, rgba(255, 255, 255, 0.22), transparent 26%),
                linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 28px 80px rgba(37, 99, 235, 0.24);
        }

        .cta-card::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -80px;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
        }

        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 820px;
        }

        .cta-title {
            margin: 0 0 14px;
            font-size: clamp(32px, 3.8vw, 56px);
            line-height: 1.1;
            letter-spacing: -1.5px;
            font-weight: 950;
        }

        .cta-text {
            max-width: 720px;
            margin: 0 0 26px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 16px;
            line-height: 1.85;
        }

        .cta-button {
            min-height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 24px;
            border-radius: 14px;
            color: var(--primary);
            background: #ffffff;
            font-size: 15px;
            font-weight: 950;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.14);
            transition: 0.18s ease;
        }

        .cta-button:hover {
            transform: translateY(-1px);
        }

        .site-footer {
            padding: 24px 0 34px;
            border-top: 1px solid rgba(211, 228, 254, 0.85);
            background: rgba(255, 255, 255, 0.64);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 700;
        }

        .footer-brand {
            color: var(--primary);
            font-weight: 950;
        }

        @media (max-width: 1180px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 42px;
            }

            .hero-section {
                min-height: auto;
            }

            .features-grid,
            .features-row {
                grid-template-columns: 1fr;
            }

            .benefits-card {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 860px) {
            .nav-menu {
                display: none;
            }

            .page-shell {
                width: min(100% - 28px, 1680px);
            }

            .header-inner {
                min-height: 74px;
            }

            .brand-logo {
                width: 34px;
                height: 34px;
                border-radius: 9px;
                font-size: 18px;
            }

            .brand-title {
                font-size: 19px;
            }

            .brand-subtitle {
                font-size: 11px;
            }

            .login-button {
                min-height: 42px;
                padding: 0 15px 0 10px;
                border-radius: 999px;
                font-size: 13px;
            }

            .login-button-icon {
                width: 25px;
                height: 25px;
                font-size: 12px;
            }

            .hero-section {
                padding: 48px 0 52px;
            }

            .hero-title {
                font-size: 42px;
                letter-spacing: -1.4px;
            }

            .hero-description {
                font-size: 16px;
                line-height: 1.75;
            }

            .hero-actions {
                display: grid;
                grid-template-columns: 1fr;
            }

            .primary-button,
            .secondary-button {
                width: 100%;
            }

            .hero-image-card {
                padding: 14px;
                border-radius: 20px;
            }

            .hero-image-frame {
                padding: 10px;
                border-radius: 16px;
            }

            .hero-image {
                height: 280px;
                border-radius: 14px;
            }

            .section {
                padding: 48px 0;
            }

            .section-head {
                text-align: center;
                margin-bottom: 28px;
            }

            .features-grid,
            .features-row {
                gap: 18px;
            }

            .feature-card,
            .feature-card-horizontal {
                min-height: auto;
                padding: 28px;
                border-radius: 20px;
                display: block;
            }

            .feature-card-horizontal .feature-icon-plain {
                margin-bottom: 18px;
            }

            .feature-title {
                font-size: 23px;
            }

            .feature-description {
                font-size: 15px;
                line-height: 1.7;
            }

            .benefits-card {
                padding: 28px;
                border-radius: 24px;
            }

            .benefit-item {
                grid-template-columns: 42px 1fr;
                padding: 15px;
                border-radius: 18px;
            }

            .benefit-item-icon {
                width: 42px;
                height: 42px;
                border-radius: 13px;
                font-size: 20px;
            }

            .cta-card {
                padding: 30px;
                border-radius: 24px;
            }

            .footer-inner {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 520px) {
            .page-shell {
                width: min(100% - 24px, 1680px);
            }

            .header-inner {
                gap: 12px;
            }

            .brand {
                gap: 10px;
            }

            .brand-title {
                max-width: 175px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .login-button {
                width: auto;
                min-width: 92px;
                min-height: 40px;
                padding: 0 12px 0 8px;
                gap: 7px;
                font-size: 12px;
            }

            .login-button-icon {
                width: 24px;
                height: 24px;
                font-size: 11px;
            }

            .login-button-text-desktop {
                display: none;
            }

            .login-button-text-mobile {
                display: inline;
            }

            .hero-title {
                font-size: 36px;
            }

            .hero-image {
                height: 220px;
            }

            .benefit-title,
            .section-title,
            .cta-title {
                letter-spacing: -0.9px;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="page-shell">
            <div class="header-inner">
                <a href="{{ route('home') }}" class="brand">
                    <div class="brand-logo">
                        ✚
                    </div>

                    <div class="brand-text">
                        <div class="brand-title">
                            MedCare Hospital
                        </div>

                        <div class="brand-subtitle">
                            Sistem Catatan Pasien
                        </div>
                    </div>
                </a>

                <nav class="nav-menu" aria-label="Navigasi utama">
                    <a href="#beranda" class="nav-link active">Beranda</a>
                    <a href="#fitur" class="nav-link">Fitur</a>
                    <a href="#manfaat" class="nav-link">Manfaat</a>
                </nav>

                <div class="header-actions">
                    <a href="{{ route('patient.login') }}" class="login-button">
                        <span class="login-button-icon">👤</span>
                        <span class="login-button-text login-button-text-desktop">Login Pasien</span>
                        <span class="login-button-text login-button-text-mobile">Login</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="beranda" class="hero-section">
            <div class="page-shell">
                <div class="hero-grid">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            Solusi Manajemen Catatan Pasien Terpadu
                        </h1>

                        <p class="hero-description">
                            Sistem catatan pasien modern untuk membantu rumah sakit mengelola data pasien,
                            appointment, kunjungan, tanda vital, catatan medis, resep, dan ringkasan kunjungan
                            secara lebih efisien.
                        </p>

                        <div class="hero-actions">
                            <a href="{{ route('patient.login') }}" class="primary-button">
                                Mulai Sekarang
                            </a>

                            <a href="#fitur" class="secondary-button">
                                Pelajari Lebih Lanjut
                            </a>
                        </div>
                    </div>

                    <div class="hero-image-wrap">
                        <div class="hero-image-back"></div>

                        <div class="hero-image-card">
                            <div class="hero-image-frame">
                                <img
                                    src="{{ asset('images/hero-medical.png') }}"
                                    alt="Ilustrasi konsultasi dokter dan pasien"
                                    class="hero-image"
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="section">
            <div class="page-shell">
                <div class="section-head">
                    <h2 class="section-title">
                        Fitur Unggulan
                    </h2>

                    <p class="section-description">
                        Berbagai modul dirancang khusus untuk meningkatkan efisiensi pelayanan rumah sakit.
                    </p>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon-plain">
                            <svg class="feature-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 7h8"></path>
                                <path d="M4 12h8"></path>
                                <path d="M4 17h8"></path>
                                <circle cx="17" cy="8" r="2.3"></circle>
                                <path d="M13.8 17.5c.8-2 2.2-3 4.2-3s3.4 1 4.2 3"></path>
                            </svg>
                        </div>

                        <h3 class="feature-title">
                            Data Pasien Terpusat
                        </h3>

                        <p class="feature-description">
                            Kelola nomor rekam medis, identitas pasien, appointment, riwayat kunjungan, dan
                            informasi pasien dalam satu sistem yang aman.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon-plain green">
                            <svg class="feature-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3.5" y="5" width="17" height="15.5" rx="2.4"></rect>
                                <path d="M8 3.5v3"></path>
                                <path d="M16 3.5v3"></path>
                                <path d="M3.5 9.5h17"></path>
                                <path d="M8 13h3"></path>
                                <path d="M13 13h3"></path>
                                <path d="M8 17h3"></path>
                                <path d="M13 17h3"></path>
                            </svg>
                        </div>

                        <h3 class="feature-title">
                            Appointment Online
                        </h3>

                        <p class="feature-description">
                            Pasien dapat membuat appointment secara mandiri melalui portal pasien.
                        </p>
                    </div>

                    <div class="features-row">
                        <div class="feature-card">
                            <div class="feature-icon-plain">
                                <svg class="feature-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="6.5" width="16" height="11.5" rx="2.3"></rect>
                                    <path d="M12 4v5"></path>
                                    <path d="M9.5 6.5h5"></path>
                                    <path d="M8 12h2.5"></path>
                                    <path d="M13.5 12H16"></path>
                                    <path d="M8 15h8"></path>
                                </svg>
                            </div>

                            <h3 class="feature-title">
                                Catatan Medis Digital
                            </h3>

                            <p class="feature-description">
                                Dokter dapat mencatat diagnosis, SOAP, tindakan, rencana pemeriksaan, dan hasil
                                pelayanan pasien.
                            </p>
                        </div>

                        <div class="feature-card feature-card-horizontal">
                            <div class="feature-icon-plain green">
                                <svg class="feature-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M8 4.5h8l3 3V18a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V6.5a2 2 0 0 1 2-2Z"></path>
                                    <path d="M16 4.5V8h3"></path>
                                    <path d="M9 12h6"></path>
                                    <path d="M9 15h4"></path>
                                    <circle cx="16.5" cy="16.5" r="2.2"></circle>
                                    <path d="M18.1 18.1 20 20"></path>
                                </svg>
                            </div>

                            <div class="feature-content">
                                <h3 class="feature-title">
                                    Resep dan Ringkasan Kunjungan
                                </h3>

                                <p class="feature-description">
                                    Dokter dapat membuat resep, sedangkan pasien dapat melihat riwayat kunjungan
                                    dan mencetak ringkasan kunjungan melalui portal pasien.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="manfaat" class="benefits-section">
            <div class="page-shell">
                <div class="benefits-card">
                    <div>
                        <h2 class="benefit-title">
                            Pelayanan rumah sakit menjadi lebih <span>terarah</span>.
                        </h2>

                        <p class="benefit-description">
                            Sistem ini membantu pihak rumah sakit mengurangi pencatatan manual,
                            mempercepat pencarian data, serta memberi pasien akses mandiri untuk melihat
                            informasi pelayanan yang sudah diterima.
                        </p>
                    </div>

                    <div class="benefit-list">
                        <div class="benefit-item">
                            <div class="benefit-item-icon">
                                ⚡
                            </div>

                            <div>
                                <h3 class="benefit-item-title">
                                    Proses lebih cepat
                                </h3>

                                <p class="benefit-item-text">
                                    Data pasien, appointment, dan kunjungan dapat diakses tanpa mencari dokumen manual.
                                </p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-item-icon">
                                📄
                            </div>

                            <div>
                                <h3 class="benefit-item-title">
                                    Riwayat terdokumentasi
                                </h3>

                                <p class="benefit-item-text">
                                    Riwayat kunjungan dan catatan pelayanan pasien tersimpan secara digital.
                                </p>
                            </div>
                        </div>

                        <div class="benefit-item">
                            <div class="benefit-item-icon">
                                🖨️
                            </div>

                            <div>
                                <h3 class="benefit-item-title">
                                    Ringkasan dapat dicetak
                                </h3>

                                <p class="benefit-item-text">
                                    Pasien dapat melihat dan mencetak ringkasan kunjungan melalui portal pasien.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="portal" class="cta-section">
            <div class="page-shell">
                <div class="cta-card">
                    <div class="cta-content">
                        <h2 class="cta-title">
                            Akses portal pasien sekarang.
                        </h2>

                        <p class="cta-text">
                            Pasien dapat masuk ke portal untuk membuat appointment, memantau status jadwal,
                            melihat riwayat kunjungan, dan mencetak ringkasan kunjungan secara mandiri.
                        </p>

                        <a href="{{ route('patient.login') }}" class="cta-button">
                            Login Portal Pasien →
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="page-shell">
            <div class="footer-inner">
                <div>
                    <span class="footer-brand">MedCare Hospital</span> — Sistem Catatan Pasien Rumah Sakit Berbasis Website.
                </div>

                <div>
                    © {{ date('Y') }}. Seluruh hak cipta dilindungi.
                </div>
            </div>
        </div>
    </footer>
</body>
</html>