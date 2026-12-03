@extends('layouts.dosen')

@section('content')
@php
    $namaDosen = $dosen->nama_dosen ?? auth()->user()->name ?? 'Dosen Pembimbing';
    $periodeLabel = $activePeriode->nama_periode ?? ($periode ?? 'Belum Ditentukan');

    $jmlMahasiswa = max((int) ($jumlahMahasiswa ?? ($totalMahasiswa ?? 0)), 0);
    $jmlTotalLog = max((int) ($totalLog ?? ($totalKonsultasi ?? 0)), 0);
    $jmlMenunggu = max((int) ($menungguVerifikasi ?? 0), 0);
    $jmlDisetujui = max((int) ($logDisetujui ?? max($jmlTotalLog - $jmlMenunggu, 0)), 0);

    // Hitung mahasiswa layak cetak (minimal 5 sesi disetujui/tervalidasi)
    $mhsLayak = isset($mahasiswaLayak)
        ? (int) $mahasiswaLayak
        : (isset($mahasiswaLayakCetak) ? (int) $mahasiswaLayakCetak : 0);

    // Batasi agar tidak melebihi total mahasiswa bimbingan
    $mhsLayak = min(max($mhsLayak, 0), $jmlMahasiswa);

    // Hitung mahasiswa belum layak berdasarkan total mahasiswa bimbingan
    $mhsBelumLayak = isset($mahasiswaBelumLayak)
        ? min(max((int) $mahasiswaBelumLayak, 0), $jmlMahasiswa)
        : max($jmlMahasiswa - $mhsLayak, 0);

    // Jika controller mengirim keduanya dan jumlahnya berbeda, utamakan konsistensi terhadap $jmlMahasiswa
    if ($jmlMahasiswa > 0 && ($mhsLayak + $mhsBelumLayak) !== $jmlMahasiswa) {
        $mhsBelumLayak = max($jmlMahasiswa - $mhsLayak, 0);
    }

    $pctLayak = $jmlMahasiswa > 0 ? (int) round(($mhsLayak / $jmlMahasiswa) * 100) : 0;
    $pctBelumLayak = $jmlMahasiswa > 0 ? (int) round(($mhsBelumLayak / $jmlMahasiswa) * 100) : 0;

    $daftarLogMenunggu = $logMenunggu ?? ($konsultasiMenunggu ?? collect());
    $daftarAktivitas = $konsultasiTerakhir ?? ($aktivitasTerakhir ?? $daftarLogMenunggu);
@endphp

