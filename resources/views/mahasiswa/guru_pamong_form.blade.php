@extends('layouts.mahasiswa')

@section('content')
<div class="mx-auto" style="max-width: 680px;">
    <h3 class="fw-bold mb-3" style="color: #2b3990;">
        {{ $guruPamong ? 'Edit Data Guru Pamong' : 'Tambah Data Guru Pamong' }}
    </h3>

    {{-- Notifikasi Error Melayang Responsif --}}
    @if(session('error') || $errors->any())
        <div id="error-alert" class="alert alert-danger fade show rounded-4 d-flex align-items-center justify-content-between px-4 py-3 shadow-lg" 
             role="alert" 
             style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 92%; max-width: 480px; background-color: #dc3545; color: white; border: none; transition: all 0.5s ease;">
            <div class="d-flex align-items-center me-3">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> 
                <span class="fw-semibold">{{ session('error') ?? $errors->first() }}</span>
            </div>
            <button type="button" class="btn-close btn-close-white ms-auto" onclick="closeErrorNotification()" aria-label="Close"></button>
        </div>
    @endif

    <div class="p-3 p-sm-4 shadow-sm" style="background-color: #f7ede2; border-radius: 14px;">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-3 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold m-0" style="color: #2b3990;">
                    <i class="bi bi-person-badge-fill me-1"></i> Identitas Guru Pamong Sekolah Mitra
                </h6>
                <small class="text-muted">Sekolah Penugasan: <strong>{{ $sekolah->nama_sekolah }} ({{ $sekolah->jenjang }})</strong></small>
            </div>
            <a href="{{ route('mahasiswa.dashboard') }}" class="text-decoration-none text-dark fs-4 fw-bold lh-1">&times;</a>
        </div>

        <div class="alert alert-info border-0 rounded-3 mb-4" style="background-color: #e3e7fa; color: #1e1b4b; font-size: 13.5px; line-height: 1.5;">
            <i class="bi bi-info-circle-fill text-primary me-1"></i>
            Data Guru Pamong yang Anda simpan di sini akan <strong>otomatis muncul</strong> pada halaman Dosen Pembimbing (DPL), Admin, serta dicetak pada lembar pengesahan Kartu Konsultasi.
        </div>

        <form action="{{ route('mahasiswa.pamong.simpan') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold small">Nama Lengkap & Gelar Guru Pamong <span class="text-danger">*</span></label>
                <input type="text" name="nama_guru_pamong" class="form-control rounded-3 p-2" 
                       placeholder="Contoh: Budi Santoso, S.Pd., M.Pd." 
                       value="{{ old('nama_guru_pamong', $guruPamong->nama_guru_pamong ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small">NIP / NUPTK (Opsional)</label>
                <input type="text" name="nip_nik" class="form-control rounded-3 p-2" 
                       placeholder="Masukkan NIP jika ada (kosongkan jika tidak ada)" 
                       value="{{ old('nip_nik', ($guruPamong->nip_nik ?? '') !== '-' ? ($guruPamong->nip_nik ?? '') : '') }}">
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small">Nomor HP / WhatsApp Aktif <span class="text-danger">*</span></label>
                <input type="text" name="no_hp" class="form-control rounded-3 p-2" 
                       placeholder="Contoh: 081234567890" 
                       value="{{ old('no_hp', $guruPamong->no_hp ?? '') }}" required>
            </div>

            <div class="d-grid gap-2 d-sm-flex justify-content-sm-end pt-3 border-top">
                <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary rounded-pill px-4 py-2 fw-bold text-center">
                    Batal
                </a>
                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-bold">
                    💾 Simpan Data Guru Pamong
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function closeErrorNotification() {
        const alertElement = document.getElementById('error-alert');
        if (alertElement) {
            alertElement.style.opacity = '0';
            alertElement.style.transform = 'translate(-50%, -20px)';
            setTimeout(() => { alertElement.style.display = 'none'; }, 500);
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function() {
            closeErrorNotification();
        }, 5000);
    });
</script>
@endsection