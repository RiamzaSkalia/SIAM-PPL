@extends('layouts.dosen')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold m-0 d-inline-flex align-items-center gap-2" style="color: #2b3990;">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <span>Monitoring Rekognisi Matkul Mahasiswa</span>
    </h3>
    <p class="text-muted fs-6 m-0 mt-1">Daftar seluruh mahasiswa bimbingan dan pengaturan batas SKS rekognisi</p>
</div>

{{-- Alert Notifikasi Error / Success --}}
@if(session('error'))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 fw-semibold d-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" class="flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 fw-semibold d-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" class="flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-4 shadow-sm p-3 p-md-4">
    <div class="table-responsive">
        <table id="tabelRekognisiMahasiswa" class="table align-middle text-center m-0 w-100" style="font-size: 14px; min-width: 650px;">
            <thead style="background-color: #1e1b4b; color: white;">
                <tr>
                    <th width="5%" class="py-3">No</th>
                    <th width="35%" class="text-start py-3">Nama Mahasiswa / NIM</th>
                    <th width="20%" class="py-3">Jumlah Matkul Diajukan</th>
                    <th width="20%" class="py-3">Akumulasi SKS Disetujui</th>
                    <th width="20%" class="py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswaList as $idx => $mhs)
                @php
                    $jumlahDiajukan = $mhs->pengajuanRekognisi->count();
                    $totalSks = $mhs->pengajuanRekognisi
                        ->where('status', 'Disetujui')
                        ->sum(function ($item) {
                            return $item->matkulRekognisi->sks ?? $item->sks ?? 0;
                        });
                    $maxSks = $mhs->max_sks_rekognisi ?? 20;
                @endphp
                <tr>
                    <td class="fw-bold">{{ $idx + 1 }}</td>
                    <td class="text-start">
                        <strong>{{ $mhs->nama_mahasiswa }}</strong><br>
                        <small class="text-muted">NIM: {{ $mhs->nim }}</small>
                    </td>
                    <td>
                        <span class="badge {{ $jumlahDiajukan > 0 ? 'bg-light text-dark border' : 'bg-secondary' }} rounded-pill px-3 py-2">
                            {{ $jumlahDiajukan }} Matkul
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                            <strong>{{ $totalSks }}</strong> / {{ $maxSks }} SKS
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('dosen.rekognisi.show', $mhs->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-bold shadow-sm text-nowrap">
                            ⚙️ Atur SKS &amp; Verifikasi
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
<script>
    $(function () {
        if ($.fn.DataTable.isDataTable('#tabelRekognisiMahasiswa')) return;

        $('#tabelRekognisiMahasiswa').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: -1 }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ mahasiswa",
                infoEmpty: "Belum ada mahasiswa bimbingan yang diplotting kepada Anda.",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Belum ada mahasiswa bimbingan yang diplotting kepada Anda.",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
@endpush