{{-- Header Sambutan & Tanggal Responsif --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <div class="min-w-0">
        <h3 class="fw-bold m-0 fs-4 fs-md-3 text-break" style="color: #2b3990;">Selamat Datang, {{ $namaDosen }}!</h3>
        <p class="text-muted m-0 mt-1 small fs-md-6">
            Ringkasan Bimbingan Asistensi Mengajar &middot; Periode Aktif:
            <strong class="text-dark">{{ $periodeLabel }}</strong>
        </p>
    </div>
    <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm text-nowrap d-inline-flex align-items-center gap-1" style="font-size: 13px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
    </span>
</div>

{{-- Row 1: Statistik Card Modern (2x2 di HP, 1x4 di Desktop) --}}
<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-start border-primary border-4 d-flex justify-content-between align-items-center h-100">
            <div>
                <small class="text-muted fw-bold d-block" style="font-size: 11px;">MAHASISWA BIMBINGAN</small>
                <h3 class="fw-bold m-0 mt-1 text-primary">{{ $jmlMahasiswa }}</h3>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" class="text-primary-emphasis ms-2 flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-start border-success border-4 d-flex justify-content-between align-items-center h-100">
            <div>
                <small class="text-muted fw-bold d-block" style="font-size: 11px;">TOTAL LOG BIMBINGAN</small>
                <h3 class="fw-bold m-0 mt-1 text-success">{{ $jmlTotalLog }}</h3>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" class="text-success-emphasis ms-2 flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-start border-warning border-4 d-flex justify-content-between align-items-center h-100">
            <div>
                <small class="text-muted fw-bold d-block" style="font-size: 11px;">MENUNGGU VERIFIKASI</small>
                <h3 class="fw-bold m-0 mt-1 text-warning">{{ $jmlMenunggu }}</h3>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" class="text-warning-emphasis ms-2 flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="p-3 bg-white rounded-4 shadow-sm border-start border-info border-4 d-flex justify-content-between align-items-center h-100">
            <div>
                <small class="text-muted fw-bold d-block" style="font-size: 11px;">LOG DISETUJUI</small>
                <h3 class="fw-bold m-0 mt-1 text-info">{{ $jmlDisetujui }}</h3>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" class="text-info-emphasis ms-2 flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>
</div>

{{-- Row 2: Progress Kelayakan --}}
<div class="p-3 p-md-4 bg-white rounded-4 shadow-sm mb-4">
    <h6 class="fw-bold mb-3" style="color: #2b3990; font-size: 14px;">
        PROGRESS KELAYAKAN CETAK KARTU KONSULTASI (MINIMAL 5 SESI VALIDASI)
    </h6>

    <div class="mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1" style="font-size: 14px;">
            <span class="fw-semibold">Mahasiswa Layak Cetak</span>
            <span class="fw-bold text-success">{{ $pctLayak }}% ({{ $mhsLayak }} / {{ $jmlMahasiswa }} Mhs)</span>
        </div>
        <div class="progress rounded-pill" style="height: 14px; background-color: #e9ecef;">
            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar"
                 @style(['width: ' . $pctLayak . '%'])
                 aria-valuenow="{{ $pctLayak }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    <div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1" style="font-size: 14px;">
            <span class="fw-semibold">Mahasiswa Belum Layak</span>
            <span class="fw-bold text-danger">{{ $pctBelumLayak }}% ({{ $mhsBelumLayak }} / {{ $jmlMahasiswa }} Mhs)</span>
        </div>
        <div class="progress rounded-pill" style="height: 14px; background-color: #e9ecef;">
            <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated" role="progressbar"
                 @style(['width: ' . $pctBelumLayak . '%'])
                 aria-valuenow="{{ $pctBelumLayak }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>
</div>

{{-- Row 3: Perhatian & Aktivitas --}}
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="p-3 p-md-4 bg-white rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="fw-bold mb-3 text-danger d-inline-flex align-items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <span>PERINGATAN &amp; TINDAK LANJUT BIMBINGAN</span>
                </h6>
                <ul class="list-unstyled mb-4" style="font-size: 14px;">
                    @if($jmlMenunggu > 0)
                        <li class="mb-2">
                            <strong>{{ $jmlMenunggu }} Log Konsultasi menunggu validasi Anda</strong>
                            <br><small class="text-muted">(Segera tinjau catatan bimbingan mahasiswa agar progres mereka berjalan lancar)</small>
                        </li>
                    @endif
                    @if($mhsBelumLayak > 0)
                        <li class="mb-2">
                            <strong>{{ $mhsBelumLayak }} Mahasiswa bimbingan belum memenuhi minimal 5 sesi validasi</strong>
                            <br><small class="text-muted">(Pantau frekuensi konsultasi rutin sebelum batas cetak kartu)</small>
                        </li>
                    @endif
                    @if($jmlMenunggu == 0 && $mhsBelumLayak == 0)
                        <li class="text-success fw-bold">Seluruh log bimbingan telah divalidasi dan mahasiswa bimbingan sudah memenuhi target!</li>
                    @endif
                </ul>
            </div>
            <div>
                <a href="{{ Route::has('dosen.mahasiswa.bimbingan') ? route('dosen.mahasiswa.bimbingan') : '#' }}"
                   class="btn btn-outline-primary rounded-pill btn-sm px-3 py-2 fw-bold d-inline-flex align-items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Buka Mahasiswa Bimbingan</span>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="p-3 p-md-4 bg-white rounded-4 shadow-sm h-100">
            <h6 class="fw-bold mb-3" style="color: #2b3990;">AKTIVITAS KONSULTASI TERAKHIR</h6>
            <ul class="list-unstyled mb-0" style="font-size: 14px;">
                @forelse($daftarAktivitas as $item)
                    @php
                        $namaMhs = $item->mahasiswa->nama_mahasiswa
                            ?? $item->mahasiswa->nama
                            ?? optional(optional($item->plottingBimbingan ?? $item->plotting)->mahasiswa)->first()->nama_mahasiswa
                            ?? 'Mahasiswa';
                        $namaSekolah = $item->mahasiswa->sekolahMitra->nama_sekolah
                            ?? optional(optional($item->plottingBimbingan ?? $item->plotting)->sekolah)->nama_sekolah
                            ?? '-';
                        $statusVal = $item->status_validasi ?? 'menunggu';
                    @endphp
                    <li class="mb-2 pb-2 border-bottom d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <strong>{{ $namaMhs }}</strong>
                            <span class="text-muted">({{ $namaSekolah }})</span>
                            <br><small class="text-muted">Konsul &middot; Status: {{ ucfirst($statusVal) }} oleh {{ $namaDosen }}</small>
                        </div>
                        @if(strtolower($statusVal) === 'menunggu' && isset($item->id) && Route::has('dosen.konsultasi.verify'))
                            <a href="{{ route('dosen.konsultasi.verify', $item->id) }}"
                               class="btn btn-sm text-white rounded-pill px-3 fw-bold flex-shrink-0"
                               style="background-color: #2b3990;">
                                Verifikasi
                            </a>
                        @endif
                    </li>
                @empty
                    <li class="text-muted">Belum ada aktivitas konsultasi pada periode ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection