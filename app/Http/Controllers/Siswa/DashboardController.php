<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa   = Auth::user();
        $hariIni = now()->locale('id')->isoFormat('dddd');

        // Jadwal hari ini untuk kelas siswa
        $jadwalHariIni = Jadwal::with('guru')
            ->where('kelas', $siswa->kelas)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        // Tugas aktif yang belum dikumpulkan
        $tugasBelumDikerjakan = Tugas::where('kelas', $siswa->kelas)
            ->where('status', 'aktif')
            ->whereDoesntHave('pengumpulan', fn($q) => $q->where('siswa_id', $siswa->id))
            ->orderBy('deadline')
            ->get();

        // Tugas yang sudah dikumpulkan (join ke pengumpulan)
        $tugasSudahDikumpulkan = PengumpulanTugas::with('tugas')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        $totalBelumDikerjakan  = $tugasBelumDikerjakan->count();
        $totalSudahDikumpulkan = $tugasSudahDikumpulkan->count();

        return view('siswa.dashboard', compact(
            'totalBelumDikerjakan', 'totalSudahDikumpulkan',
            'jadwalHariIni', 'tugasBelumDikerjakan', 'tugasSudahDikumpulkan'
        ));
    }
}
