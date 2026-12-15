{{-- resources/views/admin/students/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-bold text-slate-800">
                Kelola Data Murid
            </h2>
            <p class="text-sm text-slate-500">
                Pengelolaan data siswa aktif, alumni, dan siswa berhenti
            </p>
        </div>
    </x-slot>

    <style>
        .student-container {
            max-width: 1250px;
            margin: auto;
            padding: 32px 24px;
        }

        /* HERO BANNER BIRU + DUA LINGKARAN CINCIN GRADASI */
        .student-hero {
            position: relative;
            overflow: hidden;
            padding: 36px 34px;
            border-radius: 20px;
            background: linear-gradient(125deg, #132544 0%, #1d3864 55%, #2b5088 100%);
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 12px 28px rgba(19, 37, 68, 0.16);
        }

        .student-hero::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 34px solid rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            right: -60px;
            top: -115px;
            pointer-events: none;
        }

        .student-hero::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border: 28px solid rgba(147, 197, 253, 0.06);
            border-radius: 50%;
            right: 85px;
            bottom: -135px;
            pointer-events: none;
        }

        .student-hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
        }

        .student-hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(4px);
            color: #e2eaf7;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            margin-bottom: 16px;
        }

        .student-hero-label span {
            color: #60a5fa;
            font-size: 10px;
        }

        .student-hero h3 {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
        }

        .student-hero p {
            color: #d5dfed;
            font-size: 14px;
            line-height: 1.75;
        }

        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading h4 {
            color: #172b4d;
            font-size: 18.5px;
            font-weight: 800;
        }

        .section-heading p {
            color: #64748b;
            font-size: 13.5px;
            margin-top: 3px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            align-items: stretch;
        }

        /* KARTU KATEGORI (Tanpa min-height besar agar jarak teks ke tombol rapat) */
        .category-card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 26px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid #dce6f3;
            border-radius: 18px;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 14px rgba(19, 37, 68, 0.05);
        }

        .category-card::before {
            content: "";
            position: absolute;
            width: 140px;
            height: 140px;
            border: 20px solid rgba(41, 75, 120, 0.04);
            border-radius: 50%;
            right: -45px;
            top: -45px;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .category-card:hover {
            transform: translateY(-5px);
            border-color: #2b5088;
            background: #ffffff;
            box-shadow: 0 16px 32px rgba(19, 37, 68, 0.12);
        }

        .category-card:hover::before {
            border-color: rgba(43, 80, 136, 0.09);
            transform: scale(1.08);
        }

        .category-card.warning-card {
            border-color: #fde68a;
            background: linear-gradient(180deg, #ffffff 0%, #fffbeb 100%);
        }

        .category-card.warning-card::before {
            border-color: rgba(217, 119, 6, 0.05);
        }

        .category-card.warning-card:hover {
            border-color: #d97706;
            background: #ffffff;
        }

        .category-icon {
            position: relative;
            z-index: 1;
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            margin-bottom: 18px;
            color: #ffffff;
            transition: transform 0.25s ease;
        }

        .category-card:hover .category-icon {
            transform: scale(1.06);
        }

        .icon-active {
            background: linear-gradient(135deg, #0254d1 0%, #2563eb 100%);
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.22);
        }

        .icon-alumni {
            background: linear-gradient(135deg, #172b4d 0%, #2b5088 100%);
            box-shadow: 0 6px 14px rgba(23, 43, 77, 0.22);
        }

        .icon-stopped {
            background: linear-gradient(135deg, #b45309 0%, #d97706 100%);
            box-shadow: 0 6px 14px rgba(217, 119, 6, 0.22);
        }

        .category-card h5 {
            position: relative;
            z-index: 1;
            color: #172b4d;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .category-description {
            position: relative;
            z-index: 1;
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.65;
            margin-bottom: 20px;
        }

        /* TOMBOL AKSI (Rapat dengan teks & 1 baris penuh) */
        .category-btn {
            position: relative;
            z-index: 1;
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            transition: all 0.22s ease;
        }

        .btn-active {
            background: linear-gradient(135deg, #0254d1 0%, #1d4ed8 100%);
        }

        .category-card:hover .btn-active {
            background: linear-gradient(135deg, #0345ab 0%, #1e40af 100%);
        }

        .btn-alumni {
            background: linear-gradient(135deg, #172b4d 0%, #243f6d 100%);
        }

        .category-card:hover .btn-alumni {
            background: linear-gradient(135deg, #0f1e38 0%, #1b3258 100%);
        }

        .btn-stopped {
            background: linear-gradient(135deg, #c26106 0%, #d97706 100%);
        }

        .category-card:hover .btn-stopped {
            background: linear-gradient(135deg, #9a4b04 0%, #b45309 100%);
        }

        .btn-arrow {
            transition: transform 0.22s ease;
        }

        .category-card:hover .btn-arrow {
            transform: translateX(4px);
        }

        @media (max-width: 900px) {
            .category-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .student-container {
                padding: 22px 14px;
            }

            .student-hero {
                padding: 26px 21px;
            }

            .student-hero h3 {
                font-size: 22px;
            }

            .category-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="student-container">

        {{-- HEADER HALAMAN --}}
        <div class="student-hero">
            <div class="student-hero-content">
                <div class="student-hero-label">
                    <span>●</span>
                    ADMINISTRASI SEKOLAH
                </div>

                <h3>Data Murid</h3>

                <p>
                    Pilih kategori data murid yang ingin dikelola.
                    Pengelolaan data siswa dapat dilakukan melalui
                    masing-masing kategori.
                </p>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error') || $errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                {{ session('error') ?? $errors->first() }}
            </div>
        @endif

        {{-- JUDUL KATEGORI --}}
        <div class="section-heading">
            <h4>Kategori Data Murid</h4>
            <p>Pilih salah satu kategori untuk melanjutkan pengelolaan data.</p>
        </div>

        {{-- KARTU KATEGORI --}}
        <div class="category-grid">

            {{-- SISWA AKTIF --}}
            <a href="{{ route('admin.students.active') }}" class="category-card">
                <div class="category-icon icon-active">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-7 w-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>

                <h5>Siswa Aktif</h5>

                <p class="category-description">
                    Lihat dan kelola data siswa yang masih aktif
                    berdasarkan tahun angkatan.
                </p>

                <span class="category-btn btn-active">
                    <span>Buka Data Siswa</span>
                    <span class="btn-arrow" aria-hidden="true">→</span>
                </span>
            </a>

            {{-- DATA ALUMNI --}}
            <a href="{{ route('admin.students.alumni') }}" class="category-card">
                <div class="category-icon icon-alumni">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-7 w-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-7-9v5c0 1.5 3.1 3 7 3s7-1.5 7-3v-5"/>
                    </svg>
                </div>

                <h5>Data Alumni</h5>

                <p class="category-description">
                    Lihat data siswa yang telah berstatus alumni
                    beserta riwayat akademiknya.
                </p>

                <span class="category-btn btn-alumni">
                    <span>Buka Data Alumni</span>
                    <span class="btn-arrow" aria-hidden="true">→</span>
                </span>
            </a>

            {{-- SISWA BERHENTI --}}
            <a href="{{ route('admin.students.stopped') }}" class="category-card warning-card">
                <div class="category-icon icon-stopped">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-7 w-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                    </svg>
                </div>

                <h5>Siswa Berhenti</h5>

                <p class="category-description">
                    Lihat data siswa yang berstatus berhenti
                    dan kelola proses pengaktifan kembali
                    beserta riwayat kelasnya.
                </p>

                <span class="category-btn btn-stopped">
                    <span>Buka Data Siswa Berhenti</span>
                    <span class="btn-arrow" aria-hidden="true">→</span>
                </span>
            </a>

        </div>

        {{-- INFORMASI --}}
        <div class="mt-7 flex items-start gap-3.5 rounded-2xl border border-[#d5e3f5] bg-gradient-to-r from-[#eff5fc] to-[#f8fbff] p-5">
            <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#1d3864] text-white">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <div>
                <h4 class="text-sm font-bold text-[#172b4d]">
                    Informasi Pengelolaan Data
                </h4>

                <p class="mt-1 text-sm leading-6 text-slate-600">
                    Setiap kategori memiliki pengelolaan data dan riwayat
                    akademik masing-masing. Pastikan memilih kategori yang
                    sesuai dengan status siswa.
                </p>
            </div>
        </div>

    </div>
</x-app-layout>
