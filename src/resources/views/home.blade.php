<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>

    <title>Sistem Catatan Pasien Rumah Sakit Berbasis Website</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container": "#e5eeff",
                        "secondary": "#006b5f",
                        "on-background": "#0b1c30",
                        "on-surface": "#0b1c30",
                        "on-primary": "#ffffff",
                        "surface-container-high": "#dce9ff",
                        "surface-container-low": "#eff4ff",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#d3e4fe",
                        "background": "#f8f9ff",
                        "primary": "#004ac6",
                        "primary-fixed": "#dbe1ff",
                        "on-primary-fixed-variant": "#003ea8",
                        "secondary-container": "#6df5e1",
                        "on-secondary-container": "#006f64",
                        "on-surface-variant": "#434655"
                    },
                    fontFamily: {
                        "body": ["Inter"]
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 1,
                'wght' 500,
                'GRAD' 0,
                'opsz' 24;
        }

        .page-shell {
            width: min(100% - 32px, 1680px);
            margin-left: auto;
            margin-right: auto;
        }

        @media (min-width: 768px) {
            .page-shell {
                width: min(100% - 56px, 1680px);
            }
        }

        @media (min-width: 1280px) {
            .page-shell {
                width: min(100% - 80px, 1680px);
            }
        }

        @media (min-width: 1536px) {
            .page-shell {
                width: min(100% - 96px, 1680px);
            }
        }
    </style>
</head>

