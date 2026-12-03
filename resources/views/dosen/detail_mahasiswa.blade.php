@extends('layouts.dosen')

@section('title', 'Detail Mahasiswa Bimbingan')
@section('page-title', 'Detail Mahasiswa Bimbingan')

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
@php
    $namaMhs = $mahasiswa->nama_mahasiswa ?? $mahasiswa->nama ?? '-';
    $nimMhs = $mahasiswa->nim ?? '-';
    $jmlBimbingan = $jumlahBimbingan ?? 0;
    $targetBimbingan = $targetBimbingan ?? 5;
    $memenuhi = $statusMemenuhi ?? ($jmlBimbingan >= $targetBimbingan);
@endphp

<div class="container-fluid px-0">
    <!-- Informasi Mahasiswa -->
    <div class="p-3 p-md-4 bg-white rounded-4 shadow-sm mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #2b3990;">{{ $namaMhs }}</h4>
            <p class="text-muted mb-1" style="font-size: 14px;">
                NIM: <strong class="text-dark">{{ $nimMhs }}</strong>
            </p>
            <p class="text-muted mb-0" style="font-size: 14px;">
                Total Bimbingan Disetujui: <strong class="text-dark">{{ $jmlBimbingan }}/{{ $targetBimbingan }}</strong>
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @if($memenuhi)
                <span class="badge rounded-pill px-3 py-2 fw-bold"
                      style="background-color: #d3f9d8; color: #2b8a3e; font-size: 12px;">
                    Status: Memenuhi
                </span>
            @else
                <span class="badge rounded-pill px-3 py-2 fw-bold"
                      style="background-color: #fff3bf; color: #9c6b00; font-size: 12px;">
                    Status: Belum Memenuhi
                </span>
            @endif

            <!-- Tombol Cetak Kartu (Aktif jika >= target) -->
            @if($memenuhi)
                <a href="{{ Route::has('dosen.mahasiswa.cetak') ? route('dosen.mahasiswa.cetak', $mahasiswa->id) : '#' }}"
                   target="_blank"
                   class="btn btn-sm btn-success rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1"
                   style="font-size: 12px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Kartu</span>
                </a>
            @else
                <button type="button"
                        disabled
                        class="btn btn-sm btn-secondary rounded-pill px-3 py-2 fw-bold opacity-50"
                        style="font-size: 12px;">
                    Cetak Kartu (Belum {{ $jmlBimbingan }}/{{ $targetBimbingan }})
                </button>
            @endif
        </div>
    </div>

    <!-- Riwayat & Log Konsultasi (DataTable) -->
    <div class="p-3 p-md-4 bg-white rounded-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0" style="color: #2b3990; font-size: 15px;">
                RIWAYAT KONSULTASI &amp; VERIFIKASI
            </h6>
            <a href="{{ Route::has('dosen.mahasiswa.bimbingan') ? route('dosen.mahasiswa.bimbingan') : '#' }}"
               class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1"
               style="font-size: 12px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <div class="bg-white rounded-3">
            <table id="tabelRiwayatDosen" class="table table-hover align-middle mb-0 w-100" style="font-size: 13.5px; min-width: 980px;">
                <thead style="background-color: #1e1b4b; color: white;">
                    <tr>
                        <th width="4%" class="text-center py-3">NO</th>
                        <th width="13%" class="py-3">TANGGAL &amp; WAKTU</th>
                        <th width="12%" class="py-3">MEDIA / METODE</th>
                        <th width="16%" class="py-3" style="min-width: 150px;">TOPIK DIBAHAS</th>
                        <th width="15%" class="py-3" style="min-width: 150px;">REFLEKSI MAHASISWA</th>
                        <th width="14%" class="py-3" style="min-width: 140px;">SARAN / UMPAN BALIK DOSEN PEMBIMBING</th>
                        <th width="13%" class="py-3" style="min-width: 140px;">TINDAK LANJUT MAHASISWA</th>
                        <th width="8%" class="text-center py-3">STATUS</th>
                        <th width="7%" class="text-center py-3">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($konsultasis as $idx => $log)
                        @php
                            $statusVal = strtolower($log->status_validasi ?? 'menunggu');
                            $isMenunggu = in_array($statusVal, ['pending', 'menunggu', 'menunggu verifikasi', '']);
                            $mediaKonsul = $log->media_konsul ?? $log->media ?? 'Tatap Muka';
                            $refleksiMhs = $log->refleksi_mahasiswa ?? '-';
                            $saranDosen = $log->saran_dosen ?? '-';
                            $tindakLanjutMhs = $log->tindak_lanjut_mahasiswa ?? $log->tindak_lanjut ?? '-';

                            $tanggalTampil = !empty($log->tanggal_konsul)
                                ? \Carbon\Carbon::parse($log->tanggal_konsul)->translatedFormat('d M Y')
                                : '-';

                            $waktuTampil = $log->waktu_konsul
                                ?? $log->waktu_format
                                ?? (!empty($log->created_at) ? \Carbon\Carbon::parse($log->created_at)->format('H:i') : null);
                        @endphp
                        <tr>
                            <td class="text-center fw-bold py-3">{{ $idx + 1 }}</td>
                            <td class="py-3 text-nowrap">
                                <div class="fw-semibold text-dark">{{ $tanggalTampil }}</div>
                                @if(!empty($waktuTampil))
                                    <small class="text-muted">{{ $waktuTampil }}</small>
                                @endif
                            </td>
                            <td class="py-3 text-nowrap">
                                <span class="badge bg-light text-dark border px-2 py-1">{{ $mediaKonsul }}</span>
                            </td>
                            <td class="py-3 fw-semibold text-dark">{{ $log->topik_dibahas }}</td>
                            <td class="py-3 text-secondary" style="white-space: pre-line;">{{ $refleksiMhs }}</td>
                            <td class="py-3 text-secondary" style="white-space: pre-line;">{{ $saranDosen }}</td>
                            <td class="py-3 text-secondary" style="white-space: pre-line;">{{ $tindakLanjutMhs }}</td>
                            <td class="text-center py-3 text-nowrap">
                                @if($statusVal === 'disetujui')
                                    <span class="badge rounded-pill px-3 py-2 fw-bold"
                                          style="background-color: #d3f9d8; color: #2b8a3e; font-size: 12px;">
                                        Disetujui
                                    </span>
                                @elseif($statusVal === 'ditolak')
                                    <span class="badge rounded-pill px-3 py-2 fw-bold"
                                          style="background-color: #ffe3e3; color: #c92a2a; font-size: 12px;">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 fw-bold"
                                          style="background-color: #fff3bf; color: #9c6b00; font-size: 12px;">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="text-center py-3 text-nowrap">
                                @if($isMenunggu)
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <form action="{{ Route::has('dosen.konsultasi.setujui') ? route('dosen.konsultasi.setujui', $log->id) : '#' }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" title="Setujui">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <form action="{{ Route::has('dosen.konsultasi.tolak') ? route('dosen.konsultasi.tolak', $log->id) : '#' }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" title="Tolak">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                <span>Tolak</span>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#tabelRiwayatDosen')) return;

        const table = $('#tabelRiwayatDosen').DataTable({
            scrollX: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
            columnDefs: [
                { orderable: false, searchable: false, targets: [0, 8] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Belum ada riwayat log bimbingan yang diajukan oleh mahasiswa ini.",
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