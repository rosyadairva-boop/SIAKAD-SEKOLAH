# Pasang fitur "Tandai Selesai" untuk keluhan. Jalankan dari folder proyek (yang ada file "artisan").
if (-not (Test-Path ".\artisan")) {
    Write-Host "Jalankan dari folder proyek (C:\xampp_new\htdocs\SIAKAD-temp)." -ForegroundColor Red
    exit 1
}
$utf8 = New-Object System.Text.UTF8Encoding $false
function Tulis($path, $isi) {
    $full = Join-Path (Get-Location) $path
    New-Item -ItemType Directory -Force -Path (Split-Path $full) | Out-Null
    if (Test-Path $full) { Copy-Item $full "$full.bak" -Force }
    [System.IO.File]::WriteAllText($full, $isi, $utf8)
    Write-Host "OK  $path" -ForegroundColor Green
}

Tulis 'database\migrations\2026_12_13_000000_add_selesai_at_to_keluhans_table.php' @'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('keluhans') && ! Schema::hasColumn('keluhans', 'selesai_at')) {
            Schema::table('keluhans', function (Blueprint $table) {
                // Kosong = belum ditangani. Terisi = waktu pesan ditandai selesai.
                $table->timestamp('selesai_at')->nullable()->after('pesan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('keluhans', 'selesai_at')) {
            Schema::table('keluhans', function (Blueprint $table) {
                $table->dropColumn('selesai_at');
            });
        }
    }
};
'@

Tulis 'app\Models\Keluhan.php' @'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
    protected $fillable = ['nama', 'kontak', 'pesan'];

    protected $casts = [
        'selesai_at' => 'datetime',
    ];
}
'@

Tulis 'app\Http\Controllers\KeluhanController.php' @'
<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'pesan' => 'required',
        ]);

        Keluhan::create($request->all());

        return back()->with('success', 'Keluhan berhasil dikirim ke Admin!');
    }

    // Admin menandai pesan sudah ditangani (pesan hilang dari daftar dashboard)
    public function selesai(Keluhan $keluhan)
    {
        $keluhan->forceFill(['selesai_at' => now()])->save();

        return back()->with('success', 'Pesan dari ' . $keluhan->nama . ' ditandai selesai.');
    }
}
'@

