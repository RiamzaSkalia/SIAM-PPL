@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-3" style="color: #2b3990;">Pemetaan Penempatan & Bimbingan Asistensi Mengajar</h3>

{{-- Notifikasi Melayang Responsif (Success & Error) --}}
@if(session('success'))
    <div id="success-alert" class="alert alert-success fade show rounded-4 d-flex align-items-center justify-content-between px-4 py-3 shadow-lg" 
         role="alert" 
         style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 92%; max-width: 450px; background-color: #28a745; color: white; border: none; transition: all 0.5s ease;">
        <div class="d-flex align-items-center me-3">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
            <span class="fw-semibold">{{ session('success') }}</span>
        </div>
        <button type="button" class="btn-close btn-close-white ms-auto" onclick="closeNotification()" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div id="error-alert" class="alert alert-danger fade show rounded-4 d-flex align-items-center justify-content-between px-4 py-3 shadow-lg" 
         role="alert" 
         style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 92%; max-width: 450px; background-color: #dc3545; color: white; border: none; transition: all 0.5s ease;">
        <div class="d-flex align-items-center me-3">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> 
            <span class="fw-semibold">{{ session('error') }}</span>
        </div>
        <button type="button" class="btn-close btn-close-white ms-auto" onclick="closeNotification()" aria-label="Close"></button>
    </div>
@endif

