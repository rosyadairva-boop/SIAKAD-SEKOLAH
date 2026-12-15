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

        /* HERO BANNER BIRU + DUA LINGKARAN CINCIN GRADASI */
        .subject-hero {
            position: relative;
            overflow: hidden;
            padding: 36px 34px;
            border-radius: 20px;
            background: linear-gradient(125deg, #132544 0%, #1d3864 55%, #2b5088 100%);
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 12px 28px rgba(19, 37, 68, 0.16);
        }

        /* Cincin Besar Kanan Atas */
        .subject-hero::before {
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

        /* Cincin Kedua Bertumpuk di Bawahnya */
        .subject-hero::after {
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

        .subject-hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
        }

        .subject-hero-label {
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

        .subject-hero-label span {
            color: #60a5fa;
            font-size: 10px;
        }

        .subject-hero h3 {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
        }

        .subject-hero p {
            color: #d5dfed;
            font-size: 14px;
            line-height: 1.75;
        }

        .subject-alert {
            padding: 15px 18px;
            margin-bottom: 22px;
            border-radius: 12px;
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

        .grade-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        /* KARTU KELAS DENGAN AKSEN GRADASI & BULAT HALUS */
        .grade-card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 300px;
            padding: 26px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid #dce6f3;
            border-radius: 18px;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 14px rgba(19, 37, 68, 0.05);
        }

        /* Cincin Dekoratif Halus di Sudut Kanan Atas Kartu */
        .grade-card::before {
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

        .grade-card:hover {
            transform: translateY(-6px);
            border-color: #2b5088;
            background: #ffffff;
            box-shadow: 0 16px 32px rgba(19, 37, 68, 0.12);
        }

        .grade-card:hover::before {
            border-color: rgba(43, 80, 136, 0.09);
            transform: scale(1.08);
        }

        .grade-card-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        /* Badge Romawi Bergradasi Biru Navy */
        .grade-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: linear-gradient(135deg, #172b4d 0%, #2b5088 100%);
            color: #ffffff;
            font-size: 21px;
            font-weight: 800;
            box-shadow: 0 6px 14px rgba(23, 43, 77, 0.22);
            transition: transform 0.25s ease;
        }

        .grade-card:hover .grade-icon {
            transform: scale(1.06);
        }

        .grade-number {
            color: #cbd5e1;
            font-size: 32px;
            font-weight: 800;
            transition: color 0.25s ease;
        }

        .grade-card:hover .grade-number {
            color: #93c5fd;
        }

        .grade-card h5 {
            position: relative;
            z-index: 1;
            color: #172b4d;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .grade-card-description {
            position: relative;
            z-index: 1;
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .grade-count {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            padding: 8px 13px;
            background: #edf3fb;
            color: #1d3864;
            border: 1px solid #d5e2f4;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .grade-card:hover .grade-count {
            background: #e1ecfa;
            border-color: #bfd4f2;
        }

        .grade-link {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 18px;
            color: #1d3864;
            font-size: 13.5px;
            font-weight: 800;
        }

        .grade-link-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #eaf0f8;
            color: #1d3864;
            transition: all 0.22s ease;
        }

        .grade-card:hover .grade-link-arrow {
            background: linear-gradient(135deg, #172b4d, #2b5088);
            color: white;
            transform: translateX(4px);
        }

        /* KOTAK INFORMASI BAWAH BERNUANSA BIRU SOFT */
        .subject-info {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 28px;
            padding: 18px 20px;
            background: linear-gradient(90deg, #eff5fc 0%, #f8fbff 100%);
            border: 1px solid #d5e3f5;
            border-radius: 14px;
        }

        .subject-info-icon {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #1d3864;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
        }

        .subject-info p {
            color: #475569;
            font-size: 13.5px;
            line-height: 1.7;
        }

        .subject-info strong {
            color: #172b4d;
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
                padding: 26px 21px;
            }

            .subject-hero h3 {
                font-size: 22px;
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
            <div class="subject-info-icon">i</div>

            <p>
                <strong>Informasi:</strong>
                Data mata pelajaran dikelompokkan berdasarkan tingkat kelas.
                Pastikan memilih tingkat kelas yang sesuai sebelum melakukan
                pengelolaan data.
            </p>
        </div>

    </div>
</x-app-layout>
