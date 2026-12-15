<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelas yang Saya Ajar</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar kelas berdasarkan jadwal mengajar Anda.</p>
        </div>
    </x-slot>

    <style>
        .dk-card { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.08); }
        .dk-head { display:flex; justify-content:space-between; align-items:center; gap:16px; padding:28px 32px; color:#fff; background:linear-gradient(100deg,#172657,#1d3da8); }
        .dk-label { font-size:13px; font-weight:700; letter-spacing:.04em; color:#bfdbfe; }
        .dk-title { font-size:28px; font-weight:700; margin:2px 0 6px; }
        .dk-sub { color:#cbd5f5; }
        .dk-logo { flex-shrink:0; width:64px; height:64px; border-radius:12px; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.14); }
        .dk-logo svg { width:34px; height:34px; }

        /* Area isi dengan latar putih kebiruan */
        .dk-body { padding:28px 32px 32px; background:linear-gradient(160deg,#f5f8ff 0%,#e7eefc 55%,#dbe6fa 100%); }
        .dk-row { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px; }
        .dk-pill { display:flex; flex-wrap:wrap; gap:16px; padding:9px 16px; border-radius:8px; background:#fff; border:1px solid #d3e0f5; font-size:14px; color:#334155; }
        .dk-search { width:100%; max-width:350px; background:#fff; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; transition:border-color .2s, box-shadow .2s; }
        .dk-search:focus { outline:none; border-color:#1f3f99; box-shadow:0 0 0 3px rgba(31,63,153,.15); }
        .dk-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:20px; }

        /* Kartu kelas + efek hover */
        .dk-item { background:#fff; border:1px solid #d3e0f5; border-radius:14px; padding:20px; box-shadow:0 2px 8px rgba(30,58,138,.08);
            transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
        .dk-item:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(30,58,138,.16); border-color:#9db8e8; }
        .dk-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; background:#2f55c4; color:#fff; transition:transform .2s ease; }
        .dk-icon svg { width:24px; height:24px; }
        .dk-item:hover .dk-icon { transform:scale(1.08); }
        .dk-badge { font-size:12px; font-weight:600; padding:5px 12px; border-radius:99px; background:#dcfce7; color:#15803d; }
        .dk-info { margin-top:16px; padding-top:16px; border-top:1px dashed #cbd5e1; font-size:14px; color:#475569; }
        .dk-button { display:block; margin-top:16px; padding:11px; border-radius:8px; background:#1f3f99; color:#fff; text-align:center; font-size:14px; font-weight:600; text-decoration:none;
            transition:transform .2s ease, box-shadow .2s ease, background-color .2s ease; }
        .dk-button:hover { background:#172f75; transform:translateY(-2px); box-shadow:0 6px 14px rgba(31,63,153,.35); }
        .dk-button:active { transform:translateY(0); box-shadow:none; }

        .dk-empty { text-align:center; padding:48px 0; color:#64748b; }
        @media (max-width:640px) { .dk-head, .dk-body { padding:20px; } .dk-logo { display:none; } }
    </style>

    @php
        // Ikon gedung, sama dengan menu "Kelas & Siswa" di sidebar
        $ikon = '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>';
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="dk-card">

                <div class="dk-head">
                    <div>
                        <p class="dk-label">PENGELOLAAN AKADEMIK</p>
                        <h3 class="dk-title">Daftar Kelas</h3>
                        @if ($teacher)
                            <p class="dk-sub">Guru: {{ $teacher->name }}</p>
                        @endif
                    </div>
                    <div class="dk-logo">{!! $ikon !!}</div>
                </div>

                <div class="dk-body">
                    @if (!$teacher)
                        <div class="dk-empty">
                            <h4 class="text-lg font-semibold">Data Guru Belum Terhubung</h4>
                            <p class="mt-2">Silakan hubungi Admin sekolah.</p>
                        </div>
                    @elseif ($classes->isEmpty())
                        <div class="dk-empty">
                            <h4 class="text-lg font-semibold">Belum Ada Kelas</h4>
                            <p class="mt-2">Belum ada kelas yang tercantum dalam jadwal mengajar Anda.</p>
                        </div>
                    @else
                        <div class="dk-row">
                            <div>
                                <h4 class="text-xl font-bold text-slate-900">Kelas yang Diampu</h4>
                                <p class="text-sm text-slate-500 mt-1">Daftar kelas aktif yang Anda ajar</p>
                            </div>
                            <div class="dk-pill"><span><strong>{{ $classes->count() }}</strong> Kelas Aktif</span></div>
                        </div>

                        <div class="dk-row">
                            <input type="search" id="cariKelas" class="dk-search" placeholder="Cari kelas..." aria-label="Cari kelas">
                            <div class="dk-pill">
                                <span>Total Siswa: <strong>{{ $classes->sum('students_count') }}</strong></span>
                                <span>Total Kelas: <strong>{{ $classes->count() }}</strong></span>
                            </div>
                        </div>

                        <div class="dk-grid">
                            @foreach ($classes as $class)
                                <div class="dk-item" data-nama="kelas {{ $class->class_name }} tingkat {{ $class->grade }}">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="dk-icon">{!! $ikon !!}</div>
                                        <span class="dk-badge">Kelas Aktif</span>
                                    </div>

                                    <h4 class="text-lg font-bold text-slate-900">Kelas {{ $class->class_name }}</h4>
                                    <p class="text-sm text-slate-500 mt-1">Tingkat {{ $class->grade }}</p>

                                    <div class="dk-info">
                                        <p>Jumlah siswa: <strong>{{ $class->students_count }} siswa</strong></p>
                                        <a href="{{ route('guru.kelas.show', $class->id) }}" class="dk-button">Lihat Daftar Siswa &rsaquo;</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('cariKelas')?.addEventListener('input', function () {
            const kata = this.value.trim().toLowerCase();
            document.querySelectorAll('.dk-item').forEach(function (item) {
                item.style.display = item.dataset.nama.toLowerCase().includes(kata) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>