Tulis 'resources\views\admin\dashboard.blade.php' @'
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $cards = [
        [
            'label'   => 'Total Guru',
            'value'   => $totalGuru  ?? 0,
            'link'    => 'Lihat guru',
            'route'   => 'admin.guru.index',
            'accent'  => 'border-l-4 border-l-[#1e3a8a]',
            'iconBox' => 'bg-blue-50 text-[#1e3a8a]',
            'icon'    => 'M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z',
        ],
        [
            'label'   => 'Total Siswa',
            'value'   => $totalSiswa ?? 0,
            'link'    => 'Lihat siswa',
            'route'   => 'admin.students.index',
            'accent'  => 'border-l-4 border-l-emerald-600',
            'iconBox' => 'bg-emerald-50 text-emerald-700',
            'icon'    => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label'   => 'Total Kelas',
            'value'   => $totalKelas ?? 0,
            'link'    => 'Lihat kelas',
            'route'   => 'admin.classes.index',
            'accent'  => 'border-l-4 border-l-amber-500',
            'iconBox' => 'bg-amber-50 text-amber-700',
            'icon'    => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
        [
            'label'   => 'Mata Pelajaran',
            'value'   => $totalMapel ?? 0,
            'link'    => 'Lihat mapel',
            'route'   => 'admin.subjects.index',
            'accent'  => 'border-l-4 border-l-indigo-600',
            'iconBox' => 'bg-indigo-50 text-indigo-700',
            'icon'    => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
    ];

    $tindakLanjut = [
        ['Data Guru',      'Kelola akun dan data guru.',                'admin.guru.index',     'bg-blue-50 text-[#1e3a8a]'],
        ['Data Siswa',     'Kelola identitas dan data akademik siswa.', 'admin.students.index', 'bg-emerald-50 text-emerald-700'],
        ['Data Kelas',     'Kelola kelas dan tahun ajaran.',            'admin.classes.index',  'bg-amber-50 text-amber-700'],
        ['Mata Pelajaran', 'Kelola data mata pelajaran sekolah.',       'admin.subjects.index', 'bg-indigo-50 text-indigo-700'],
    ];

    // ---- Bantuan untuk kotak Keluhan & Permintaan ----
    $jumlahKeluhan = !empty($keluhans) ? count($keluhans) : 0;

    // Route "Tandai Selesai" (dibuat di langkah berikutnya). Kalau belum ada, tombolnya nonaktif.
    $linkSelesai = fn ($id) => \Illuminate\Support\Facades\Route::has('admin.keluhan.selesai')
        ? route('admin.keluhan.selesai', $id)
        : null;

    // Ubah nomor HP (08xxx / +62xxx / 62xxx) ke format WhatsApp (62xxx). Kalau kontak bukan nomor HP, hasilnya null.
    $nomorWa = function ($kontak) {
        $kontak = (string) $kontak;
        $angka  = preg_replace('/\D+/', '', $kontak);

        if (strlen($angka) < 9 || preg_match('/[A-Za-z@]/', $kontak)) {
            return null;
        }
        if (str_starts_with($angka, '0'))  return '62' . substr($angka, 1);
        if (str_starts_with($angka, '62')) return $angka;
        if (str_starts_with($angka, '8'))  return '62' . $angka;

        return $angka;
    };
@endphp

{{-- Pesan sukses (mis. setelah Tandai Selesai) --}}
@if (session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
        {{ session('success') }}
    </div>
@endif

{{-- Banner Sambutan --}}
<div class="mb-7 rounded-2xl border border-slate-200/80 bg-gradient-to-r from-[#0e203d] via-[#17305c] to-[#234a7d] p-6 text-white shadow-sm">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-blue-100">
                Panel Administrator
            </span>
            <h2 class="mt-2 text-2xl font-bold tracking-tight">
                Selamat Datang, {{ auth()->user()->name }}!
            </h2>
            <p class="mt-1 text-sm text-blue-100/90">
                Ringkasan data akademik sekolah hari ini.
            </p>
        </div>

        <div class="rounded-xl bg-white/10 px-4 py-3 text-left sm:text-right">
            <p class="text-xs font-medium text-blue-100">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <p class="mt-0.5 text-sm font-semibold text-white">
                Tahun Ajaran {{ $tahunAjaran ?? '-' }}
            </p>
        </div>
    </div>
</div>

{{-- Kartu Ringkasan (Seluruh area card langsung bisa diklik) --}}
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as $c)
        <a href="{{ $r($c['route']) }}"
           class="group block rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#234a7d] {{ $c['accent'] }}">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500 transition-colors group-hover:text-slate-700">
                        {{ $c['label'] }}
                    </p>
                    <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                        {{ $c['value'] }}
                    </p>
                </div>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-transform duration-200 group-hover:scale-105 {{ $c['iconBox'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['icon'] }}"/>
                    </svg>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs font-semibold text-slate-600 group-hover:text-[#1e3a8a]">
                <span>{{ $c['link'] }}</span>
                <span class="transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </div>
        </a>
    @endforeach
</div>

{{-- Panel Bawah --}}
<div class="mt-6 grid gap-6 lg:grid-cols-3">

    {{-- Kotak Keluhan & Permintaan (header biru + tombol aksi) --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm lg:col-span-2">
        <div class="flex items-center justify-between gap-3 bg-gradient-to-r from-[#1e40af] to-[#2563eb] px-7 py-5 text-white">
            <div>
                <h3 class="text-xl font-bold">Keluhan &amp; Permintaan Siswa</h3>
                <p class="mt-0.5 text-sm text-blue-100">Daftar pesan yang dikirim melalui portal sekolah.</p>
            </div>
            @if ($jumlahKeluhan)
                <span class="inline-flex shrink-0 items-center gap-2 rounded-full bg-yellow-300 px-4 py-1.5 text-sm font-semibold text-amber-900">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    {{ $jumlahKeluhan }} Pesan
                </span>
            @endif
        </div>

        @if ($jumlahKeluhan)
            <div class="divide-y divide-slate-100">
                @foreach ($keluhans as $item)
                    @php
                        $peran      = $item->peran ?? $item->role ?? null;
                        $wa         = $nomorWa($item->kontak);
                        $teksWa     = 'Halo ' . $item->nama . ', kami dari admin SIAKAD SMA Negeri 1 Sukamara menanggapi pesan Anda: "'
                                      . \Illuminate\Support\Str::limit($item->pesan, 120) . '"';
                        $urlSelesai = $linkSelesai($item->id);
                    @endphp

                    <div class="px-7 py-6" x-data="{ tersalin: false }">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-lg font-bold text-slate-900">
                                {{ $item->nama }}@if ($peran) <span class="font-semibold text-slate-500">- {{ ucfirst($peran) }}</span>@endif
                            </p>
                            <span class="shrink-0 rounded-lg bg-slate-100 px-3 py-1.5 text-sm text-slate-500">
                                {{ $item->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <p class="mt-1 text-sm font-medium text-[#1e40af]">Kontak: {{ $item->kontak }}</p>

                        <p class="mt-3 rounded-2xl bg-slate-50 px-5 py-3.5 text-base text-slate-700">{{ $item->pesan }}</p>

                        <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-3">
                                {{-- Salin Kontak --}}
                                <button type="button"
                                        @click="salinTeks(@js($item->kontak)).then(() => { tersalin = true; setTimeout(() => tersalin = false, 2000) })"
                                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">
                                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="9" y="9" width="11" height="11" rx="2"/><path stroke-linecap="round" d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>
                                    <span x-text="tersalin ? 'Tersalin!' : 'Salin Kontak'">Salin Kontak</span>
                                </button>

                                {{-- Balas WhatsApp (hanya kalau kontak berupa nomor HP) --}}
                                @if ($wa)
                                    <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode($teksWa) }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-5 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20l1.3-3.9A8 8 0 1 1 8.2 19L4 20Z"/></svg>
                                        Balas WhatsApp
                                    </a>
                                @endif
                            </div>

                            {{-- Tandai Selesai --}}
                            @if ($urlSelesai)
                                <form method="POST" action="{{ $urlSelesai }}" onsubmit="return confirm('Tandai pesan ini sebagai selesai?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                                        <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                                        Tandai Selesai
                                    </button>
                                </form>
                            @else
                                <button type="button" disabled title="Fitur ini aktif setelah langkah berikutnya selesai"
                                        class="inline-flex cursor-not-allowed items-center gap-2 rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white opacity-50">
                                    <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                                    Tandai Selesai
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex min-h-[260px] flex-col items-center justify-center p-6 text-center">
                <p class="text-sm font-medium text-slate-500">Belum ada keluhan atau permintaan akun yang masuk.</p>
            </div>
        @endif
    </section>

    {{-- Akses Cepat --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
        <div class="border-b border-slate-100 bg-slate-50/70 px-6 py-4">
            <h3 class="text-base font-bold text-slate-900">Tindak Lanjut &amp; Informasi</h3>
            <p class="text-xs text-slate-500">Akses cepat pengelolaan data.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($tindakLanjut as [$judul, $desc, $route, $badge])
                <a href="{{ $r($route) }}"
                   class="group flex items-center justify-between gap-3 px-6 py-4 transition-colors hover:bg-slate-50">
                    <div class="flex items-center gap-3.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-xs font-bold {{ $badge }}">
                            {{ strtoupper(mb_substr($judul, 5, 1) ?: mb_substr($judul, 0, 1)) }}
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-800 transition-colors group-hover:text-[#1e3a8a]">
                                {{ $judul }}
                            </p>
                            <p class="text-xs text-slate-500">{{ $desc }}</p>
                        </div>
                    </div>
                    <span class="text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#1e3a8a]" aria-hidden="true">
                        &rsaquo;
                    </span>
                </a>
            @endforeach
        </div>
    </section>
</div>

{{-- Fungsi salin ke clipboard (dipakai tombol "Salin Kontak") --}}
<script>
    window.salinTeks = async function (teks) {
        try {
            await navigator.clipboard.writeText(teks);
        } catch (e) {
            var a = document.createElement('textarea');
            a.value = teks;
            document.body.appendChild(a);
            a.select();
            document.execCommand('copy');
            a.remove();
        }
    };
</script>
@endsection
'@


# ---- Ubah routes\web.php (dua perubahan kecil) ----
$web  = Join-Path (Get-Location) 'routes\web.php'
$isi  = [System.IO.File]::ReadAllText($web)
$awal = $isi
$nl   = if ($isi.Contains("`r`n")) { "`r`n" } else { "`n" }

# 1) Dashboard hanya menampilkan pesan yang belum selesai
$pola = 'Keluhan::latest\(\)->get\(\)'
$jumlah = [regex]::Matches($isi, $pola).Count
if ($jumlah -eq 1) {
    $isi = [regex]::Replace($isi, $pola, "Keluhan::whereNull('selesai_at')->latest()->get()")
    Write-Host "OK  routes\web.php: dashboard hanya menampilkan pesan belum selesai" -ForegroundColor Green
} elseif ($isi.Contains("whereNull('selesai_at')")) {
    Write-Host "SKIP query dashboard (sudah diubah)" -ForegroundColor Yellow
} else {
    Write-Host "PERHATIAN: query 'Keluhan::latest()->get()' ditemukan $jumlah kali. Ubah manual menjadi: Keluhan::whereNull('selesai_at')->latest()->get()" -ForegroundColor Red
}

# 2) Route Tandai Selesai (di dalam grup admin)
if ($isi.Contains('keluhan.selesai')) {
    Write-Host "SKIP route keluhan.selesai (sudah ada)" -ForegroundColor Yellow
} else {
    $penanda = '// Export & Import Guru'
    $i = $isi.IndexOf($penanda)
    if ($i -ge 0) {
        $awalBaris = $isi.LastIndexOf("`n", $i) + 1
        $blok = "            // Tandai keluhan selesai" + $nl +
                "            Route::patch('keluhan/{keluhan}/selesai', [\App\Http\Controllers\KeluhanController::class, 'selesai'])->name('keluhan.selesai');" + $nl + $nl
        $isi = $isi.Insert($awalBaris, $blok)
        Write-Host "OK  routes\web.php: route admin.keluhan.selesai ditambahkan" -ForegroundColor Green
    } else {
        Write-Host "PERHATIAN: penanda '// Export & Import Guru' tidak ditemukan. Tambahkan route ini manual di dalam grup admin:" -ForegroundColor Red
        Write-Host "Route::patch('keluhan/{keluhan}/selesai', [\App\Http\Controllers\KeluhanController::class, 'selesai'])->name('keluhan.selesai');"
    }
}

if ($isi -ne $awal) {
    Copy-Item $web "$web.bak" -Force
    [System.IO.File]::WriteAllText($web, $isi, $utf8)
}

php artisan view:clear
php artisan route:clear
Write-Host ""
Write-Host "Selesai. Langkah berikutnya, SEGERA jalankan: php artisan migrate" -ForegroundColor Cyan
