<x-filament-panels::page>
    <style>
        .print-wrapper {
            background: white;
            color: #111827;
            padding: 32px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            max-width: 900px;
            margin: 0 auto;
            font-family: Arial, sans-serif;
        }

        .print-header {
            text-align: center;
            border-bottom: 2px solid #111827;
            padding-bottom: 18px;
            margin-bottom: 24px;
        }

        .print-header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
        }

        .print-header p {
            margin: 6px 0 0;
            font-size: 13px;
            color: #4b5563;
        }

        .print-section {
            margin-bottom: 22px;
        }

        .print-section h2 {
            font-size: 16px;
            margin: 0 0 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 800;
        }

        .print-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .print-table th,
        .print-table td {
            border: 1px solid #e5e7eb;
            padding: 9px;
            vertical-align: top;
            text-align: left;
        }

        .print-table th {
            width: 210px;
            background: #f9fafb;
            font-weight: 800;
        }

        .print-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 16px;
            gap: 10px;
        }

        .print-button {
            border: 0;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 800;
            cursor: pointer;
        }

        .empty {
            color: #6b7280;
            font-style: italic;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            .print-wrapper,
            .print-wrapper * {
                visibility: visible;
            }

            .print-wrapper {
                position: absolute;
                inset: 0;
                max-width: none;
                border: 0;
                padding: 0;
                margin: 0;
            }

            .print-actions {
                display: none;
            }
        }
    </style>

    <div class="print-actions">
        <button type="button" onclick="window.print()" class="print-button">
            Cetak
        </button>
    </div>

    <div class="print-wrapper">
        <div class="print-header">
            <h1>Ringkasan Kunjungan Pasien</h1>
            <p>Sistem Catatan Pasien Rumah Sakit Berbasis Website</p>
        </div>

        <div class="print-section">
            <h2>Data Pasien</h2>

            <table class="print-table">
                <tr>
                    <th>No. Rekam Medis</th>
                    <td>{{ $record->patient?->mr_number ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Pasien</th>
                    <td>{{ $record->patient?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>NIK</th>
                    <td>{{ $record->patient?->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td>{{ $record->patient?->dob ? $record->patient->dob->format('d/m/Y') : '-' }}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>
                        @if ($record->patient?->gender === 'male')
                            Laki-laki
                        @elseif ($record->patient?->gender === 'female')
                            Perempuan
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>No. HP</th>
                    <td>{{ $record->patient?->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $record->patient?->address ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="print-section">
            <h2>Data Kunjungan</h2>

            <table class="print-table">
                <tr>
                    <th>Tanggal Kunjungan</th>
                    <td>{{ $record->visit_date ? $record->visit_date->format('d/m/Y H:i') : '-' }}</td>
                </tr>
                <tr>
                    <th>Poli</th>
                    <td>{{ $record->department?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Dokter</th>
                    <td>{{ $record->doctor?->user?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ strtoupper(str_replace('_', ' ', $record->status)) }}</td>
                </tr>
                <tr>
                    <th>Keluhan</th>
                    <td>{{ $record->complaint ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="print-section">
            <h2>Tanda Vital</h2>

            @if ($record->vitalSign)
                <table class="print-table">
                    <tr>
                        <th>Tekanan Darah</th>
                        <td>{{ $record->vitalSign->blood_pressure ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Suhu</th>
                        <td>{{ $record->vitalSign->temperature ? $record->vitalSign->temperature . ' °C' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nadi</th>
                        <td>{{ $record->vitalSign->pulse ? $record->vitalSign->pulse . ' bpm' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Berat Badan</th>
                        <td>{{ $record->vitalSign->weight ? $record->vitalSign->weight . ' kg' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tinggi Badan</th>
                        <td>{{ $record->vitalSign->height ? $record->vitalSign->height . ' cm' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Keluhan Awal</th>
                        <td>{{ $record->vitalSign->initial_complaint ?? '-' }}</td>
                    </tr>
                </table>
            @else
                <p class="empty">Belum ada data tanda vital.</p>
            @endif
        </div>

        <div class="print-section">
            <h2>Catatan Medis</h2>

            @if ($record->medicalRecord)
                <table class="print-table">
                    <tr>
                        <th>Diagnosis</th>
                        <td>{{ $record->medicalRecord->diagnosis ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Subjective</th>
                        <td>{{ $record->medicalRecord->subjective ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Objective</th>
                        <td>{{ $record->medicalRecord->objective ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Assessment</th>
                        <td>{{ $record->medicalRecord->assessment ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Plan</th>
                        <td>{{ $record->medicalRecord->plan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tindakan</th>
                        <td>{{ $record->medicalRecord->action ?? '-' }}</td>
                    </tr>
                </table>
            @else
                <p class="empty">Belum ada catatan medis.</p>
            @endif
        </div>

        <div class="print-section">
            <h2>Resep</h2>

            @forelse ($record->prescriptions as $prescription)
                <table class="print-table" style="margin-bottom: 12px;">
                    <thead>
                        <tr>
                            <th style="width: auto;">Obat</th>
                            <th style="width: auto;">Dosis</th>
                            <th style="width: auto;">Jumlah</th>
                            <th style="width: auto;">Aturan Pakai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prescription->items as $item)
                            <tr>
                                <td>{{ $item->medicine?->name ?? '-' }}</td>
                                <td>{{ $item->dosage ?? '-' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->instruction ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">Belum ada item obat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @empty
                <p class="empty">Belum ada resep.</p>
            @endforelse
        </div>

        <div class="print-section">
            <h2>Lampiran</h2>

            @forelse ($record->attachments as $attachment)
                <table class="print-table" style="margin-bottom: 12px;">
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $attachment->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis File</th>
                        <td>{{ $attachment->file_type ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Diunggah Oleh</th>
                        <td>{{ $attachment->uploadedBy?->name ?? '-' }}</td>
                    </tr>
                </table>
            @empty
                <p class="empty">Belum ada lampiran.</p>
            @endforelse
        </div>

        <div style="margin-top: 48px; display: flex; justify-content: flex-end;">
            <div style="text-align: center; width: 240px;">
                <p style="margin-bottom: 72px;">Dokter Pemeriksa,</p>
                <strong>{{ $record->doctor?->user?->name ?? '........................' }}</strong>
            </div>
        </div>
    </div>
</x-filament-panels::page>