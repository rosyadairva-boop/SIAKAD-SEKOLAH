{{-- resources/views/admin/subjects/show.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Detail Mata Pelajaran
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi dan jadwal pengajaran mata pelajaran
            </p>
        </div>
    </x-slot>

    <style>
        .detail-container {
            max-width: 1100px;
            margin: auto;
            padding: 30px 24px;
        }

        /* HEADER */
        .detail-hero {
            position: relative;
            overflow: hidden;
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 17px;
            background: linear-gradient(120deg, #172b4d, #294b78);
            color: white;
            box-shadow: 0 7px 20px rgba(15,36,71,.12);
        }

        .detail-hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border: 30px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -40px;
            top: -85px;
        }

        .detail-hero-content {
            position: relative;
            z-index: 1;
        }

        .detail-hero-label {
            display: inline-flex;
            padding: 6px 12px;
            margin-bottom: 14px;
            background: rgba(255,255,255,.14);
            border-radius: 30px;
            color: #e2eaf7;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .detail-hero h3 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .detail-hero p {
            max-width: 700px;
            color: #d5dfed;
            font-size: 14px;
            line-height: 1.8;
        }

        /* CARD */
        .detail-card {
            padding: 27px;
            margin-bottom: 22px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(15,36,71,.05);
        }

        .detail-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 23px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e9eef5;
        }

        .detail-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #eaf0f8;
            color: #294b78;
            font-size: 21px;
        }

        .detail-card-heading h4 {
            color: #172b4d;
            font-size: 18px;
            font-weight: 800;
        }

        .detail-card-heading p {
            margin-top: 4px;
            color: #64748b;
            font-size: 13px;
        }

        /* INFORMASI MAPEL */
        .subject-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .subject-info-item {
            padding: 19px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            transition: border-color .2s ease;
        }

        .subject-info-item:hover {
            border-color: #b9c9df;
        }

        .subject-info-item.full {
            grid-column: 1 / -1;
        }

        .subject-info-label {
            display: block;
            margin-bottom: 9px;
            color: #64748b;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .subject-info-value {
            color: #172b4d;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .subject-code-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 13px;
            background: #eaf0f8;
            color: #294b78;
            border: 1px solid #dbe5f2;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .subject-description {
            color: #475569;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.8;
            white-space: pre-line;
        }

        /* JADWAL */
        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .schedule-item {
            padding: 21px;
            background: #fbfdff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #294b78;
            border-radius: 12px;
            transition: all .2s ease;
        }

        .schedule-item:hover {
            border-color: #b9c9df;
            border-left-color: #294b78;
            box-shadow: 0 5px 14px rgba(15,36,71,.05);
        }

        .schedule-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 19px;
        }

        .schedule-class {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #172b4d;
            font-size: 16px;
            font-weight: 800;
        }

        .schedule-class-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            background: #eaf0f8;
            color: #294b78;
            border-radius: 9px;
        }

        .schedule-badge {
            padding: 7px 12px;
            background: #eaf0f8;
            color: #294b78;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 800;
        }

        .schedule-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }

        .schedule-detail {
            padding: 13px;
            background: white;
            border: 1px solid #edf1f6;
            border-radius: 9px;
        }

        .schedule-detail-label {
            display: block;
            margin-bottom: 7px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .schedule-detail-value {
            color: #334155;
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* JADWAL KOSONG */
        .schedule-empty {
            padding: 45px 20px;
            text-align: center;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
        }

        .schedule-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            background: #eaf0f8;
            color: #294b78;
            border-radius: 15px;
            font-size: 25px;
        }

        .schedule-empty h5 {
            color: #334155;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .schedule-empty p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* TOMBOL AKSI */
        .detail-action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
            padding: 20px 0 5px;
        }

        .detail-action-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .detail-action-right form {
            margin: 0;
        }

        .detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 45px;
            padding: 11px 19px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .detail-btn:hover {
            transform: translateY(-2px);
        }

        .detail-btn-back {
            background: white;
            color: #334155;
            border-color: #cbd5e1;
        }

        .detail-btn-back:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .detail-btn-edit {
            background: #1f3057;
            color: white;
        }

        .detail-btn-edit:hover {
            background: #294b78;
        }

        .detail-btn-delete {
            background: #fff1f2;
            color: #be123c;
            border-color: #fecdd3;
        }

        .detail-btn-delete:hover {
            background: #ffe4e6;
            border-color: #fda4af;
        }

        @media (max-width: 700px) {
            .detail-container {
                padding: 22px 15px;
            }

            .detail-card {
                padding: 21px 17px;
            }

            .subject-info-grid {
                grid-template-columns: 1fr;
            }

            .subject-info-item.full {
                grid-column: auto;
            }

            .schedule-details {
                grid-template-columns: 1fr;
            }

            .detail-action-bar {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .detail-action-right {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .detail-action-right form {
                display: flex;
            }

            .detail-btn {
                width: 100%;
            }

            .detail-btn-delete {
                min-width: 0;
            }
        }

        @media (max-width: 450px) {
            .detail-hero {
                padding: 24px 20px;
            }

            .detail-hero h3 {
                font-size: 21px;
            }

            .detail-action-right {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="detail-container">

        {{-- HEADER --}}
        <div class="detail-hero">
            <div class="detail-hero-content">
                <div class="detail-hero-label">
                    SISTEM INFORMASI AKADEMIK
                </div>

                <h3>Detail Mata Pelajaran</h3>

                <p>
                    Halaman ini menampilkan informasi lengkap mata pelajaran
                    serta jadwal pengajaran yang terhubung dalam sistem akademik.
                </p>
            </div>
        </div>

        {{-- INFORMASI MATA PELAJARAN --}}
        <div class="detail-card">

            <div class="detail-card-heading">
                <div class="detail-card-icon">▤</div>

                <div>
                    <h4>Informasi Mata Pelajaran</h4>
                    <p>
                        Identitas dan keterangan mata pelajaran.
                    </p>
                </div>
            </div>

            <div class="subject-info-grid">

                <div class="subject-info-item">
                    <span class="subject-info-label">
                        Kode Mata Pelajaran
                    </span>

                    <span class="subject-code-badge">
                        {{ $subject->code }}
                    </span>
                </div>

                <div class="subject-info-item">
                    <span class="subject-info-label">
                        Nama Mata Pelajaran
                    </span>

                    <div class="subject-info-value">
                        {{ $subject->name }}
                    </div>
                </div>

                <div class="subject-info-item full">
                    <span class="subject-info-label">
                        Deskripsi
                    </span>

                    <div class="subject-description">
                        {{ $subject->description ?: 'Belum ada deskripsi mata pelajaran.' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- JADWAL PENGAJARAN --}}
        <div class="detail-card">

            <div class="detail-card-heading">
                <div class="detail-card-icon">▦</div>

                <div>
                    <h4>Jadwal Pengajaran</h4>
                    <p>
                        Daftar kelas dan guru yang mengajar mata pelajaran ini.
                    </p>
                </div>
            </div>

            @if($subject->schedules->isNotEmpty())

                <div class="schedule-list">

                    @foreach($subject->schedules as $schedule)

                        <div class="schedule-item">

                            <div class="schedule-top">

                                <div class="schedule-class">
                                    <span class="schedule-class-icon">▤</span>

                                    <span>
                                        {{ $schedule->schoolClass->class_name }}
                                    </span>
                                </div>

                                <span class="schedule-badge">
                                    Jadwal Pengajaran
                                </span>

                            </div>

                            <div class="schedule-details">

                                <div class="schedule-detail">
                                    <span class="schedule-detail-label">
                                        Guru Pengajar
                                    </span>

                                    <div class="schedule-detail-value">
                                        {{ $schedule->teacher->name }}
                                    </div>
                                </div>

                                <div class="schedule-detail">
                                    <span class="schedule-detail-label">
                                        Hari
                                    </span>

                                    <div class="schedule-detail-value">
                                        {{ $schedule->day }}
                                    </div>
                                </div>

                                <div class="schedule-detail">
                                    <span class="schedule-detail-label">
                                        Waktu
                                    </span>

                                    <div class="schedule-detail-value">
                                        {{ $schedule->start_time }} -
                                        {{ $schedule->end_time }}
                                    </div>
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

            @else

                <div class="schedule-empty">
                    <div class="schedule-empty-icon">▦</div>

                    <h5>Belum Ada Jadwal Pengajaran</h5>

                    <p>
                        Belum terdapat jadwal pengajaran yang terhubung
                        dengan mata pelajaran ini.
                    </p>
                </div>

            @endif

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="detail-action-bar">

            <a href="{{ route('admin.subjects.index') }}"
               class="detail-btn detail-btn-back">
                <span>←</span>
                Kembali
            </a>

            <div class="detail-action-right">

                <a href="{{ route('admin.subjects.edit', $subject->id) }}"
                   class="detail-btn detail-btn-edit">
                    <span>✎</span>
                    Edit Data
                </a>

                <form action="{{ route('admin.subjects.destroy', $subject->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mata pelajaran ini?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="detail-btn detail-btn-delete">
                        <span>⌫</span>
                        Hapus
                    </button>

                </form>

            </div>
        </div>

    </div>
</x-app-layout>