<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ $title ?? 'Portal Pasien - Sistem Catatan Pasien' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.10), transparent 28%),
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.10), transparent 22%),
                linear-gradient(135deg, #f8fbff 0%, #f1f6ff 52%, #ecf8f7 100%);
            color: #0f172a;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .patient-layout {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .patient-header {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.88);
            border-bottom: 1px solid #dbe7f5;
        }

        .patient-header-inner {
            width: min(1280px, calc(100% - 32px));
            margin: 0 auto;
            min-height: 88px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: #ffffff;
            font-size: 18px;
            font-weight: 900;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.22);
            flex-shrink: 0;
        }

        .brand-text {
            min-width: 0;
        }

        .brand-title {
            display: block;
            color: #1d4ed8;
            font-size: 15px;
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -0.2px;
        }

        .brand-subtitle {
            display: block;
            margin-top: 2px;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.2;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 46px;
            padding: 6px 10px 6px 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid #dbe7f5;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            color: #1d4ed8;
            background: #dbeafe;
            font-size: 12px;
            font-weight: 900;
            flex-shrink: 0;
        }

        .user-name {
            color: #0f172a;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .home-link {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 900;
            transition: all 0.18s ease;
            white-space: nowrap;
        }

        .home-link:hover {
            background: #eff6ff;
            border-color: #1d4ed8;
        }

        .logout-button {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 16px;
            border: 0;
            border-radius: 14px;
            background: #ef4444;
            color: #ffffff;
            font-size: 13px;
            font-weight: 900;
            cursor: pointer;
            transition: all 0.18s ease;
            white-space: nowrap;
            box-shadow: 0 12px 28px rgba(239, 68, 68, 0.18);
        }

        .logout-button:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .patient-main {
            flex: 1;
        }

        .patient-page-wrap {
            width: 100%;
        }

        .guest-header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        @media (max-width: 860px) {
            .patient-header-inner {
                width: min(100% - 24px, 1280px);
                min-height: auto;
                padding: 14px 0;
                align-items: flex-start;
                flex-direction: column;
            }

            .header-right,
            .guest-header-right {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 640px) {
            .header-right,
            .guest-header-right {
                align-items: stretch;
                flex-direction: column;
            }

            .user-chip,
            .home-link,
            .logout-button {
                width: 100%;
            }
        }

        @media print {
            body {
                background: #ffffff !important;
            }

            .patient-header {
                display: none !important;
            }

            .patient-layout {
                min-height: auto !important;
                display: block !important;
            }

            .patient-main {
                display: block !important;
            }

            .patient-page-wrap {
                display: block !important;
                width: 100% !important;
            }
        }

        [wire\:cloak] {
            display: none !important;
        }
    </style>

    @livewireStyles
</head>

<body>
    @php
        $user = auth()->user();

        $userName = $user?->name ?? 'Pasien';

        $userInitials = collect(explode(' ', $userName))
            ->filter()
            ->map(fn ($word) => mb_substr($word, 0, 1))
            ->take(2)
            ->implode('');

        $homeUrl = \Illuminate\Support\Facades\Route::has('home')
            ? route('home')
            : url('/');

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('patient.dashboard')
            ? route('patient.dashboard')
            : url('/patient/dashboard');

        $loginUrl = \Illuminate\Support\Facades\Route::has('patient.login')
            ? route('patient.login')
            : url('/patient/login');

        $logoutRouteExists = \Illuminate\Support\Facades\Route::has('patient.logout');

        $isPatientDashboard = request()->routeIs('patient.dashboard');

        $isPatientPrintPage = request()->routeIs('patient.visits.print')
            || request()->is('patient/visits/*/print');
    @endphp

    <div class="patient-layout">
        @unless ($isPatientPrintPage)
            <header class="patient-header">
                <div class="patient-header-inner">
                    <a href="{{ $user ? $dashboardUrl : $homeUrl }}" class="brand-link">
                        <span class="brand-logo">RS</span>

                        <span class="brand-text">
                            <span class="brand-title">
                                {{ $user ? 'Portal Pasien Rumah Sakit' : 'Sistem Catatan Pasien' }}
                            </span>

                            <span class="brand-subtitle">
                                Rumah Sakit Berbasis Website
                            </span>
                        </span>
                    </a>

                    @if ($user)
                        <div class="header-right">
                            <div class="user-chip">
                                <span class="user-avatar">
                                    {{ $userInitials ?: 'P' }}
                                </span>

                                <span class="user-name">
                                    {{ $userName }}
                                </span>
                            </div>

                            <a href="{{ $homeUrl }}" class="home-link">
                                Kembali ke Beranda
                            </a>

                            @if (! $isPatientDashboard)
                                @if ($logoutRouteExists)
                                    <form action="{{ route('patient.logout') }}" method="POST" style="margin: 0;">
                                        @csrf

                                        <button type="submit" class="logout-button">
                                            Logout
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ $loginUrl }}" class="logout-button">
                                        Logout
                                    </a>
                                @endif
                            @endif
                        </div>
                    @else
                        <div class="guest-header-right">
                            <a href="{{ $homeUrl }}" class="home-link">
                                Kembali ke Beranda
                            </a>
                        </div>
                    @endif
                </div>
            </header>
        @endunless

        <main class="patient-main">
            <div class="patient-page-wrap">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>