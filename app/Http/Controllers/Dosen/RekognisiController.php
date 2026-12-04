<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanRekognisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekognisiController extends Controller
{
    /**
     * 1. Daftar seluruh mahasiswa bimbingan untuk pemantauan & pengaturan batas SKS rekognisi
     */
    public function index()
    {
        $user = Auth::user();
        $dosen = Dosen::where('user_id', $user->id)->first();

        if (!$dosen) {
            $mahasiswaList = collect();
            return view('dosen.rekognisi.index', compact('mahasiswaList'));
        }

        // Ambil SEMUA mahasiswa bimbingan yang diplotting ke dosen ini (tanpa menunggu pengajuan)
        $mahasiswaList = Mahasiswa::whereHas('plottingBimbingan', function ($query) use ($dosen) {
            $query->where('dosen_id', $dosen->id);
        })
        ->with(['pengajuanRekognisi.matkulRekognisi'])
        ->get();

        return view('dosen.rekognisi.index', compact('dosen', 'mahasiswaList'));
    }

    /**
     * 2. Detail Rekognisi per Mahasiswa (Atur batas maksimal SKS & verifikasi MK)
     */
    public function show($mahasiswa_id)
    {
        $user = Auth::user();
        $dosen = Dosen::where('user_id', $user->id)->firstOrFail();

        $mahasiswa = Mahasiswa::with(['pengajuanRekognisi.matkulRekognisi'])
            ->findOrFail($mahasiswa_id);

        $totalSksDisetujui = $mahasiswa->pengajuanRekognisi
            ->filter(fn($item) => strtolower($item->status) === 'disetujui')
            ->sum(fn($item) => $item->matkulRekognisi->sks ?? $item->sks ?? 0);

        return view('dosen.rekognisi.show', compact('dosen', 'mahasiswa', 'totalSksDisetujui'));
    }

    /**
     * 3. Simpan perubahan batas maksimal SKS rekognisi mahasiswa
     */
    public function updateBatasSks(Request $request, $mahasiswa_id)
    {
        // Mendukung nama input 'maksimal_sks' maupun 'max_sks_rekognisi'
        $batasBaru = $request->input('maksimal_sks') ?? $request->input('max_sks_rekognisi');

        $request->merge(['maksimal_sks' => $batasBaru]);
        $request->validate([
            'maksimal_sks' => 'required|integer|min:1|max:24',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($mahasiswa_id);
        $mahasiswa->update([
            'max_sks_rekognisi' => $request->maksimal_sks,
        ]);

        return redirect()->back()->with('success', 'Batas maksimal total SKS rekognisi berhasil diperbarui menjadi ' . $request->maksimal_sks . ' SKS.');
    }

    /**
     * 4. Verifikasi / Menyetujui mata kuliah rekognisi mahasiswa (sesuai route dosen.rekognisi.update)
     */
    public function update(Request $request, $id)
    {
        $pengajuan = PengajuanRekognisi::with(['mahasiswa', 'matkulRekognisi'])->findOrFail($id);
        $mahasiswa = $pengajuan->mahasiswa;
        $maksimalSks = $mahasiswa->max_sks_rekognisi ?? 20;

        // Ambil nilai SKS dari input form jika ada, atau dari master mata kuliah
        $sksDitetapkan = $request->input('sks', $pengajuan->matkulRekognisi->sks ?? 0);
        $status = $request->input('status', 'Disetujui');

        if (strtolower($status) === 'disetujui') {
            $request->merge(['sks' => $sksDitetapkan]);
            $request->validate([
                'sks' => 'required|integer|min:1|max:6',
            ]);

            $totalSksDisetujui = PengajuanRekognisi::where('mahasiswa_id', $mahasiswa->id)
                ->where('status', 'Disetujui')
                ->where('id', '!=', $id)
                ->with('matkulRekognisi')
                ->get()
                ->sum(fn($item) => $item->matkulRekognisi->sks ?? $item->sks ?? 0);

            if (($totalSksDisetujui + $sksDitetapkan) > $maksimalSks) {
                return redirect()->back()->with('error', "Batas maksimal SKS rekognisi untuk mahasiswa ini adalah {$maksimalSks} SKS. Saat ini sudah disetujui {$totalSksDisetujui} SKS.");
            }
        }

        $pengajuan->update([
            'sks'    => $sksDitetapkan,
            'status' => $status,
        ]);

        return redirect()->back()->with('success', 'Status dan jumlah SKS rekognisi berhasil diperbarui.');
    }
}