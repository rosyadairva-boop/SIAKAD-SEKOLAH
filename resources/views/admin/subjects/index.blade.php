<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Data Mata Pelajaran
        </h2>
    </x-slot>

    <style>
        .subject-container {
            max-width: 1150px;
            margin: auto;
            padding: 30px 20px;
        }

        .subject-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #294b78;
            box-shadow: 0 3px 12px rgba(15, 36, 71, 0.06);
        }

        .subject-heading {
            margin-bottom: 28px;
        }

        .subject-heading h2 {
            color: #0f2447;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .subject-heading p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .subject-alert {
            padding: 14px 17px;
            margin-bottom: 20px;
            border-radius: 9px;
            font-size: 14px;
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

        .grade-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .grade-card {
            display: block;
            position: relative;
            padding: 27px 24px;
            background: linear-gradient(145deg, #ffffff, #f8faff);
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .grade-card:hover {
            transform: translateY(-4px);
            border-color: #294b78;
            box-shadow: 0 9px 22px rgba(15, 36, 71, 0.10);
        }

        .grade-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8eef8;
            color: #294b78;
            border-radius: 13px;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .grade-card h3 {
            color: #0f2447;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .grade-card p {
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .grade-count {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            background: #e8eef8;
            color: #294b78;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
        }

        .grade-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 22px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            color: #294b78;
            font-size: 13.5px;
            font-weight: 700;
        }

        @media (max-width: 800px) {
            .grade-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            .subject-container {
                padding: 18px 12px;
            }

            .subject-card {
                padding: 21px 16px;
            }

            .grade-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="subject-container">
        <div class="subject-card">

            <div class="subject-heading">
                <h2>Data Mata Pelajaran</h2>
                <p>
                    Pilih tingkat kelas untuk melihat dan mengelola daftar
                    mata pelajaran yang digunakan pada masing-masing tingkat.
                </p>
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

            <div class="grade-grid">

                @foreach([
                    'X' => 'Kelas 10',
                    'XI' => 'Kelas 11',
                    'XII' => 'Kelas 12',
                ] as $grade => $label)

                    <a href="{{ route('admin.subjects.index', ['grade' => $grade]) }}"
                       class="grade-card">

                        <div class="grade-icon">
                            {{ $grade }}
                        </div>

                        <h3>{{ $label }}</h3>

                        <p>
                            Kelola data mata pelajaran untuk seluruh kelas
                            pada tingkat {{ $label }}.
                        </p>

                        <span class="grade-count">
                            {{ $gradeCounts[$grade] ?? 0 }} Mata Pelajaran
                        </span>

                        <div class="grade-link">
                            <span>Lihat Daftar Mata Pelajaran</span>
                            <span>→</span>
                        </div>

                    </a>

                @endforeach

            </div>

        </div>
    </div>
</x-app-layout>