<body class="bg-background text-on-background antialiased min-h-screen flex flex-col pt-16">
    <header class="bg-surface-container-lowest fixed top-0 w-full z-50 shadow-sm h-16">
        <div class="page-shell h-16 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-4">
                <span class="material-symbols-outlined text-primary text-2xl">
                    local_hospital
                </span>

                <span class="text-xl font-bold text-primary">
                    MedCare Hospital
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a class="text-primary font-bold border-b-2 border-primary text-sm py-4" href="#">
                    Beranda
                </a>

                <a class="text-on-surface-variant hover:text-primary transition-colors text-sm font-medium py-4" href="#fitur">
                    Fitur
                </a>

                <a class="text-on-surface-variant hover:text-primary transition-colors text-sm font-medium py-4" href="#manfaat">
                    Manfaat
                </a>
            </nav>

            <div class="flex items-center gap-4">
                <a
                    href="{{ route('patient.login') }}"
                    class="px-5 py-2 text-sm font-semibold text-primary border border-primary rounded hover:bg-surface-container-low transition-colors"
                >
                    Login Pasien
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <section class="relative bg-surface-container-low overflow-hidden py-16 md:py-24">
            <div class="page-shell flex flex-col md:flex-row items-center gap-12 xl:gap-16 relative z-10">
                <div class="md:w-[46%] flex flex-col gap-4">
                    <h1 class="font-bold text-on-surface text-4xl md:text-5xl lg:text-6xl leading-tight max-w-[760px]">
                        Solusi Manajemen Catatan Pasien Terpadu
                    </h1>

                    <p class="text-lg text-on-surface-variant mt-4 max-w-[680px] leading-relaxed">
                        Sistem catatan pasien modern untuk membantu rumah sakit mengelola data pasien,
                        appointment, kunjungan, tanda vital, catatan medis, resep, dan ringkasan kunjungan
                        secara lebih efisien.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-6">
                        <a
                            href="{{ route('patient.login') }}"
                            class="px-6 py-3 text-sm font-semibold bg-primary text-on-primary rounded-lg shadow-md hover:bg-on-primary-fixed-variant transition-all hover:-translate-y-1"
                        >
                            Mulai Sekarang
                        </a>

                        <a
                            href="#fitur"
                            class="px-6 py-3 text-sm font-semibold text-primary bg-surface-container-lowest border border-primary rounded-lg hover:bg-surface-container-low transition-colors"
                        >
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>

                <div class="md:w-[54%] w-full mt-10 md:mt-0 relative">
                    <div class="absolute inset-0 bg-primary/10 rounded-3xl transform rotate-3 scale-105"></div>

                    <img
                        alt="Dokter dan pasien"
                        class="relative z-10 w-full h-auto rounded-3xl shadow-xl object-cover aspect-video"
                        src="{{ asset('images/hero-medical.png') }}"
                    >
                </div>
            </div>
        </section>

        <section class="py-16 bg-background" id="fitur">
            <div class="page-shell">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-on-surface">
                        Fitur Unggulan
                    </h2>

                    <p class="text-base text-on-surface-variant mt-4">
                        Berbagai modul dirancang khusus untuk meningkatkan efisiensi pelayanan rumah sakit.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2 bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow border border-surface-container-high relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-bl-full opacity-40 group-hover:scale-110 transition-transform"></div>

                        <span class="material-symbols-outlined text-4xl text-primary mb-4">
                            patient_list
                        </span>

                        <h3 class="text-xl font-semibold text-on-surface mb-2">
                            Data Pasien Terpusat
                        </h3>

                        <p class="text-base text-on-surface-variant max-w-2xl leading-relaxed">
                            Kelola nomor rekam medis, identitas pasien, appointment, riwayat kunjungan,
                            dan informasi pasien dalam satu sistem yang aman.
                        </p>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow border border-surface-container-high flex flex-col justify-between">
                        <div>
                            <span class="material-symbols-outlined text-4xl text-secondary mb-4">
                                calendar_month
                            </span>

                            <h3 class="text-xl font-semibold text-on-surface mb-2">
                                Appointment Online
                            </h3>

                            <p class="text-base text-on-surface-variant leading-relaxed">
                                Pasien dapat membuat appointment secara mandiri melalui portal pasien.
                            </p>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow border border-surface-container-high">
                        <span class="material-symbols-outlined text-4xl text-primary mb-4">
                            medical_information
                        </span>

                        <h3 class="text-xl font-semibold text-on-surface mb-2">
                            Catatan Medis Digital
                        </h3>

                        <p class="text-base text-on-surface-variant leading-relaxed">
                            Dokter dapat mencatat diagnosis, SOAP, tindakan, rencana pemeriksaan,
                            dan hasil pelayanan pasien.
                        </p>
                    </div>

                    <div class="md:col-span-2 bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow border border-surface-container-high flex items-center gap-8">
                        <div class="flex-shrink-0 w-16 h-16 bg-secondary-container rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl text-on-secondary-container">
                                prescriptions
                            </span>
                        </div>

                        <div>
                            <h3 class="text-xl font-semibold text-on-surface mb-2">
                                Resep dan Ringkasan Kunjungan
                            </h3>

                            <p class="text-base text-on-surface-variant leading-relaxed">
                                Dokter dapat membuat resep, sedangkan pasien dapat melihat riwayat kunjungan
                                dan mencetak ringkasan kunjungan melalui portal pasien.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-surface-container-low" id="manfaat">
            <div class="page-shell">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-on-surface">
                        Manfaat Sistem untuk Pelayanan Rumah Sakit
                    </h2>

                    <p class="text-base text-on-surface-variant mt-4 max-w-3xl mx-auto leading-relaxed">
                        Sistem ini membantu proses pelayanan pasien menjadi lebih rapi, cepat,
                        mudah dipantau, dan terdokumentasi dengan baik.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-all hover:-translate-y-1 border border-surface-container-high">
                        <div class="w-14 h-14 rounded-2xl bg-primary-fixed flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-primary text-3xl">
                                folder_managed
                            </span>
                        </div>

                        <h3 class="text-xl font-semibold text-on-surface mb-3">
                            Data Lebih Tertata
                        </h3>

                        <p class="text-base text-on-surface-variant leading-relaxed">
                            Data pasien, appointment, kunjungan, catatan medis, resep, dan lampiran tersimpan
                            dalam satu sistem yang saling terhubung.
                        </p>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-all hover:-translate-y-1 border border-surface-container-high">
                        <div class="w-14 h-14 rounded-2xl bg-secondary-container flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-secondary text-3xl">
                                speed
                            </span>
                        </div>

                        <h3 class="text-xl font-semibold text-on-surface mb-3">
                            Pelayanan Lebih Cepat
                        </h3>

                        <p class="text-base text-on-surface-variant leading-relaxed">
                            Petugas, perawat, dan dokter dapat mengakses data yang dibutuhkan tanpa harus
                            mencari catatan pasien secara manual.
                        </p>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-all hover:-translate-y-1 border border-surface-container-high">
                        <div class="w-14 h-14 rounded-2xl bg-primary-fixed flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-primary text-3xl">
                                manage_search
                            </span>
                        </div>

                        <h3 class="text-xl font-semibold text-on-surface mb-3">
                            Riwayat Mudah Dipantau
                        </h3>

                        <p class="text-base text-on-surface-variant leading-relaxed">
                            Pasien dapat melihat status appointment, riwayat kunjungan, resep, serta
                            ringkasan kunjungan melalui portal pasien.
                        </p>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-sm hover:shadow-md transition-all hover:-translate-y-1 border border-surface-container-high">
                        <div class="w-14 h-14 rounded-2xl bg-secondary-container flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-secondary text-3xl">
                                shield_locked
                            </span>
                        </div>

                        <h3 class="text-xl font-semibold text-on-surface mb-3">
                            Risiko Data Hilang Berkurang
                        </h3>

                        <p class="text-base text-on-surface-variant leading-relaxed">
                            Data pelayanan tersimpan secara digital sehingga lebih aman, rapi,
                            dan mudah dicari kembali saat dibutuhkan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-primary text-on-primary">
            <div class="page-shell">
                <div class="max-w-4xl mx-auto text-center">
                    <h2 class="text-3xl font-bold mb-4">
                        Siap Mengelola Catatan Pasien dengan Lebih Rapi?
                    </h2>

                    <p class="text-lg mb-8 opacity-90 leading-relaxed">
                        Gunakan sistem ini untuk membantu proses administrasi, pemeriksaan,
                        resep, dan dokumentasi kunjungan pasien.
                    </p>

                    <a
                        href="{{ route('patient.login') }}"
                        class="inline-flex px-8 py-4 bg-surface-container-lowest text-primary rounded-lg shadow-lg hover:bg-surface-container transition-colors font-bold text-lg"
                    >
                        Masuk Portal Pasien
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-surface-container-high w-full py-6">
        <div class="page-shell flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-xl">
                    local_hospital
                </span>

                <span class="text-lg font-bold text-primary">
                    MedCare Hospital
                </span>
            </div>

            <div class="text-sm text-on-surface-variant text-center md:text-left">
                © {{ date('Y') }} Sistem Catatan Pasien Rumah Sakit Berbasis Website.
            </div>

            <nav class="flex gap-5">
                <a class="text-xs text-on-surface-variant hover:text-primary transition-colors" href="#fitur">
                    Fitur
                </a>

                <a class="text-xs text-on-surface-variant hover:text-primary transition-colors" href="#manfaat">
                    Manfaat
                </a>

                <a class="text-xs text-on-surface-variant hover:text-primary transition-colors" href="{{ route('patient.login') }}">
                    Portal Pasien
                </a>
            </nav>
        </div>
    </footer>
</body>
</html>