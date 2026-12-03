@extends('layouts.mahasiswa')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<style>
    div.dataTables_wrapper div.dataTables_length,
    div.dataTables_wrapper div.dataTables_filter {
        text-align: left;
        margin-bottom: 0.75rem;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        width: 100%;
        margin-left: 0 !important;
        margin-top: 0.25rem;
    }
    @media (min-width: 576px) {
        div.dataTables_wrapper div.dataTables_filter {
            text-align: right;
        }
        div.dataTables_wrapper div.dataTables_filter input {
            width: auto;
            margin-left: 0.5rem !important;
            margin-top: 0;
        }
    }
    div.dataTables_wrapper div.dataTables_paginate ul.pagination {
        justify-content: center;
        flex-wrap: wrap;
        gap: 2px;
    }
    @media (min-width: 576px) {
        div.dataTables_wrapper div.dataTables_paginate ul.pagination {
            justify-content: flex-end;
        }
    }
</style>
@endpush

@section('content')
<!-- SALAM PEMBUKA & HEADING DASHBOARD -->
<div class="mb-4">
    <h3 class="fw-bold m-0 fs-4 fs-md-3" style="color: #2b3990;">
        Selamat Datang, {{ $mahasiswa->nama_mahasiswa ?? Auth::user()->name }}!
    </h3>
    <p class="text-muted small fs-md-6 m-0 mt-1">
        Program Asistensi Mengajar {{ $plotting->periode->nama_periode ?? '2025/2026' }} — Pendidikan Komputer (PILKOM ULM)
    </p>
</div>

<!-- INFO DOSEN, GURU PAMONG & SEKOLAH PENUGASAN -->
<div class="card card-custom p-3 p-md-4 mb-4" style="background-color: #f7ede2; border-left: 6px solid #3b31b2;">
    <div class="row g-3">
        <!-- Kolom Kiri: Dosen Pembimbing Lapangan -->
        <div class="col-12 col-md-4 d-flex align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="#3b31b2" stroke-width="1.8" viewBox="0 0 24 24" class="me-3 flex-shrink-0" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <div class="min-w-0">
                <small class="text-muted d-block fw-semibold">Dosen Pembimbing Lapangan (DPL)</small>
                <strong class="text-dark fs-6 d-block text-break">{{ $plotting->dosen->nama_dosen ?? 'Belum Di-plotting' }}</strong>
            </div>
        </div>

        <!-- Kolom Tengah: Guru Pamong Sekolah -->
        <div class="col-12 col-md-4 d-flex align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="#28a745" stroke-width="1.8" viewBox="0 0 24 24" class="me-3 flex-shrink-0" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="min-w-0">
                <small class="text-muted d-block fw-semibold">Guru Pamong Sekolah</small>
                @if(isset($plotting) && $plotting->sekolah && $plotting->sekolah->guruPamong)
                    <strong class="text-dark fs-6 d-block text-break">{{ $plotting->sekolah->guruPamong->nama_guru_pamong }}</strong>
                    <small class="text-muted d-block mb-1" style="font-size: 12px;">
                        WA: {{ $plotting->sekolah->guruPamong->no_hp ?? '-' }}
                    </small>
                    <a href="{{ route('mahasiswa.pamong.form') }}" class="btn btn-warning btn-sm rounded-pill px-3 py-1 fw-bold shadow-sm" style="font-size: 11.5px;">
                        ✏️ Edit Guru Pamong
                    </a>
                @else
                    <strong class="text-dark fs-6 d-block mb-1">Belum terdaftar</strong>
                    @if(isset($plotting) && $plotting->sekolah)
                        <a href="{{ route('mahasiswa.pamong.form') }}" class="btn btn-success btn-sm rounded-pill px-3 py-1 fw-bold shadow-sm" style="font-size: 11.5px;">
                            + Tambah Data Guru Pamong
                        </a>
                    @endif
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Sekolah Penugasan -->
        <div class="col-12 col-md-4 d-flex align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="#fd7e14" stroke-width="1.8" viewBox="0 0 24 24" class="me-3 flex-shrink-0" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
            </svg>
            <div class="min-w-0">
                <small class="text-muted d-block fw-semibold">Sekolah Penugasan</small>
                <strong class="text-dark fs-6 d-block text-break">{{ $plotting->sekolah->nama_sekolah ?? 'Belum ditentukan' }}</strong>
                <small class="text-muted">({{ $plotting->sekolah->jenjang ?? '-' }})</small>
            </div>
        </div>
    </div>
</div>

