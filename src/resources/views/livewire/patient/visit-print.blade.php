<div class="visit-print-page">
    <style>
        .visit-print-page {
            min-height: 100vh;
            padding: 28px 0;
            background: #e8eef8;
            color: #111827;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .visit-print-page * {
            box-sizing: border-box;
        }

        .print-toolbar {
            width: min(980px, calc(100% - 32px));
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .toolbar-title {
            color: #0b1c30;
            font-size: 15px;
            font-weight: 900;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .toolbar-button {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 14px;
            border-radius: 12px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 900;
            cursor: pointer;
            text-decoration: none;
            transition: 0.18s ease;
        }

        .toolbar-button.primary {
            color: #ffffff;
            background: #004ac6;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.22);
        }

        .toolbar-button.primary:hover {
            background: #003ea8;
            transform: translateY(-1px);
        }

        .toolbar-button.secondary {
            color: #004ac6;
            background: #ffffff;
            border-color: #c3c6d7;
        }

        .toolbar-button.secondary:hover {
            background: #eff4ff;
            border-color: #004ac6;
        }

        .print-paper {
            width: min(980px, calc(100% - 32px));
            min-height: 1120px;
            margin: 0 auto;
            padding: 34px 38px;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #d8dee9;
            box-shadow: 0 22px 70px rgba(15, 23, 42, 0.18);
        }

        .document-header {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 18px;
            align-items: start;
            padding-bottom: 18px;
            border-bottom: 2px solid #0f172a;
            margin-bottom: 22px;
        }

        .hospital-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .hospital-logo {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: #ffffff;
            background: linear-gradient(135deg, #004ac6, #006b5f);
            font-size: 21px;
            font-weight: 950;
            flex-shrink: 0;
        }

        .hospital-name {
            margin: 0 0 3px;
            color: #004ac6;
            font-size: 20px;
            line-height: 1.2;
            font-weight: 950;
            letter-spacing: -0.3px;
        }

        .hospital-subtitle {
            color: #475569;
            font-size: 12px;
            line-height: 1.45;
            font-weight: 700;
        }

        .document-meta {
            text-align: right;
            color: #334155;
            font-size: 12px;
            line-height: 1.65;
            font-weight: 750;
            white-space: nowrap;
        }

        .document-title-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 18px;
            align-items: end;
            margin-bottom: 22px;
        }

        .document-title {
            margin: 0 0 5px;
            color: #0b1c30;
            font-size: 26px;
            line-height: 1.15;
            font-weight: 950;
            letter-spacing: -0.6px;
            text-transform: uppercase;
        }

        .document-caption {
            margin: 0;
            color: #475569;
            font-size: 13px;
            line-height: 1.5;
            font-weight: 650;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 950;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }

        .status-waiting {
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fde68a;
        }

        .status-in_progress {
            color: #1d4ed8;
            background: #dbeafe;
            border: 1px solid #bfdbfe;
        }

        .status-completed {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .status-cancelled {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .section {
            margin-bottom: 22px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 10px;
            color: #0b1c30;
            font-size: 16px;
            line-height: 1.3;
            font-weight: 950;
            letter-spacing: -0.2px;
        }

        .section-title::before {
            content: "";
            width: 5px;
            height: 18px;
            border-radius: 999px;
            background: #004ac6;
            flex-shrink: 0;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cfd8e3;
            border-radius: 12px;
            overflow: hidden;
        }

        .data-table th,
        .data-table td {
            padding: 9px 11px;
            border: 1px solid #cfd8e3;
            vertical-align: top;
            font-size: 12px;
            line-height: 1.55;
        }

        .data-table th {
            width: 220px;
            color: #0f172a;
            background: #f8fafc;
            text-align: left;
            font-weight: 950;
        }

        .data-table td {
            color: #1f2937;
            background: #ffffff;
            font-weight: 650;
        }

        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .summary-box {
            padding: 14px;
            border-radius: 14px;
            border: 1px solid #cfd8e3;
            background: #ffffff;
        }

        .summary-label {
            margin-bottom: 6px;
            color: #64748b;
            font-size: 11px;
            font-weight: 950;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .summary-value {
            color: #111827;
            font-size: 12px;
            line-height: 1.65;
            font-weight: 650;
            white-space: pre-line;
        }

        .empty-text {
            padding: 12px 14px;
            color: #64748b;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.6;
            font-style: italic;
        }

        .medicine-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cfd8e3;
        }

        .medicine-table th,
        .medicine-table td {
            padding: 9px 10px;
            border: 1px solid #cfd8e3;
            vertical-align: top;
            font-size: 12px;
            line-height: 1.5;
        }

        .medicine-table th {
            color: #0f172a;
            background: #f8fafc;
            font-weight: 950;
            text-align: left;
        }

        .medicine-table td {
            color: #1f2937;
            background: #ffffff;
            font-weight: 650;
        }

        .prescription-card,
        .attachment-card {
            padding: 12px;
            border-radius: 14px;
            border: 1px solid #cfd8e3;
            background: #ffffff;
            margin-bottom: 10px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .prescription-heading,
        .attachment-heading {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 13px;
            font-weight: 950;
        }

        .attachment-meta {
            color: #475569;
            font-size: 12px;
            line-height: 1.55;
            font-weight: 650;
        }

        .signature-row {
            display: grid;
            grid-template-columns: 1fr 260px;
            gap: 24px;
            margin-top: 34px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .note-box {
            padding: 12px 14px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #d8dee9;
            color: #475569;
            font-size: 11px;
            line-height: 1.65;
        }

        .signature-box {
            text-align: center;
            color: #0f172a;
            font-size: 12px;
            line-height: 1.6;
            font-weight: 650;
        }

        .signature-space {
            height: 76px;
        }

        .signature-name {
            font-weight: 950;
            text-decoration: underline;
        }

        @media (max-width: 820px) {
            .print-paper {
                padding: 24px;
            }

            .document-header,
            .document-title-row,
            .two-column,
            .signature-row {
                grid-template-columns: 1fr;
            }

            .document-meta {
                text-align: left;
                white-space: normal;
            }

            .toolbar-actions {
                width: 100%;
            }

            .toolbar-button {
                flex: 1;
            }
        }

        @page {
            size: A4;
            margin: 12mm;
        }

        @media print {
            html,
            body {
                width: 210mm;
                background: #ffffff !important;
            }

            .visit-print-page {
                padding: 0 !important;
                background: #ffffff !important;
            }

            .print-toolbar {
                display: none !important;
            }

            .print-paper {
                width: 100% !important;
                min-height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            .section {
                margin-bottom: 16px;
            }

            .document-header {
                margin-bottom: 18px;
                padding-bottom: 14px;
            }

            .document-title {
                font-size: 22px;
            }

            .data-table th,
            .data-table td,
            .medicine-table th,
            .medicine-table td {
                padding: 7px 9px;
                font-size: 11px;
            }

            .empty-text,
            .summary-value,
            .note-box,
            .signature-box {
                font-size: 11px;
            }

            .section-title {
                font-size: 14px;
                margin-bottom: 8px;
            }
        }
    </style>

    @php
        $patient = data_get($visit, 'patient');

        $patientName = data_get($patient, 'user.name')
            ?? data_get($patient, 'name')
            ?? 'Pasien';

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

        $departmentName = data_get($visit, 'department.name')
            ?? '-';

        $doctorName = data_get($visit, 'doctor.user.name')
            ?? data_get($visit, 'doctor.name')
            ?? '-';

        $visitStatus = data_get($visit, 'status');

        $complaint = data_get($visit, 'complaint')
            ?? data_get($visit, 'chief_complaint')
            ?? data_get($visit, 'notes')
            ?? '-';

        $vitalSign = data_get($visit, 'vitalSign');
        $medicalRecord = data_get($visit, 'medicalRecord');
        $prescriptions = data_get($visit, 'prescriptions') ?? collect();
        $attachments = data_get($visit, 'attachments') ?? collect();

        $formatDate = function ($value) {
            if (! $value) {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($value)->translatedFormat('d/m/Y');
            } catch (\Throwable $th) {
                return $value;
            }
        };

        $formatDateTime = function ($value) {
            if (! $value) {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($value)->translatedFormat('d/m/Y H:i');
            } catch (\Throwable $th) {
                return $value;
            }
        };

        $visitDateValue = data_get($visit, 'visited_at')
            ?? data_get($visit, 'visit_date')
            ?? data_get($visit, 'date')
            ?? data_get($visit, 'created_at');

        $statusClass = match ($visitStatus) {
            'waiting' => 'status-waiting',
            'in_progress' => 'status-in_progress',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
            default => 'status-waiting',
        };

        $statusLabel = match ($visitStatus) {
            'waiting' => 'Waiting',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => $visitStatus ? ucfirst(str_replace('_', ' ', $visitStatus)) : '-',
        };

        $genderLabel = match ($gender) {
            'male' => 'Laki-laki',
            'female' => 'Perempuan',
            default => $gender ?: '-',
        };

        $visitsUrl = \Illuminate\Support\Facades\Route::has('patient.visits')
            ? route('patient.visits')
            : url('/patient/visits');

        $valueOrDash = function ($value, $suffix = '') {
            if ($value === null || $value === '') {
                return '-';
            }

            return trim($value . ' ' . $suffix);
        };
    @endphp

    <div class="print-toolbar">
        <div class="toolbar-title">
            Ringkasan Kunjungan Pasien
        </div>

        <div class="toolbar-actions">
            <a href="{{ $visitsUrl }}" class="toolbar-button secondary">
                Kembali
            </a>

            <button type="button" onclick="window.print()" class="toolbar-button primary">
                Cetak
            </button>
        </div>
    </div>

    <article class="print-paper">
        <header class="document-header">
            <div class="hospital-brand">
                <div class="hospital-logo">
                    RS
                </div>

                <div>
                    <h1 class="hospital-name">
                        MedCare Hospital
                    </h1>

                    <div class="hospital-subtitle">
                        Sistem Catatan Pasien Rumah Sakit Berbasis Website<br>
                        Ringkasan pelayanan dan kunjungan pasien
                    </div>
                </div>
            </div>

            <div class="document-meta">
                No. Kunjungan: #{{ data_get($visit, 'id') }}<br>
                Tanggal Cetak: {{ now()->translatedFormat('d/m/Y H:i') }}
            </div>
        </header>

        <div class="document-title-row">
            <div>
                <h2 class="document-title">
                    Ringkasan Kunjungan Pasien
                </h2>

                <p class="document-caption">
                    Dokumen ini berisi ringkasan data pasien, data kunjungan, pemeriksaan, resep, dan lampiran.
                </p>
            </div>

            <span class="status-pill {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>

        <section class="section">
            <h3 class="section-title">
                Data Pasien
            </h3>

            <table class="data-table">
                <tbody>
                    <tr>
                        <th>Nomor Rekam Medis</th>
                        <td>{{ $medicalRecordNumber }}</td>
                    </tr>

                    <tr>
                        <th>NIK</th>
                        <td>{{ $nik }}</td>
                    </tr>

                    <tr>
                        <th>Nama Pasien</th>
                        <td>{{ $patientName }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $formatDate($birthDate) }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $genderLabel }}</td>
                    </tr>

                    <tr>
                        <th>No. HP</th>
                        <td>{{ $phone }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $address }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="section">
            <h3 class="section-title">
                Data Kunjungan
            </h3>

            <table class="data-table">
                <tbody>
                    <tr>
                        <th>Tanggal Kunjungan</th>
                        <td>{{ $formatDateTime($visitDateValue) }}</td>
                    </tr>

                    <tr>
                        <th>Poli</th>
                        <td>{{ $departmentName }}</td>
                    </tr>

                    <tr>
                        <th>Dokter</th>
                        <td>{{ $doctorName }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ $statusLabel }}</td>
                    </tr>

                    <tr>
                        <th>Keluhan</th>
                        <td>{{ $complaint }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="section">
            <h3 class="section-title">
                Tanda Vital
            </h3>

            @if ($vitalSign)
                <div class="two-column">
                    <table class="data-table">
                        <tbody>
                            <tr>
                                <th>Tekanan Darah</th>
                                <td>{{ $valueOrDash(data_get($vitalSign, 'blood_pressure')) }}</td>
                            </tr>

                            <tr>
                                <th>Suhu Tubuh</th>
                                <td>{{ $valueOrDash(data_get($vitalSign, 'temperature'), '°C') }}</td>
                            </tr>

                            <tr>
                                <th>Nadi</th>
                                <td>{{ $valueOrDash(data_get($vitalSign, 'pulse'), 'bpm') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="data-table">
                        <tbody>
                            <tr>
                                <th>Respirasi</th>
                                <td>{{ $valueOrDash(data_get($vitalSign, 'respiratory_rate'), 'x/menit') }}</td>
                            </tr>

                            <tr>
                                <th>Berat Badan</th>
                                <td>{{ $valueOrDash(data_get($vitalSign, 'weight'), 'kg') }}</td>
                            </tr>

                            <tr>
                                <th>Tinggi Badan</th>
                                <td>{{ $valueOrDash(data_get($vitalSign, 'height'), 'cm') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-text">
                    Belum ada data tanda vital.
                </div>
            @endif
        </section>

        <section class="section">
            <h3 class="section-title">
                Ringkasan Medis
            </h3>

            @if ($medicalRecord)
                <div class="two-column">
                    <div class="summary-box">
                        <div class="summary-label">Diagnosis</div>
                        <div class="summary-value">{{ data_get($medicalRecord, 'diagnosis') ?? '-' }}</div>
                    </div>

                    <div class="summary-box">
                        <div class="summary-label">Tindakan</div>
                        <div class="summary-value">
                            {{ data_get($medicalRecord, 'treatment') ?? data_get($medicalRecord, 'action') ?? data_get($medicalRecord, 'procedure') ?? '-' }}
                        </div>
                    </div>

                    <div class="summary-box">
                        <div class="summary-label">Subjective</div>
                        <div class="summary-value">
                            {{ data_get($medicalRecord, 'subjective') ?? data_get($medicalRecord, 'soap_subjective') ?? '-' }}
                        </div>
                    </div>

                    <div class="summary-box">
                        <div class="summary-label">Objective</div>
                        <div class="summary-value">
                            {{ data_get($medicalRecord, 'objective') ?? data_get($medicalRecord, 'soap_objective') ?? '-' }}
                        </div>
                    </div>

                    <div class="summary-box">
                        <div class="summary-label">Assessment</div>
                        <div class="summary-value">
                            {{ data_get($medicalRecord, 'assessment') ?? data_get($medicalRecord, 'soap_assessment') ?? '-' }}
                        </div>
                    </div>

                    <div class="summary-box">
                        <div class="summary-label">Plan</div>
                        <div class="summary-value">
                            {{ data_get($medicalRecord, 'plan') ?? data_get($medicalRecord, 'soap_plan') ?? '-' }}
                        </div>
                    </div>
                </div>
            @else
                <div class="empty-text">
                    Belum ada ringkasan medis.
                </div>
            @endif
        </section>

        <section class="section">
            <h3 class="section-title">
                Resep Obat
            </h3>

            @if ($prescriptions->isNotEmpty())
                @foreach ($prescriptions as $prescription)
                    @php
                        $items = data_get($prescription, 'items') ?? collect();
                    @endphp

                    <div class="prescription-card">
                        <h4 class="prescription-heading">
                            Resep #{{ $loop->iteration }}
                        </h4>

                        @if ($items->isNotEmpty())
                            <table class="medicine-table">
                                <thead>
                                    <tr>
                                        <th>Obat</th>
                                        <th>Dosis</th>
                                        <th>Jumlah</th>
                                        <th>Aturan Pakai</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($items as $item)
                                        <tr>
                                            <td>{{ data_get($item, 'medicine.name') ?? data_get($item, 'medicine_name') ?? '-' }}</td>
                                            <td>{{ data_get($item, 'dosage') ?? data_get($item, 'dose') ?? '-' }}</td>
                                            <td>{{ data_get($item, 'quantity') ?? data_get($item, 'qty') ?? '-' }}</td>
                                            <td>{{ data_get($item, 'instructions') ?? data_get($item, 'usage_rule') ?? data_get($item, 'notes') ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="empty-text">
                                Belum ada item obat pada resep ini.
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="empty-text">
                    Belum ada resep.
                </div>
            @endif
        </section>

        <section class="section">
            <h3 class="section-title">
                Lampiran
            </h3>

            @if ($attachments->isNotEmpty())
                @foreach ($attachments as $attachment)
                    <div class="attachment-card">
                        <h4 class="attachment-heading">
                            {{ data_get($attachment, 'original_name') ?? data_get($attachment, 'file_name') ?? data_get($attachment, 'filename') ?? 'Lampiran' }}
                        </h4>

                        <div class="attachment-meta">
                            {{ data_get($attachment, 'description') ?? 'Dokumen pendukung kunjungan.' }}
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-text">
                    Belum ada lampiran.
                </div>
            @endif
        </section>

        <section class="signature-row">
            <div class="note-box">
                Dokumen ini dicetak melalui Sistem Catatan Pasien Rumah Sakit Berbasis Website.
                Informasi pada dokumen mengikuti data yang tercatat pada sistem saat proses cetak dilakukan.
            </div>

            <div class="signature-box">
                Tangerang, {{ now()->translatedFormat('d/m/Y') }}<br>
                Dokter Pemeriksa,

                <div class="signature-space"></div>

                <div class="signature-name">
                    {{ $doctorName }}
                </div>
            </div>
        </section>
    </article>
</div>