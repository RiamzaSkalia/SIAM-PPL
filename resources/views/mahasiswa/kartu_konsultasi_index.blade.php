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
{{-- Notifikasi Error --}}
@if(session('error'))
    <div class="alert alert-danger rounded-4 mb-4 border-0 shadow-sm fw-semibold fs-6 d-flex align-items-center px-3 px-md-4 py-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" class="me-3 flex-shrink-0" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
        </svg>
        <div class="text-break">{{ session('error') }}</div>
    </div>
@endif

{{-- Card Container Utama --}}
<div class="p-3 p-md-5 shadow-sm bg-white rounded-4 border" style="border-color: #f1f5f9 !important;">
    
    {{-- Header & Tombol Aksi --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h3 class="fw-bold m-0 fs-4 fs-md-3 d-inline-flex align-items-center gap-2" style="color: #2b3990;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="flex-shrink-0" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Kartu Konsultasi</span>
            </h3>
            <p class="text-muted small fs-md-6 m-0 mt-1">Preview dan cetak kartu bimbingan resmi Asistensi Mengajar</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-1.5" style="font-size: 14px;" onclick="window.scrollTo({top: 350, behavior: 'smooth'});">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>Preview</span>
            </button>
            
            @if($isEligible)
                <a href="{{ route('mahasiswa.kartu.cetak') }}" target="_blank" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm text-center w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-1.5" style="font-size: 14px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Kartu Konsultasi</span>
                </a>
            @else
                <button type="button" class="btn btn-secondary rounded-pill px-4 py-2 fw-bold shadow-sm w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-1.5" disabled style="opacity: 0.65; cursor: not-allowed; font-size: 14px;" title="Minimal 5 bimbingan disetujui">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Cetak Kartu Konsultasi</span>
                </button>
            @endif
        </div>
    </div>

    {{-- Alert Kelayakan --}}
    @if($isEligible)
        <div class="alert alert-success border-0 rounded-4 py-3 px-3 px-md-4 mb-4 fs-6 d-flex align-items-start align-items-sm-center shadow-sm" style="background-color: #d1e7dd; color: #0f5132;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" class="me-3 flex-shrink-0" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <strong>Syarat Terpenuhi!</strong> ({{ $totalDisetujui }}/5 Sesi Terverifikasi). Kartu konsultasi telah siap untuk dicetak.
            </div>
        </div>
    @else
        <div class="alert alert-warning border-0 rounded-4 py-3 px-3 px-md-4 mb-4 fs-6 d-flex align-items-start align-items-sm-center shadow-sm" style="background-color: #fff3cd; color: #664d03;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" class="me-3 flex-shrink-0" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
            <div>
                <strong>Syarat belum terpenuhi!</strong> Saat ini baru <strong>{{ $totalDisetujui }}/5 Sesi Terverifikasi</strong>. Anda memerlukan minimal 5 bimbingan disetujui DPL.
            </div>
        </div>
    @endif

    {{-- Banner Program Studi --}}
    <div class="p-3 p-md-4 text-white mb-4 shadow-sm" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="min-w-0">
                <small class="text-uppercase text-light opacity-75 fw-semibold d-block mb-1" style="letter-spacing: 0.5px;">Program Studi</small>
                <h2 class="fw-bold m-0 fs-4 fs-md-2 text-break" style="color: #a5b4fc;">Pendidikan Komputer</h2>
                <span class="small fs-md-6 text-light opacity-90 d-block mt-1">Universitas Lambung Mangkurat</span>
            </div>
            <div class="d-none d-md-block opacity-25 flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3L1 8.4l11 5.4 8.6-4.2V16h2V8.4L12 3z" />
                    <path d="M5.2 12.2v4.3c0 1.9 3 3.5 6.8 3.5s6.8-1.6 6.8-3.5v-4.3L12 15.5l-6.8-3.3z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Detail Biodata --}}
    <div class="p-3 p-md-4 rounded-4 mb-4 border" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
        <h6 class="fw-bold mb-3 text-uppercase text-secondary d-inline-flex align-items-center gap-1.5" style="letter-spacing: 0.5px; font-size: 13px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
            </svg>
            <span>Data Peserta &amp; Penugasan</span>
        </h6>
        <div class="row g-3" style="font-size: 14px;">
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="p-1 p-md-2">
                    <span class="text-muted d-block small">Nama Mahasiswa</span>
                    <strong class="text-dark fs-6 d-block text-break">{{ $mahasiswa->nama_mahasiswa }}</strong>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="p-1 p-md-2">
                    <span class="text-muted d-block small">NIM</span>
                    <strong class="text-dark fs-6 d-block text-break">{{ $mahasiswa->nim }}</strong>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="p-1 p-md-2">
                    <span class="text-muted d-block small">Sekolah Mitra</span>
                    <strong class="text-dark fs-6 d-block text-break">{{ $plotting->sekolah->nama_sekolah ?? '-' }}</strong>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="p-1 p-md-2">
                    <span class="text-muted d-block small">Dosen Pembimbing Lapangan</span>
                    <strong class="text-dark fs-6 d-block text-break">{{ $plotting->dosen->nama_dosen ?? 'Belum ditentukan' }}</strong>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="p-1 p-md-2">
                    <span class="text-muted d-block small">Guru Pamong</span>
                    <strong class="text-dark fs-6 d-block text-break">{{ $plotting->sekolah->guruPamong->nama_guru_pamong ?? '-' }}</strong>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="p-1 p-md-2">
                    <span class="text-muted d-block small">Periode Asistensi Mengajar</span>
                    <strong class="text-dark fs-6 d-block text-break">{{ $plotting->periode->nama_periode ?? '2025/2026' }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Konsultasi --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="fw-bold m-0 fs-6 fs-md-5 d-inline-flex align-items-center gap-2" style="color: #2b3990;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Riwayat Konsultasi Terverifikasi</span>
        </h5>
    </div>

    <div class="bg-white rounded-4 border shadow-sm p-3">
        <table id="tabelKartuTerverifikasi" class="table align-middle mb-0 w-100" style="font-size: 13.5px; min-width: 820px;">
            <thead style="background-color: #1e1b4b; color: white;">
                <tr>
                    <th width="4%" class="text-center py-3">NO</th>
                    <th width="12%" class="py-3">TANGGAL</th>
                    <th width="12%" class="py-3">MEDIA</th>
                    <th width="18%" class="py-3" style="min-width: 160px;">TOPIK DIBAHAS</th>
                    <th width="18%" class="py-3" style="min-width: 160px;">REFLEKSI MAHASISWA</th>
                    <th width="18%" class="py-3" style="min-width: 160px;">SARAN / UMPAN BALIK</th>
                    <th width="18%" class="py-3" style="min-width: 160px;">TINDAK LANJUT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatKonsultasi as $idx => $k)
                <tr @style(['background-color: #f8fafc;' => $idx % 2 == 1])>
                    <td class="text-center fw-bold py-3">{{ $idx + 1 }}</td>
                    <td class="py-3 fw-semibold text-nowrap">{{ \Carbon\Carbon::parse($k->tanggal_konsul)->translatedFormat('d F Y') }}</td>
                    <td class="py-3 text-nowrap">
                        <span class="badge bg-light text-dark border px-2 py-1">{{ $k->media_konsul }}</span>
                    </td>
                    <td class="py-3">{{ $k->topik_dibahas }}</td>
                    <td class="py-3 text-secondary">{{ $k->refleksi_mahasiswa ?? '-' }}</td>
                    <td class="py-3 text-secondary">{{ $k->saran_dosen ?? '-' }}</td>
                    <td class="py-3 text-secondary">{{ $k->tindak_lanjut ?? '-' }}</td>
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
        if ($.fn.DataTable.isDataTable('#tabelKartuTerverifikasi')) return;

        const table = $('#tabelKartuTerverifikasi').DataTable({
            scrollX: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
            columnDefs: [
                { orderable: false, searchable: false, targets: [0] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Belum ada bimbingan yang divalidasi/disetujui oleh Dosen Pembimbing.",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "›",
                    previous: "‹"
                }
            }
        });

        table.on('order.dt search.dt draw.dt', function () {
            let i = 1;
            table.cells(null, 0, { search: 'applied', order: 'applied' }).every(function () {
                this.data(i++);
            });
        }).draw();
    });
</script>
@endpush