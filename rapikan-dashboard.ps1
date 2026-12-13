# Rapikan banner dan kartu dashboard admin (hanya dua bagian itu yang diubah).
# Jalankan dari folder proyek (yang ada file "artisan").
if (-not (Test-Path ".\artisan")) {
    Write-Host "Jalankan dari folder proyek (C:\xampp_new\htdocs\SIAKAD-temp)." -ForegroundColor Red
    exit 1
}

$utf8 = New-Object System.Text.UTF8Encoding $false
$file = Join-Path (Get-Location) 'resources\views\admin\dashboard.blade.php'
if (-not (Test-Path $file)) {
    Write-Host "File resources\views\admin\dashboard.blade.php tidak ditemukan." -ForegroundColor Red
    exit 1
}

$isi = [System.IO.File]::ReadAllText($file)
$nl  = if ($isi.Contains("`r`n")) { "`r`n" } else { "`n" }

$m1 = '{{-- BANNER SAMBUTAN --}}'
$m2 = '{{-- RINGKASAN DATA --}}'
$m3 = '{{-- KELUHAN & TINDAK LANJUT --}}'
$i1 = $isi.IndexOf($m1)
$i2 = $isi.IndexOf($m2)
$i3 = $isi.IndexOf($m3)

if ($i1 -lt 0 -or $i2 -le $i1 -or $i3 -le $i2) {
    Write-Host "Penanda bagian (BANNER SAMBUTAN / RINGKASAN DATA / KELUHAN & TINDAK LANJUT) tidak ditemukan atau berubah urutan. Tidak ada yang diubah." -ForegroundColor Red
    exit 1
}

$banner = @'
{{-- BANNER SAMBUTAN (tanpa foto, warna sama dengan sidebar) --}}
    <section class="rounded-2xl shadow-md" style="background-color: #0f294a;">
        <div class="flex flex-col justify-between gap-5 p-7 md:flex-row md:items-center md:p-9">
            <div class="max-w-lg text-white">
                <h2 class="text-3xl font-bold leading-tight md:text-4xl">Selamat Datang,</h2>
                <p class="mt-0.5 text-3xl font-bold leading-tight md:text-4xl">{{ auth()->user()->name }}!</p>

                <p class="mt-3 text-sm text-blue-100">
                    Ringkasan data akademik dan administrasi sekolah hari ini.
                </p>

                <div class="mt-5">
                    <a href="{{ $r('admin.guru.index') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-4 py-2 text-sm font-medium transition-colors hover:bg-white/25 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        Kelola Data Akademik
                    </a>
                </div>
            </div>

            <div class="self-start rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-left text-white md:self-center md:text-right">
                <p class="text-xs font-medium text-blue-100">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <p class="mt-0.5 text-sm font-semibold">
                    Tahun Ajaran {{ $tahunAjaran ?? (now()->month >= 7 ? now()->year . '/' . (now()->year + 1) : (now()->year - 1) . '/' . now()->year) }}
                </p>
            </div>
        </div>
    </section>
'@

$kartu = @'
{{-- RINGKASAN DATA (kartu sama tinggi, aksen kiri lurus) --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $c)
            <a href="{{ $r($c['route']) }}"
               class="group relative flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#294b78]">
                <span class="absolute inset-y-0 left-0 w-1.5" style="background-color: {{ $c['barColor'] }};" aria-hidden="true"></span>

                <div class="flex items-start justify-between gap-2 pl-1">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $c['label'] }}
                    </p>

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 transition-transform duration-200 group-hover:scale-105 {{ $c['iconCol'] }}" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $c['icon'] }}"/>
                    </svg>
                </div>

                <div class="mt-auto flex items-end justify-between gap-2 pl-1 pt-4">
                    <p class="text-2xl font-bold leading-none text-slate-800">
                        {{ $c['value'] }}
                        <span class="text-sm font-normal text-slate-600">{{ $c['unit'] }}</span>
                    </p>

                    <span class="text-xs text-slate-600 transition-colors {{ $c['hover'] }}">
                        {{ $c['link'] }}
                    </span>
                </div>
            </a>
        @endforeach
    </section>
'@

$banner = ($banner.Trim() -replace "\r?\n", $nl)
$kartu  = ($kartu.Trim()  -replace "\r?\n", $nl)
$sambung = $nl + $nl + '    '

$baru = $isi.Substring(0, $i1) + $banner + $sambung + $kartu + $sambung + $isi.Substring($i3)

# Warna aksen kartu: dari "border-l-4 ..." (melengkung) menjadi warna lurus
$warna = @(
    @{ Pola = '\x27cardBg\x27\s*=>\s*\x27[^\x27]*border-l-\[#294b78\]\x27,'; Ganti = "'barColor' => '#294b78'," },
    @{ Pola = '\x27cardBg\x27\s*=>\s*\x27[^\x27]*border-l-teal-600\x27,';    Ganti = "'barColor' => '#0d9488'," },
    @{ Pola = '\x27cardBg\x27\s*=>\s*\x27[^\x27]*border-l-indigo-500\x27,';  Ganti = "'barColor' => '#6366f1'," },
    @{ Pola = '\x27cardBg\x27\s*=>\s*\x27[^\x27]*border-l-slate-600\x27,';   Ganti = "'barColor' => '#475569'," }
)
foreach ($w in $warna) {
    $baru = [regex]::Replace($baru, $w.Pola, $w.Ganti)
}

$jumlahBar = [regex]::Matches($baru, "'barColor'\s*=>").Count
if ($baru.Contains("'cardBg'") -or $jumlahBar -ne 4) {
    Write-Host "Daftar kartu (`$cards) berbeda dari yang diperkirakan (barColor=$jumlahBar). Tidak ada yang diubah." -ForegroundColor Red
    exit 1
}

Copy-Item $file "$file.bak" -Force
[System.IO.File]::WriteAllText($file, $baru, $utf8)
Write-Host "OK  resources\views\admin\dashboard.blade.php (cadangan: dashboard.blade.php.bak)" -ForegroundColor Green

php artisan view:clear
Write-Host ""
Write-Host "Selesai. Refresh dashboard admin dengan Ctrl + F5." -ForegroundColor Cyan
