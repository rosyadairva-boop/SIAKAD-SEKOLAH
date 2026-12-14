{{-- resources/views/admin/subjects/grade.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Mata Pelajaran Kelas {{ $grade }}
        </h2>
    </x-slot>

    <style>
        .subject-container {
            max-width: 1150px;
            margin: auto;
            padding: 28px 20px;
        }

        .subject-card {
            background: #ffffff;
            padding: 28px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #294b78;
            box-shadow: 0 2px 10px rgba(15, 36, 71, 0.05);
        }

        .subject-header {
            margin-bottom: 24px;
        }

        .subject-header h2 {
            color: #0f2447;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .subject-header p {
            color: #64748b;
            font-size: 13.5px;
            margin: 0;
        }

        .subject-grade-badge {
            display: inline-block;
            margin-top: 12px;
            padding: 7px 13px;
            background: #e3ebf7;
            color: #294b78;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
        }

        .subject-alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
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
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .subject-toolbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .subject-search {
            display: flex;
            gap: 8px;
            flex: 1;
            max-width: 480px;
        }

        .subject-search input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-size: 13.5px;
            color: #1e293b;
            background: #ffffff;
        }

        .subject-search input:focus {
            border-color: #294b78;
            box-shadow: 0 0 0 3px rgba(41, 75, 120, 0.12);
        }

        .subject-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
        }

        .subject-btn:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .subject-btn.back {
            background: #64748b;
        }

        .subject-btn.search {
            background: #294b78;
        }

        .subject-btn.add {
            background: #0f2447;
        }

        .subject-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
        }

        .subject-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .subject-table th {
            background: #0f2447;
            color: #ffffff;
            padding: 15px;
            text-align: left;
            font-size: 12.5px;
            font-weight: 600;
        }

        .subject-table td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #334155;
            vertical-align: middle;
        }

        .subject-table tbody tr:hover {
            background: #f8faff;
        }

        .subject-table tbody tr:last-child td {
            border-bottom: none;
        }

        .subject-code {
            display: inline-block;
            background: #e3ebf7;
            color: #294b78;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
        }

        .subject-btn.export {
            background: #0f766e;
        }

        .subject-name {
            color: #0f2447;
            font-weight: 700;
        }

        .subject-description {
            max-width: 350px;
            line-height: 1.55;
            color: #64748b;
        }

        .subject-detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            background: #e3ebf7;
            color: #294b78;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
            transition: 0.2s;
        }

        .subject-detail-btn:hover {
            background: #294b78;
            color: #ffffff;
        }

        .subject-empty {
            text-align: center !important;
            padding: 40px 20px !important;
            color: #64748b !important;
            background: #f8faff;
        }

        .subject-pagination {
            margin-top: 20px;
        }

        .subject-count {
            margin-bottom: 14px;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .subject-container {
                padding: 18px 12px;
            }

            .subject-card {
                padding: 20px 16px;
            }

            .subject-header h2 {
                font-size: 20px;
            }

            .subject-toolbar {
                align-items: stretch;
            }

            .subject-toolbar-left {
                width: 100%;
            }

            .subject-search {
                max-width: none;
            }

            .subject-btn.add {
                width: 100%;
            }
        }
    </style>

    <div class="subject-container">
        <div class="subject-card">

            <div class="subject-header">
                <h2>Daftar Mata Pelajaran</h2>

                <p>
                    Kelola data mata pelajaran yang digunakan untuk
                    kegiatan pembelajaran kelas {{ $grade }}.
                </p>

                <span class="subject-grade-badge">
                    Tingkat Kelas {{ $grade }}
                </span>
            </div>

            @if(session('success'))
                <div class="subject-alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="subject-alert error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="subject-alert error">
                    Terdapat kesalahan pada proses sebelumnya.
                    Silakan periksa kembali data yang dimasukkan.
                </div>
            @endif

            <div class="subject-toolbar">

                <div class="subject-toolbar-left">
                    <a href="{{ route('admin.subjects.index') }}"
                    class="subject-btn back">
                        ← Kembali
                    </a>

                    <a href="{{ route('admin.subjects.export', ['grade' => $grade]) }}"
                    class="subject-btn export">
                        ↓ Export Excel
                    </a>
                </div>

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
                    + Tambah Mata Pelajaran
                </a>

            </div>

            <div class="subject-count">
                Menampilkan {{ $subjects->total() }} mata pelajaran
                untuk kelas {{ $grade }}.
            </div>

            <div class="subject-table-wrapper">
                <table class="subject-table">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th width="150">Kode</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Deskripsi</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($subjects as $subject)
                            <tr>
                                <td>
                                    {{ $loop->iteration + $subjects->firstItem() - 1 }}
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
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="subject-empty">
                                    <strong>Belum ada mata pelajaran.</strong>
                                    <br>
                                    Silakan tambahkan mata pelajaran untuk kelas {{ $grade }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="subject-pagination">
                {{ $subjects->links() }}
            </div>

        </div>
    </div>
</x-app-layout>