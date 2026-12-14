<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-bold text-slate-800">
                Data Mata Pelajaran
            </h2>
            <p class="text-sm text-slate-500">
                Pengelolaan mata pelajaran berdasarkan tingkat kelas
            </p>
        </div>
    </x-slot>

    <style>
        .subject-container {
            max-width: 1250px;
            margin: auto;
            padding: 32px 24px;
        }

        .subject-hero {
            position: relative;
            overflow: hidden;
            padding: 32px;
            border-radius: 18px;
            background: linear-gradient(120deg, #172b4d, #294b78);
            color: white;
            margin-bottom: 28px;
            box-shadow: 0 8px 22px rgba(15, 36, 71, .12);
        }

        .subject-hero::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 35px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -55px;
            top: -90px;
        }

        .subject-hero-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
        }

        .subject-hero-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            color: #e2eaf7;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 16px;
        }

        .subject-hero h3 {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .subject-hero p {
            color: #d5dfed;
            font-size: 14px;
            line-height: 1.8;
        }

        .subject-alert {
            padding: 15px 18px;
            margin-bottom: 20px;
            border-radius: 11px;
            font-size: 14px;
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

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .section-heading h4 {
            color: #172b4d;
            font-size: 18px;
            font-weight: 800;
        }

        .section-heading p {
            color: #64748b;
            font-size: 13px;
            margin-top: 4px;
        }

        .grade-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .grade-card {
            display: flex;
            flex-direction: column;
            min-height: 295px;
            padding: 25px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            text-decoration: none;
            transition: all .22s ease;
            box-shadow: 0 3px 10px rgba(15, 36, 71, .04);
        }

        .grade-card:hover {
            transform: translateY(-5px);
            border-color: #294b78;
            box-shadow: 0 12px 26px rgba(15, 36, 71, .10);
        }

        .grade-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 23px;
        }

        .grade-icon {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #eaf0f8;
            color: #294b78;
            font-size: 22px;
            font-weight: 800;
        }

        .grade-number {
            color: #cbd5e1;
            font-size: 30px;
            font-weight: 800;
        }

        .grade-card h5 {
            color: #172b4d;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .grade-card-description {
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .grade-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            padding: 8px 12px;
            background: #f1f5f9;
            color: #294b78;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .grade-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid #e9eef5;
            color: #294b78;
            font-size: 13px;
            font-weight: 800;
        }

        .grade-link-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #eaf0f8;
            transition: all .2s ease;
        }

        .grade-card:hover .grade-link-arrow {
            background: #294b78;
            color: white;
            transform: translateX(3px);
        }

        .subject-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-top: 25px;
            padding: 17px 19px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .subject-info-icon {
            flex-shrink: 0;
            color: #294b78;
            font-size: 20px;
        }

        .subject-info p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .subject-info strong {
            color: #334155;
        }

        @media (max-width: 850px) {
            .grade-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .subject-container {
                padding: 22px 14px;
            }

            .subject-hero {
                padding: 25px 21px;
            }

            .subject-hero h3 {
                font-size: 23px;
            }

            .grade-grid {
                grid-template-columns: 1fr;
            }

            .grade-card {
                min-height: 270px;
            }

            .section-heading {
                align-items: flex-start;
            }
        }
    </style>

    <div class="subject-container">

        {{-- HEADER UTAMA --}}
        <div class="subject-hero">
            <div class="subject-hero-content">
                <div class="subject-hero-label">
                    <span>●</span>
                    SISTEM INFORMASI AKADEMIK
                </div>

                <h3>Pengelolaan Data Mata Pelajaran</h3>

                <p>
                    Kelola daftar mata pelajaran sekolah berdasarkan tingkat
                    kelas. Pilih salah satu tingkat kelas untuk melihat,
                    menambahkan, mengubah, menghapus, serta mengelola data
                    mata pelajaran.
                </p>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="subject-alert success">
                <strong>Berhasil!</strong>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="subject-alert error">
                <strong>Perhatian!</strong>
                {{ session('error') }}
            </div>
        @endif

        {{-- PILIH TINGKAT KELAS --}}
        <div class="section-heading">
            <div>
                <h4>Pilih Tingkat Kelas</h4>
                <p>
                    Pilih tingkat kelas untuk membuka pengelolaan mata pelajaran.
                </p>
            </div>
        </div>

        <div class="grade-grid">

            @foreach([
                'X' => ['label' => 'Kelas 10', 'number' => '01'],
                'XI' => ['label' => 'Kelas 11', 'number' => '02'],
                'XII' => ['label' => 'Kelas 12', 'number' => '03'],
            ] as $grade => $item)

                <a href="{{ route('admin.subjects.index', ['grade' => $grade]) }}"
                   class="grade-card">

                    <div class="grade-card-top">
                        <div class="grade-icon">
                            {{ $grade }}
                        </div>

                        <span class="grade-number">
                            {{ $item['number'] }}
                        </span>
                    </div>

                    <h5>{{ $item['label'] }}</h5>

                    <p class="grade-card-description">
                        Kelola data mata pelajaran yang digunakan
                        untuk seluruh kelas pada tingkat {{ $item['label'] }}.
                    </p>

                    <div class="grade-count">
                        <span>▦</span>
                        {{ $gradeCounts[$grade] ?? 0 }} Mata Pelajaran
                    </div>

                    <div class="grade-link">
                        <span>Lihat Daftar Mata Pelajaran</span>

                        <span class="grade-link-arrow">
                            →
                        </span>
                    </div>

                </a>

            @endforeach

        </div>

        {{-- INFORMASI --}}
        <div class="subject-info">
            <div class="subject-info-icon">ⓘ</div>

            <p>
                <strong>Informasi:</strong>
                Data mata pelajaran dikelompokkan berdasarkan tingkat kelas.
                Pastikan memilih tingkat kelas yang sesuai sebelum melakukan
                pengelolaan data.
            </p>
        </div>

    </div>
</x-app-layout>