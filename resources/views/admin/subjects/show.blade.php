<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Mata Pelajaran
        </h2>
    </x-slot>

    <style>
        .subject-detail-container {
            max-width: 950px;
            margin: auto;
            padding: 28px 20px;
        }

        .subject-detail-card {
            background: linear-gradient(180deg, #ffffff 0%, #fcfdff 100%);
            padding: 28px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #294b78;
            box-shadow: 0 2px 10px rgba(15, 36, 71, 0.05);
            margin-bottom: 22px;
        }

        .subject-detail-title {
            color: #0f2447;
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .subject-detail-subtitle {
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 22px;
        }

        .subject-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .subject-info-item {
            background: linear-gradient(90deg, #f0f6ff 0%, #ffffff 100%);
            padding: 16px 18px;
            border-radius: 10px;
            border: 1px solid #dbeafe;
            border-left: 4px solid #294b78;
        }

        .subject-info-item.full {
            grid-column: 1 / -1;
            background: #f8fafc;
            border-color: #e2e8f0;
            border-left-color: #475569;
        }

        .subject-info-label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 8px;
        }

        .subject-info-value {
            color: #0f2447;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .subject-code-badge {
            display: inline-block;
            background: #e3ebf7;
            color: #294b78;
            padding: 5px 12px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .subject-schedule-heading {
            color: #0f2447;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .subject-schedule-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .subject-schedule-item {
            background: linear-gradient(90deg, #f8faff 0%, #ffffff 100%);
            border: 1px solid #e2e8f0;
            border-left: 4px solid #294b78;
            padding: 16px 18px;
            border-radius: 10px;
        }

        .subject-schedule-class {
            color: #0f2447;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .subject-schedule-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .subject-schedule-detail span {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .subject-schedule-detail strong {
            color: #1e293b;
            font-size: 13.5px;
            font-weight: 600;
        }

        .subject-schedule-empty {
            background: #f0f6ff;
            border: 1px solid #dbeafe;
            padding: 22px;
            border-radius: 10px;
            color: #475569;
            text-align: center;
            font-size: 14px;
        }

        /* Baris Tombol Bawah (Responsif) */
        .subject-bottom-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 8px;
        }

        .subject-bottom-right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .subject-bottom-right form {
            margin: 0;
        }

        .btn-detail-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .btn-detail-back {
            background: #ffffff;
            color: #334155;
            border-color: #cbd5e1;
        }

        .btn-detail-back:hover {
            background: #f8fafc;
            color: #0f2447;
            border-color: #94a3b8;
        }

        .btn-detail-edit {
            background: #294b78;
            color: #ffffff;
        }

        .btn-detail-edit:hover {
            background: #1e385c;
        }

        .btn-detail-delete {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .btn-detail-delete:hover {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 650px) {
            .subject-detail-container {
                padding: 20px 12px;
            }

            .subject-detail-card {
                padding: 20px 16px;
            }

            .subject-info-grid {
                grid-template-columns: 1fr;
            }

            .subject-info-item.full {
                grid-column: auto;
            }

            .subject-schedule-details {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .subject-bottom-bar {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .subject-bottom-right {
                flex-direction: column;
                align-items: stretch;
            }

            .subject-bottom-right form,
            .btn-detail-action {
                width: 100%;
            }
        }
    </style>

    <div class="subject-detail-container">

        <div class="subject-detail-card">
            <h3 class="subject-detail-title">
                Informasi Mata Pelajaran
            </h3>

            <p class="subject-detail-subtitle">
                Informasi lengkap mengenai mata pelajaran yang terdaftar dalam sistem akademik.
            </p>

            <div class="subject-info-grid">

                <div class="subject-info-item">
                    <span class="subject-info-label">Kode Mata Pelajaran</span>
                    <span class="subject-code-badge">
                        {{ $subject->code }}
                    </span>
                </div>

                <div class="subject-info-item">
                    <span class="subject-info-label">Nama Mata Pelajaran</span>
                    <div class="subject-info-value">
                        {{ $subject->name }}
                    </div>
                </div>

                <div class="subject-info-item full">
                    <span class="subject-info-label">Deskripsi</span>
                    <div class="subject-info-value">
                        {{ $subject->description ?? '-' }}
                    </div>
                </div>

            </div>
        </div>

        <div class="subject-detail-card">
            <h3 class="subject-schedule-heading">
                Jadwal Pengajaran
            </h3>

            @if($subject->schedules->isNotEmpty())
                <div class="subject-schedule-list">
                    @foreach($subject->schedules as $schedule)
                        <div class="subject-schedule-item">

                            <div class="subject-schedule-class">
                                Kelas: {{ $schedule->schoolClass->class_name }}
                            </div>

                            <div class="subject-schedule-details">

                                <div class="subject-schedule-detail">
                                    <span>Guru Pengajar</span>
                                    <strong>
                                        {{ $schedule->teacher->name }}
                                    </strong>
                                </div>

                                <div class="subject-schedule-detail">
                                    <span>Hari</span>
                                    <strong>
                                        {{ $schedule->day }}
                                    </strong>
                                </div>

                                <div class="subject-schedule-detail">
                                    <span>Waktu</span>
                                    <strong>
                                        {{ $schedule->start_time }} - {{ $schedule->end_time }}
                                    </strong>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="subject-schedule-empty">
                    Belum ada jadwal pengajaran untuk mata pelajaran ini.
                </div>
            @endif
        </div>

        {{-- Tombol Aksi di Bawah --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-3 mt-6 pt-5 border-t border-gray-100">
            {{-- Tombol Kembali (Kiri) --}}
            <a href="{{ route('admin.subjects.index') }}" 
            class="inline-flex justify-center items-center px-5 py-2.5 bg-[#6b7280] hover:bg-[#4b5563] text-white text-xs font-bold rounded-[7px] transition">
                Kembali
            </a>

            {{-- Kelompok Tombol Edit & Hapus (Kanan) --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <a href="{{ route('admin.subjects.edit', $subject->id) }}" 
                class="inline-flex justify-center items-center px-5 py-2.5 bg-[#facc15] hover:bg-[#eab308] text-[#713f12] text-xs font-bold rounded-[7px] transition">
                    Edit Data
                </a>

                <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full inline-flex justify-center items-center px-5 py-2.5 bg-[#ef4444] hover:bg-[#dc2626] text-white text-xs font-bold rounded-[7px] transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
