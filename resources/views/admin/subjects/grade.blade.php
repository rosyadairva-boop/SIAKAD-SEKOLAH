{{-- resources/views/admin/subjects/grade.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Mata Pelajaran Kelas {{ $grade }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pengelolaan daftar mata pelajaran
            </p>
        </div>
    </x-slot>

    <style>
        .subject-container {
            max-width: 1250px;
            margin: auto;
            padding: 30px 24px;
        }

        .subject-hero {
            position: relative;
            overflow: hidden;
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 17px;
            background: linear-gradient(120deg, #172b4d, #294b78);
            color: white;
            box-shadow: 0 7px 20px rgba(15, 36, 71, .12);
        }

        .subject-hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border: 30px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -35px;
            top: -85px;
        }

        .subject-hero-content {
            position: relative;
            z-index: 1;
        }

        .subject-hero-label {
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

        .subject-hero h3 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .subject-hero p {
            max-width: 700px;
            color: #d5dfed;
            font-size: 14px;
            line-height: 1.8;
        }

        .subject-grade-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 17px;
            padding: 8px 14px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 9px;
            color: white;
            font-size: 13px;
            font-weight: 700;
        }

        .subject-card {
            padding: 27px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(15,36,71,.05);
        }

        .subject-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 17px;
            margin-bottom: 18px;
            border-radius: 10px;
            font-size: 13.5px;
            line-height: 1.6;
        }

        .subject-alert.success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .subject-alert.error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .subject-toolbar {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-bottom: 23px;
        }

        .subject-toolbar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .subject-toolbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .subject-toolbar-title h4 {
            color: #172b4d;
            font-size: 18px;
            font-weight: 800;
        }

        .subject-toolbar-title p {
            margin-top: 4px;
            color: #64748b;
            font-size: 13px;
        }

        .subject-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .subject-btn:hover {
            transform: translateY(-2px);
        }

        .subject-btn.back {
            background: #f1f5f9;
            color: #334155;
            border-color: #e2e8f0;
        }

        .subject-btn.back:hover {
            background: #e2e8f0;
        }

        .subject-btn.export {
            background: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .subject-btn.export:hover {
            background: #d1fae5;
        }

        .subject-btn.add {
            background: #1f3057;
            color: white;
            padding-left: 19px;
            padding-right: 19px;
        }

        .subject-btn.add:hover {
            background: #294b78;
        }

        .subject-search {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
            max-width: 560px;
        }

        .subject-search input {
            flex: 1;
            min-width: 0;
            min-height: 45px;
            padding: 11px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            outline: none;
            font-size: 13.5px;
            color: #1e293b;
            background: white;
        }

        .subject-search input:focus {
            border-color: #294b78;
            box-shadow: 0 0 0 3px rgba(41,75,120,.12);
        }

        .subject-btn.search {
            background: #294b78;
            color: white;
            min-width: 85px;
        }

        .subject-btn.search:hover {
            background: #1f3057;
        }

        .subject-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 19px;
            margin-bottom: 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
        }

        .subject-summary-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .subject-summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            background: #eaf0f8;
            color: #294b78;
            border-radius: 11px;
            font-size: 20px;
        }

        .subject-summary-label {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .subject-summary-value {
            color: #172b4d;
            font-size: 17px;
            font-weight: 800;
        }

        .subject-summary-grade {
            color: #294b78;
            background: #eaf0f8;
            padding: 8px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .subject-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
        }

        .subject-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        .subject-table th {
            padding: 16px 17px;
            background: #1f3057;
            color: white;
            text-align: left;
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .subject-table td {
            padding: 17px;
            border-bottom: 1px solid #edf1f6;
            color: #475569;
            font-size: 13.5px;
            vertical-align: middle;
        }

        .subject-table tbody tr {
            transition: background .15s ease;
        }

        .subject-table tbody tr:hover {
            background: #f8faff;
        }

        .subject-table tbody tr:last-child td {
            border-bottom: none;
        }

        .subject-number {
            color: #94a3b8;
            font-weight: 700;
        }

        .subject-code {
            display: inline-flex;
            padding: 7px 11px;
            background: #eaf0f8;
            color: #294b78;
            border: 1px solid #dbe5f2;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 800;
        }

        .subject-name {
            color: #172b4d;
            font-weight: 750;
        }

        .subject-description {
            max-width: 350px;
            line-height: 1.7;
            color: #64748b;
        }

        .subject-detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 14px;
            background: #eaf0f8;
            color: #294b78;
            border: 1px solid #dbe5f2;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .subject-detail-btn:hover {
            background: #294b78;
            color: white;
            border-color: #294b78;
        }

        .subject-empty {
            padding: 55px 20px !important;
            text-align: center !important;
            background: #f8fafc;
        }

        .subject-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            border-radius: 16px;
            background: #eaf0f8;
            color: #294b78;
            font-size: 25px;
        }

        .subject-empty strong {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 15px;
        }

        .subject-empty p {
            color: #64748b;
            font-size: 13px;
        }

        .subject-pagination {
            margin-top: 22px;
        }

        @media (max-width: 750px) {
            .subject-container {
                padding: 22px 15px;
            }

            .subject-card {
                padding: 21px 17px;
            }

            .subject-toolbar-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .subject-toolbar-left {
                width: 100%;
            }

            .subject-btn.add {
                width: 100%;
            }

            .subject-search {
                max-width: none;
            }
        }

        @media (max-width: 520px) {
            .subject-hero {
                padding: 24px 20px;
            }

            .subject-hero h3 {
                font-size: 21px;
            }

            .subject-toolbar-left {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .subject-btn.back,
            .subject-btn.export {
                width: 100%;
                padding: 10px 8px;
                font-size: 12px;
            }

            .subject-summary {
                align-items: flex-start;
            }

            .subject-summary-grade {
                display: none;
            }
        }
    </style>

    <div class="subject-container">

        {{-- HEADER --}}
        <div class="subject-hero">
            <div class="subject-hero-content">
                <div class="subject-hero-label">
                    SISTEM INFORMASI AKADEMIK
                </div>

                <h3>Daftar Mata Pelajaran</h3>

                <p>
                    Kelola seluruh data mata pelajaran yang digunakan
                    dalam kegiatan pembelajaran pada tingkat kelas
                    {{ $grade }}.
                </p>

                <div class="subject-grade-badge">
                    <span>▦</span>
                    Tingkat Kelas {{ $grade }}
                </div>
            </div>
        </div>

        <div class="subject-card">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="subject-alert success">
                    <span>✓</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="subject-alert error">
                    <span>!</span>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="subject-alert error">
                    <span>!</span>
                    <div>
                        <strong>Terdapat kesalahan.</strong>
                        Silakan periksa kembali data yang dimasukkan.
                    </div>
                </div>
            @endif

            {{-- TOOLBAR --}}
            <div class="subject-toolbar">

                <div class="subject-toolbar-top">

                    <div class="subject-toolbar-title">
                        <h4>Manajemen Mata Pelajaran</h4>
                        <p>
                            Kelola, cari, dan unduh data mata pelajaran.
                        </p>
                    </div>

                    <div class="subject-toolbar-left">

                        <a href="{{ route('admin.subjects.index') }}"
                           class="subject-btn back">
                            <span>←</span>
                            Kembali
                        </a>

                        <a href="{{ route('admin.subjects.export', ['grade' => $grade]) }}"
                           class="subject-btn export">
                            <span>↓</span>
                            Export Excel
                        </a>

                    </div>

                </div>

                <div class="subject-toolbar-top">

                    <form action="{{ route('admin.subjects.index') }}"
                          method="GET"
                          class="subject-search">

                        <input type="hidden" name="grade" value="{{ $grade }}">

                        <input
                            type="text"
                            name="search"
                            placeholder="Cari kode atau nama mata pelajaran..."
                            value="{{ request('search') }}"
                        >

                        <button type="submit" class="subject-btn search">
                            Cari
                        </button>
                    </form>

                    <a href="{{ route('admin.subjects.create', ['grade' => $grade]) }}"
                       class="subject-btn add">
                        <span>＋</span>
                        Tambah Mata Pelajaran
                    </a>

                </div>

            </div>

            {{-- RINGKASAN --}}
            <div class="subject-summary">
                <div class="subject-summary-left">
                    <div class="subject-summary-icon">▦</div>

                    <div>
                        <div class="subject-summary-label">
                            Total Mata Pelajaran
                        </div>

                        <div class="subject-summary-value">
                            {{ $subjects->total() }} Data
                        </div>
                    </div>
                </div>

                <div class="subject-summary-grade">
                    KELAS {{ $grade }}
                </div>
            </div>

            {{-- TABEL --}}
            <div class="subject-table-wrapper">
                <table class="subject-table">
                    <thead>
                        <tr>
                            <th width="65">No.</th>
                            <th width="150">Kode</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Deskripsi</th>
                            <th width="145">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($subjects as $subject)
                            <tr>
                                <td>
                                    <span class="subject-number">
                                        {{ $loop->iteration + $subjects->firstItem() - 1 }}
                                    </span>
                                </td>

                                <td>
                                    <span class="subject-code">
                                        {{ $subject->code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="subject-name">
                                        {{ $subject->name }}
                                    </span>
                                </td>

                                <td>
                                    <div class="subject-description">
                                        {{ $subject->description ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <a href="{{ route('admin.subjects.show', $subject->id) }}"
                                       class="subject-detail-btn">
                                        Lihat Detail
                                        <span>→</span>
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="subject-empty">
                                    <div class="subject-empty-icon">
                                        ▦
                                    </div>

                                    <strong>
                                        Belum Ada Mata Pelajaran
                                    </strong>

                                    <p>
                                        @if(request('search'))
                                            Tidak ditemukan mata pelajaran
                                            yang sesuai dengan pencarian.
                                        @else
                                            Belum terdapat data mata pelajaran
                                            untuk kelas {{ $grade }}.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($subjects->hasPages())
                <div class="subject-pagination">
                    {{ $subjects->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>