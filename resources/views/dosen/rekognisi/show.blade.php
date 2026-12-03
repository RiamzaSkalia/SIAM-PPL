@extends('layouts.dosen')

@section('content')
<div class="mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h3 class="fw-bold m-0" style="color: #2b3990;">Detail Rekognisi: {{ $mahasiswa->nama_mahasiswa }}</h3>
        <p class="text-muted fs-6 m-0 mt-1">NIM: {{ $mahasiswa->nim }} &middot; Atur batas SKS dan verifikasi mata kuliah</p>
    </div>
    <a href="{{ route('dosen.rekognisi.index') }}" class="btn btn-secondary rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-1.5">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        <span>Kembali</span>
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 fw-semibold d-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" class="flex-shrink-0" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
@endif

<!-- Kotak Pengaturan Batas Maksimal Total SKS Mahasiswa -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background-color: #f8f9fa;">
    <form action="{{ route('dosen.rekognisi.updateBatas', $mahasiswa->id) }}" method="POST" class="row g-3 align-items-end">
        @csrf
        @method('PUT')
        <div class="col-md-8">
            <label class="form-label fw-bold text-dark">Batas Maksimal Total Akumulasi SKS untuk Mahasiswa Ini</label>
            <input type="number" name="maksimal_sks" value="{{ $mahasiswa->max_sks_rekognisi ?? 20 }}" class="form-control rounded-3" min="1" max="24" required>
            <small class="text-muted d-block mt-1">Total SKS yang saat ini disetujui: <strong>{{ $totalSksDisetujui }} SKS</strong></small>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn text-white fw-bold rounded-pill w-100 py-2 d-inline-flex align-items-center justify-content-center gap-1.5" style="background-color: #2b3990;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                <span>Simpan Batas SKS</span>
            </button>
        </div>
    </form>
</div>

<!-- Tabel Daftar Mata Kuliah Rekognisi Mahasiswa -->
<div class="bg-white rounded-4 shadow-sm p-4">
    <h5 class="fw-bold mb-3" style="color: #2b3990;">Daftar Mata Kuliah Rekognisi yang Diajukan</h5>
    <div class="table-responsive">
        <table class="table align-middle text-center m-0" style="font-size: 14px;">
            <thead style="background-color: #1e1b4b; color: white;">
                <tr>
                    <th width="5%" class="py-3">No</th>
                    <th width="15%" class="py-3">Kode MK</th>
                    <th width="35%" class="text-start py-3">Nama Mata Kuliah</th>
                    <th width="15%" class="py-3">Bobot SKS</th>
                    <th width="15%" class="py-3">Aksi Verifikasi</th>
                    <th width="15%" class="py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa->pengajuanRekognisi as $idx => $p)
                <tr>
                    <td class="fw-bold">{{ $idx + 1 }}</td>
                    <td><span class="badge bg-light text-dark border px-2 py-1">{{ $p->matkulRekognisi->kode_mk ?? '-' }}</span></td>
                    <td class="text-start fw-semibold">{{ $p->matkulRekognisi->nama_mk ?? '-' }}</td>
                    <td><span class="fw-bold text-primary">{{ $p->matkulRekognisi->sks ?? $p->sks }} SKS</span></td>
                    
                    {{-- Kolom Tombol Aksi Menyetujui --}}
                    <td>
                        @if($p->status != 'Disetujui')
                            <form action="{{ route('dosen.rekognisi.update', $p->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="sks" value="{{ $p->matkulRekognisi->sks ?? $p->sks }}">
                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold w-100 shadow-sm d-inline-flex align-items-center justify-content-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Setujui</span>
                                </button>
                            </form>
                        @else
                            <span class="text-muted small fst-italic">Telah Disetujui</span>
                        @endif
                    </td>

                    <td>
                        @if($p->status == 'Disetujui')
                            <span class="badge bg-success px-3 py-2">Disetujui</span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-4 text-muted">Mahasiswa ini belum mengajukan mata kuliah rekognisi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection