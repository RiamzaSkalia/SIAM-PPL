<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Rekognisi Mata Kuliah - {{ $mahasiswa->nama_mahasiswa }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #111;
            margin: 15px 25px;
            line-height: 1.4;
        }
        .kop-table {
            width: 100%;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .kop-logo {
            width: 75px;
            text-align: left;
            vertical-align: middle;
        }
        .kop-logo img {
            width: 68px;
            height: auto;
        }
        .kop-text {
            text-align: center;
            vertical-align: middle;
            padding-right: 75px; /* menyeimbangkan lebar logo agar teks tepat di tengah */
        }
        .kop-univ {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.3px;
            margin: 0;
        }
        .kop-fak {
            font-size: 13px;
            font-weight: bold;
            margin: 2px 0 0 0;
        }
        .doc-title-wrap {
            text-align: center;
            margin-bottom: 14px;
        }
        .doc-title {
            font-size: 12px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .doc-subtitle {
            font-size: 11px;
            margin: 2px 0 0 0;
        }
        .bio-table {
            width: 100%;
            margin-bottom: 14px;
            font-size: 11px;
        }
        .bio-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .bio-label {
            width: 95px;
            font-weight: bold;
        }
        .bio-colon {
            width: 12px;
            text-align: center;
        }
        .bio-val {
            font-weight: bold;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 10.5px;
        }
        .main-table th, .main-table td {
            border: 1px solid #333;
            padding: 7px 8px;
        }
        .main-table th {
            background-color: #f3f4f6;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .ttd-table {
            width: 100%;
            margin-top: 20px;
            font-size: 11px;
        }
        .ttd-box {
            width: 42%;
            text-align: left;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('images/logo-ulm.png');
        $logoBase64 = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : '';
    @endphp

    <!-- KOP SURAT -->
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo ULM">
                @endif
            </td>
            <td class="kop-text">
                <p class="kop-univ">UNIVERSITAS LAMBUNG MANGKURAT</p>
                <p class="kop-fak">Fakultas Keguruan dan Ilmu Pendidikan</p>
            </td>
        </tr>
    </table>

    <!-- JUDUL KARTU -->
    <div class="doc-title-wrap">
        <p class="doc-title">KARTU REKOGNISI MATA KULIAH ASISTENSI MENGAJAR</p>
        <p class="doc-subtitle">
            PERIODE {{ $periodeAktif->nama_periode ?? $periodeAktif->tahun_akademik ?? 'Ganjil TA. 2026/2027' }}
        </p>
    </div>

    <!-- BIODATA MAHASISWA -->
    <table class="bio-table">
        <tr>
            <td class="bio-label">Nama</td>
            <td class="bio-colon">:</td>
            <td class="bio-val">{{ strtoupper($mahasiswa->nama_mahasiswa) }}</td>
        </tr>
        <tr>
            <td class="bio-label">NIM</td>
            <td class="bio-colon">:</td>
            <td class="bio-val">{{ $mahasiswa->nim }}</td>
        </tr>
        <tr>
            <td class="bio-label">Angkatan</td>
            <td class="bio-colon">:</td>
            <td class="bio-val">{{ $angkatan }}</td>
        </tr>
        <tr>
            <td class="bio-label">Prodi</td>
            <td class="bio-colon">:</td>
            <td class="bio-val">S1-Pendidikan Komputer</td>
        </tr>
    </table>

    <!-- TABEL MATA KULIAH REKOGNISI -->
    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 32px;">No</th>
                <th style="width: 85px;">KODE</th>
                <th>MATAKULIAH</th>
                <th style="width: 55px;">SKS</th>
                <th style="width: 45px;">SEM</th>
                <th style="width: 120px;">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengajuanList as $index => $item)
                @php
                    $mk = $item->matkulRekognisi;
                    $statusLower = strtolower($item->status ?? 'pending');
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $mk->kode_mk ?? '-' }}</td>
                    <td class="text-left">{{ strtoupper($mk->nama_mk ?? '-') }}</td>
                    <td class="text-center">{{ $mk->sks ?? $item->sks ?? 0 }}</td>
                    <td class="text-center">{{ $mk->semester ?? '-' }}</td>
                    <td class="text-center">
                        @if($statusLower === 'disetujui')
                            Sudah disetujui
                        @elseif($statusLower === 'ditolak')
                            Ditolak
                        @else
                            Sudah dikirim<br>Belum disetujui
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 14px; color: #555;">
                        Belum ada mata kuliah rekognisi yang diajukan.
                    </td>
                </tr>
            @endforelse
            <tr>
                <td colspan="3" class="fw-bold" style="padding-left: 12px;">Jumlah SKS Disetujui / Diajukan</td>
                <td class="text-center fw-bold">{{ $totalSksDisetujui }} / {{ $totalSksDiajukan }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <!-- TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td style="width: 58%;"></td>
            <td class="ttd-box">
                Mengetahui, Banjarmasin, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                Dosen Pembimbing Lapangan,
                <br><br><br><br><br>
                <strong>({{ $dosen->nama_dosen ?? '..............................................' }})</strong><br>
                NIP. {{ $dosen->nip ?? '' }}
            </td>
        </tr>
    </table>

</body>
</html>