<!-- BARIS CARD PROGRESS & STATUS KARTU KONSULTASI -->
<div class="row g-3 g-md-4 mb-4">
    <!-- BARIS LEFT: PROGRESS KONSULTASI -->
    <div class="col-12 col-lg-7">
        <div class="card card-custom p-3 p-md-4 h-100 shadow-sm">
            <h6 class="fw-bold mb-3" style="color: #2b3990;">
                PROGRESS KONSULTASI BIMBINGAN
            </h6>

            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <span class="fw-bold text-dark fs-6">Total Sesi Valid : {{ $totalSesiValid }} / 5 Sesi</span>
                <span class="badge bg-primary px-3 py-2 rounded-pill fs-6">{{ $persenProgress }}%</span>
            </div>

            <div class="progress mb-4" style="height: 14px; border-radius: 10px; background-color: #e9ecef;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                    @style(['width: ' . $persenProgress . '%', 'background-color: #3b31b2'])
                    aria-valuenow="{{ $persenProgress }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <div class="row text-center pt-2 border-top g-2">
                <div class="col-4 border-end">
                    <small class="text-muted d-block" style="font-size: 12px;">Tervalidasi DPL</small>
                    <strong class="text-success fs-6 fs-md-5">{{ $totalSesiValid }} Sesi</strong>
                </div>
                <div class="col-4 border-end">
                    <small class="text-muted d-block" style="font-size: 12px;">Menunggu Review</small>
                    <strong class="text-warning fs-6 fs-md-5">{{ $totalMenunggu }} Sesi</strong>
                </div>
                <div class="col-4">
                    <small class="text-muted d-block" style="font-size: 12px;">Perlu Perbaikan</small>
                    <strong class="text-danger fs-6 fs-md-5">{{ $totalDitolak }} Sesi</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS RIGHT: STATUS KARTU KONSULTASI (PDF) -->
    <div class="col-12 col-lg-5">
        <div class="card card-custom p-3 p-md-4 h-100 shadow-sm text-center d-flex flex-column justify-content-between" style="background-color: #f8fafc;">
            <div>
                <h6 class="fw-bold mb-3 text-start" style="color: #2b3990;">
                    STATUS KARTU KONSULTASI (PDF)
                </h6>

                @if($isEligible)
                    <div class="alert alert-success rounded-4 border-0 py-3 mb-3 d-flex align-items-start gap-2 text-start">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" class="flex-shrink-0 mt-0.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <strong class="d-block fs-6 mb-1">SYARAT TERPENUHI &amp; SIAP DICETAK</strong>
                            <small style="font-size: 13px;">Seluruh sesi bimbingan telah divalidasi oleh DPL. Silakan unduh dokumen resmi.</small>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning rounded-4 border-0 py-3 mb-3 d-flex align-items-start gap-2 text-start">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" class="flex-shrink-0 mt-0.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <div>
                            <strong class="d-block fs-6 mb-1">SYARAT BELUM TERPENUHI</strong>
                            <small style="font-size: 13px;">Memerlukan minimal 5 bimbingan disetujui (Saat ini: <strong>{{ $totalSesiValid }}/5 Sesi</strong>).</small>
                        </div>
                    </div>
                @endif
            </div>

            <div>
                @if($isEligible)
                    <a href="{{ route('mahasiswa.kartu.cetak') }}" target="_blank" class="btn text-white rounded-pill px-3 px-md-4 py-2 w-100 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-1.5" style="background-color: #28a745; font-size: 14px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>CETAK KARTU KONSULTASI (PDF)</span>
                    </a>
                @else
                    <a href="{{ route('mahasiswa.kartu') }}" class="btn btn-secondary rounded-pill px-3 px-md-4 py-2 w-100 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-1.5" style="font-size: 14px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span>PREVIEW KARTU KONSULTASI</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- TABEL RIWAYAT KONSULTASI TERAKHIR -->
<div class="bg-white rounded-4 shadow-sm p-3 p-md-4">
    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2 mb-3">
        <h5 class="fw-bold m-0 fs-6 fs-md-5 d-inline-flex align-items-center gap-1.5" style="color: #2b3990;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>RIWAYAT KONSULTASI TERAKHIR</span>
        </h5>
        <a href="{{ route('mahasiswa.konsultasi.create') }}" class="btn text-white rounded-pill px-4 py-2 fw-bold text-center d-inline-flex align-items-center justify-content-center gap-1.5" style="background-color: #3b31b2; font-size: 14px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Log Bimbingan Baru</span>
        </a>
    </div>

    <div class="bg-white rounded-3">
        <table id="tabelRiwayatDashboard" class="table align-middle text-center m-0 w-100" style="font-size: 14px; min-width: 650px;">
            <thead style="background-color: #1e1b4b; color: white;">
                <tr>
                    <th width="16%" class="py-3">TGL &amp; MEDIA</th>
                    <th width="27%" class="py-3">TOPIK KONSULTASI</th>
                    <th width="18%" class="py-3">STATUS VALIDASI DPL</th>
                    <th width="27%" class="py-3">CATATAN / SARAN DOSEN</th>
                    <th width="12%" class="py-3">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($konsultasiTerakhir as $item)
                <tr>
                    <td class="py-3 text-nowrap">
                        <strong>{{ \Carbon\Carbon::parse($item->tanggal_konsul)->translatedFormat('d M Y') }}</strong><br>
                        <span class="badge bg-light text-dark border mt-1">{{ $item->media_konsul }}</span>
                    </td>
                    <td class="text-start py-3 fw-semibold">{{ $item->topik_dibahas }}</td>
                    <td class="py-3 text-nowrap">
                        @if($item->status_validasi == 'disetujui')
                            <span class="badge bg-success rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Disetujui</span>
                            </span>
                        @elseif($item->status_validasi == 'ditolak')
                            <span class="badge bg-danger rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Ditolak</span>
                            </span>
                        @else
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Menunggu</span>
                            </span>
                        @endif
                    </td>
                    <td class="text-start py-3">{{ $item->saran_dosen ?? '-' }}</td>
                    <td class="py-3 text-nowrap">
                        <a href="{{ route('mahasiswa.konsultasi.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#tabelRiwayatDashboard')) return;

        $('#tabelRiwayatDashboard').DataTable({
            scrollX: true,
            autoWidth: false,
            pageLength: 5,
            lengthMenu: [[5, 10, 25, -1], [5, 10, 25, "Semua"]],
            columnDefs: [
                { orderable: false, searchable: false, targets: [4] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Belum ada riwayat bimbingan yang tercatat.",
                paginate: {
                    next: "›",
                    previous: "‹"
                }
            }
        });
    });
</script>
@endpush