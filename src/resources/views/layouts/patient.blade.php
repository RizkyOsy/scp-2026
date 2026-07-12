<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Portal Pasien - Sistem Catatan Pasien' }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <style>
        :root {
            --patient-primary: #004ac6;
            --patient-primary-dark: #003ea8;
            --patient-secondary: #14b8a6;
            --patient-text: #0b1c30;
            --patient-muted: #64748b;
            --patient-border: #d3e4fe;
            --patient-soft: #eff4ff;
            --patient-bg: #f5f9ff;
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
            color: var(--patient-text);
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.10), transparent 34%),
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.10), transparent 32%),
                linear-gradient(135deg, #f8fbff 0%, #eef6ff 52%, #f7fffd 100%);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        textarea,
        select {
            font-family: inherit;
        }

        .patient-page {
            min-height: 100vh;
        }

        .patient-header {
            position: sticky;
            top: 0;
            z-index: 50;
            width: 100%;
            background: rgba(255, 255, 255, 0.88);
            border-bottom: 1px solid rgba(211, 228, 254, 0.86);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .patient-header-inner {
            width: min(1180px, calc(100% - 40px));
            min-height: 88px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .patient-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .patient-brand-logo {
            width: 48px;
            height: 48px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: #ffffff;
            background:
                radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.35), transparent 28%),
                linear-gradient(135deg, #0ea5e9, #004ac6);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.22);
            font-size: 17px;
            font-weight: 950;
            letter-spacing: -0.5px;
        }

        .patient-brand-text {
            min-width: 0;
            display: grid;
            gap: 2px;
        }

        .patient-brand-title {
            color: var(--patient-primary);
            font-size: 17px;
            line-height: 1.15;
            font-weight: 950;
            letter-spacing: -0.35px;
            white-space: nowrap;
        }

        .patient-brand-subtitle {
            color: #475569;
            font-size: 13px;
            line-height: 1.2;
            font-weight: 800;
            white-space: nowrap;
        }

        .patient-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex: 0 0 auto;
        }

        .patient-home-link {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 18px;
            border-radius: 999px;
            color: var(--patient-primary);
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #bfd3f3;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
            font-size: 14px;
            font-weight: 950;
            transition: 0.18s ease;
        }

        .patient-home-link:hover {
            transform: translateY(-1px);
            border-color: var(--patient-primary);
            box-shadow: 0 16px 34px rgba(37, 99, 235, 0.14);
        }

        .patient-home-icon {
            font-size: 15px;
            line-height: 1;
        }

        .patient-user-chip {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 0 14px;
            border-radius: 999px;
            color: #0f172a;
            background: #f8fbff;
            border: 1px solid #dbeafe;
            font-size: 13px;
            font-weight: 850;
        }

        .patient-user-avatar {
            width: 28px;
            height: 28px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 999px;
            color: #ffffff;
            background: linear-gradient(135deg, #14b8a6, #004ac6);
            font-size: 11px;
            font-weight: 950;
        }

        .patient-logout-form {
            margin: 0;
        }

        .patient-logout-button {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border: 0;
            border-radius: 999px;
            color: #ffffff;
            background: linear-gradient(135deg, #ef4444, #b91c1c);
            box-shadow: 0 12px 28px rgba(239, 68, 68, 0.18);
            font-size: 13px;
            font-weight: 950;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .patient-logout-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 34px rgba(239, 68, 68, 0.24);
        }

        .patient-main {
            min-height: calc(100vh - 88px);
        }

        .patient-print-hidden {
            display: block;
        }

        @media (max-width: 820px) {
            .patient-header-inner {
                width: min(100% - 24px, 1180px);
                min-height: 78px;
                gap: 12px;
            }

            .patient-brand {
                gap: 10px;
                flex: 1 1 auto;
            }

            .patient-brand-logo {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                font-size: 15px;
            }

            .patient-brand-title {
                font-size: 15px;
                max-width: 180px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .patient-brand-subtitle {
                font-size: 11px;
                max-width: 190px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .patient-header-actions {
                gap: 8px;
            }

            .patient-home-link {
                min-height: 40px;
                padding: 0 13px;
                border-radius: 999px;
                font-size: 12px;
                box-shadow: none;
            }

            .patient-home-text-full {
                display: none;
            }

            .patient-home-text-short {
                display: inline;
            }

            .patient-user-chip {
                display: none;
            }

            .patient-logout-button {
                min-height: 40px;
                width: 40px;
                padding: 0;
                border-radius: 14px;
                font-size: 0;
            }

            .patient-logout-button::before {
                content: "⎋";
                font-size: 17px;
                line-height: 1;
            }

            .patient-main {
                min-height: calc(100vh - 78px);
            }
        }

        @media (min-width: 821px) {
            .patient-home-text-short {
                display: none;
            }
        }

        @media (max-width: 420px) {
            .patient-header-inner {
                width: min(100% - 20px, 1180px);
                min-height: 74px;
            }

            .patient-brand-logo {
                width: 40px;
                height: 40px;
                border-radius: 13px;
            }

            .patient-brand-title {
                max-width: 160px;
                font-size: 14px;
            }

            .patient-brand-subtitle {
                max-width: 165px;
                font-size: 10.5px;
            }

            .patient-home-link {
                min-height: 38px;
                padding: 0 12px;
                font-size: 12px;
            }
        }

        @media print {
            body {
                background: #ffffff !important;
            }

            .patient-header,
            .patient-print-hidden {
                display: none !important;
            }

            .patient-main {
                min-height: auto !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $isPrintPage = request()->routeIs('patient.visits.print')
            || request()->is('patient/visits/*/print');

        $user = auth()->user();

        $initials = collect(explode(' ', trim((string) ($user?->name ?? 'Pasien'))))
            ->filter()
            ->map(fn ($word) => mb_substr($word, 0, 1))
            ->take(2)
            ->implode('');

        $initials = $initials !== '' ? strtoupper($initials) : 'P';
    @endphp

    <div class="patient-page">
        @unless ($isPrintPage)
            <header class="patient-header patient-print-hidden">
                <div class="patient-header-inner">
                    <a href="{{ route('home') }}" class="patient-brand" aria-label="Sistem Catatan Pasien">
                        <div class="patient-brand-logo">
                            RS
                        </div>

                        <div class="patient-brand-text">
                            <div class="patient-brand-title">
                                Sistem Catatan Pasien
                            </div>

                            <div class="patient-brand-subtitle">
                                Rumah Sakit Berbasis Website
                            </div>
                        </div>
                    </a>

                    <div class="patient-header-actions">
                        <a href="{{ route('home') }}" class="patient-home-link">
                            <span class="patient-home-icon">←</span>
                            <span class="patient-home-text-full">Kembali ke Beranda</span>
                            <span class="patient-home-text-short">Beranda</span>
                        </a>

                        @auth
                            <div class="patient-user-chip">
                                <span class="patient-user-avatar">
                                    {{ $initials }}
                                </span>

                                <span>
                                    {{ auth()->user()->name }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('patient.logout') }}" class="patient-logout-form">
                                @csrf

                                <button type="submit" class="patient-logout-button">
                                    Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </header>
        @endunless

        <main class="patient-main">
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </main>
    </div>

    @livewireScripts

    @stack('scripts')
</body>
</html>