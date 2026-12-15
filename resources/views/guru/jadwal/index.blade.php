<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Jadwal Mengajar
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftar jadwal pelajaran yang menjadi tanggung jawab Anda.
            </p>
        </div>
    </x-slot>

    <style>
        .jm-card { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.08); }
        .jm-head { display:flex; justify-content:space-between; align-items:center; gap:16px; padding:28px 32px; color:#fff; background:linear-gradient(100deg,#172657,#1d3da8); }
        .jm-label { font-size:13px; font-weight:700; letter-spacing:.04em; color:#bfdbfe; }
        .jm-title { font-size:24px; font-weight:700; margin:4px 0; }
        .jm-sub { font-size:15px; color:#cbd5f5; }
        .jm-icon { flex-shrink:0; width:64px; height:64px; border-radius:12px; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.14); }

        /* Area isi dengan latar putih kebiruan */
        .jm-body { padding:24px 32px 32px; background:linear-gradient(160deg,#f5f8ff 0%,#e7eefc 55%,#dbe6fa 100%); }

        .jm-total { display:flex; align-items:center; gap:12px; padding:18px 22px; margin-bottom:22px; border:1px solid #c7d7fe; border-radius:12px; background:#fff; color:#1e3a8a;
            box-shadow:0 2px 8px rgba(30,58,138,.08); transition:transform .2s ease, box-shadow .2s ease; }
        .jm-total:hover { transform:translateY(-2px); box-shadow:0 8px 18px rgba(30,58,138,.14); }

        .jm-table { overflow-x:auto; background:#fff; border:1px solid #d3e0f5; border-radius:12px; box-shadow:0 2px 8px rgba(30,58,138,.08); }
        .jm-table table { width:100%; text-align:left; font-size:15px; color:#475569; }
        .jm-table th { padding:20px 24px; background:#172657; font-size:13px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:#fff; }
        .jm-table td { padding:22px 24px; border-top:1px solid #e2e8f0; white-space:nowrap; }
        .jm-table tbody tr { transition:background-color .2s ease; }
        .jm-table tbody tr:hover { background:#f1f6ff; }
        .jm-table .jm-strong { font-weight:600; color:#0f172a; }
        .jm-empty { text-align:center; padding:48px 0; color:#64748b; }
        @media (max-width:640px) { .jm-head, .jm-body { padding:20px; } .jm-icon { display:none; } }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="jm-card">

                <div class="jm-head">
                    <div>
                        <p class="jm-label">JADWAL MENGAJAR</p>
                        <h3 class="jm-title">Jadwal Mengajar Saya</h3>
                        @if ($teacher)
                            <p class="jm-sub">
                                {{ $teacher->name }}
                                @if ($teacher->nip)
                                    | NIP: {{ $teacher->nip }}
                                @endif
                            </p>
                        @endif
                    </div>
                    <div class="jm-icon">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <div class="jm-body">
                    @if (!$teacher)
                        <div class="jm-empty">
                            <h4 class="text-lg font-semibold">Data Guru Belum Terhubung</h4>
                            <p class="mt-2">Akun Anda belum terhubung dengan data guru. Silakan hubungi Admin sekolah.</p>
                        </div>
                    @elseif ($schedules->isEmpty())
                        <div class="jm-empty">
                            <h4 class="text-lg font-semibold">Belum Ada Jadwal Mengajar</h4>
                            <p class="mt-2">Saat ini belum ada jadwal yang ditetapkan untuk Anda.</p>
                        </div>
                    @else
                        <div class="jm-total">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p>Total jadwal mengajar: <strong>{{ $schedules->count() }} jadwal</strong></p>
                        </div>

                        <div class="jm-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Hari</th>
                                        <th>Waktu</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Ruangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($schedules as $schedule)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="jm-strong">{{ $schedule->day }}</td>
                                            <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                                            <td class="jm-strong">{{ $schedule->subject->name ?? '-' }}</td>
                                            <td>{{ $schedule->schoolClass->class_name ?? '-' }}</td>
                                            <td>{{ $schedule->room ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>