<div class="p-3" style="background-color: #f7ede2; border-radius: 12px;">
    <h6 class="fw-bold mb-3"><i class="bi bi-diagram-3-fill"></i> Alokasi Mahasiswa ke Sekolah Mitra, Guru Pamong, dan Dosen Pembimbing (PILKOM ULM)</h6>
    
    {{-- Filter Dropdown (Periode & Jenjang) & Action Bar Responsif --}}
    <form action="{{ route('admin.pemetaan.index') }}" method="GET" class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        {{-- Bagian Kiri: Filter Dropdown --}}
        <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1 flex-md-grow-0">
            <select name="periode_id" 
                    class="form-select rounded-pill border-0 fw-semibold shadow-sm" 
                    style="background-color: #cbcfef; color: #2b3990; font-size: 13.5px; padding: 7px 34px 7px 16px; min-width: 195px; width: auto;" 
                    onchange="this.form.submit()">
                <option value="">📅 Semua Periode</option>
                @foreach($periodeList as $p)
                    <option value="{{ $p->id }}" {{ request('periode_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_periode }}</option>
                @endforeach
            </select>

            <select name="jenjang" 
                    class="form-select rounded-pill border-0 fw-semibold shadow-sm" 
                    style="background-color: #cbcfef; color: #2b3990; font-size: 13.5px; padding: 7px 34px 7px 16px; min-width: 175px; width: auto;" 
                    onchange="this.form.submit()">
                <option value="">🏫 Semua Jenjang</option>
                <option value="SMP/MTS" {{ request('jenjang') == 'SMP/MTS' ? 'selected' : '' }}>SMP/MTS</option>
                <option value="SMA/MA" {{ request('jenjang') == 'SMA/MA' ? 'selected' : '' }}>SMA/MA/SMK</option>
            </select>
        </div>

        {{-- Bagian Kanan: Tombol Export & Tambah --}}
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.pemetaan.pdf') }}" target="_blank"
               class="btn btn-danger rounded-pill px-3 py-2 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center text-nowrap"
               style="font-size: 13.5px; line-height: 1.2;">
                📄 REKAP PEMETAAN
            </a>
            <a href="{{ route('admin.pemetaan.create') }}" 
               class="btn-tambah px-3 py-2 d-inline-flex align-items-center justify-content-center text-nowrap"
               style="font-size: 13.5px; line-height: 1.2;">
                + Plotting Baru
            </a>
        </div>
    </form>

    {{-- Tabel Pemetaan Responsif --}}
    <div class="table-responsive">
        <table class="table table-custom datatable-siam align-middle text-start" style="min-width: 1000px;">
            <thead>
                <tr class="text-center text-nowrap">
                    <th width="4%">NO</th>
                    <th width="23%">SEKOLAH MITRA & JENJANG</th>
                    <th width="19%">GURU PAMONG</th>
                    <th width="19%">DOSEN PEMBIMBING</th>
                    <th width="23%">MAHASISWA & NO. WA</th>
                    <th width="12%">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plotting as $index => $item)
                @php
                    $ditempatkan = $item->mahasiswa->count();
                    $kuota = $item->sekolah->kuota ?? 0;
                    $isFull = $ditempatkan >= $kuota;
                @endphp
                <tr>
                    <td class="text-center fw-bold">{{ $index + 1 }}</td>
                    
                    {{-- Column 1: Sekolah Mitra --}}
                    <td>
                        <div class="fw-bold text-primary">{{ $item->sekolah->nama_sekolah ?? '-' }}</div>
                        <small class="d-block text-muted">Jenjang: {{ $item->sekolah->jenjang ?? '-' }}</small>
                        <small class="d-block text-muted">Kuota: {{ $kuota }} / Ditempatkan: {{ $ditempatkan }}</small>
                        <div class="mt-1">
                            @if($isFull)
                                <span class="badge bg-success rounded-pill" style="font-size: 11px;">[ STATUS: FULL 🟢 ]</span>
                            @else
                                <span class="badge bg-warning text-dark rounded-pill" style="font-size: 11px;">[ Sisa Kuota: {{ $kuota - $ditempatkan }} 🟡 ]</span>
                            @endif
                        </div>
                    </td>

                    {{-- Column 2: Guru Pamong --}}
                    <td>
                        <div class="fw-semibold">{{ $item->sekolah->guruPamong->nama_guru_pamong ?? '-' }}</div>
                        <small class="text-muted d-block">WA: {{ $item->sekolah->guruPamong->no_hp ?? '-' }}</small>
                    </td>

                    {{-- Column 3: Dosen Pembimbing --}}
                    <td>
                        <div class="fw-semibold">{{ $item->dosen->nama_dosen ?? '-' }}</div>
                        <small class="text-muted d-block">NIP: {{ $item->dosen->nip ?? '-' }}</small>
                    </td>

                    {{-- Column 4: Mahasiswa List --}}
                    <td>
                        <ol class="ps-3 m-0" style="font-size: 13px;">
                            @foreach($item->mahasiswa as $mhs)
                                <li class="mb-1">
                                    <strong>{{ $mhs->nama_mahasiswa }}</strong>
                                    <span class="text-muted">({{ $mhs->nim }})</span>
                                    @if($mhs->no_hp)
                                        <br><small class="text-success"><i class="bi bi-whatsapp"></i> {{ $mhs->no_hp }}</small>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </td>

                    {{-- Column 5: Aksi --}}
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1 text-nowrap">
                            <a href="{{ route('admin.pemetaan.edit', $item->id) }}" class="btn-action-edit">✏️ Edit</a>
                            <button type="button" class="btn-action-hapus" onclick="openDeleteModal('{{ $item->id }}')">🗑️ Hapus</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Hapus --}}
@foreach($plotting as $item)
<div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 p-4 text-center border-0 shadow">
            <div class="modal-body p-0">
                <h5 class="fw-bold mb-3" style="color: #2b3990;">Konfirmasi Hapus</h5>
                <p class="text-muted mb-4">Apakah Anda yakin ingin menghapus data plot bimbingan di <strong>{{ $item->sekolah->nama_sekolah ?? '-' }}</strong>?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.pemetaan.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    function closeNotification() {
        const alertSuccess = document.getElementById('success-alert');
        const alertError = document.getElementById('error-alert');
        [alertSuccess, alertError].forEach(alertElement => {
            if (alertElement) {
                alertElement.style.opacity = '0';
                alertElement.style.transform = 'translate(-50%, -20px)';
                setTimeout(() => { alertElement.style.display = 'none'; }, 500);
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function() { closeNotification(); }, 5000);
    });

    function openDeleteModal(id) {
        const modalElement = document.getElementById('deleteModal' + id);
        if (modalElement && typeof bootstrap !== 'undefined') {
            const myModal = new bootstrap.Modal(modalElement);
            myModal.show();
        }
    }
</script>
@endsection