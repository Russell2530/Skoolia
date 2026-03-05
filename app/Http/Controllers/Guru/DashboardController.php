<?php
namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guru    = Auth::user();
        $hariIni = now()->locale('id')->isoFormat('dddd');

        $totalTugas        = Tugas::where('guru_id', $guru->id)->count();
        $totalBelumDinilai = PengumpulanTugas::whereHas('tugas', fn($q) => $q->where('guru_id', $guru->id))
                                ->where('status', 'dikumpulkan')->count();
        $totalSudahDinilai = PengumpulanTugas::whereHas('tugas', fn($q) => $q->where('guru_id', $guru->id))
                                ->where('status', 'dinilai')->count();

        // Jadwal hari ini
        $jadwalHariIni = Jadwal::where('guru_id', $guru->id)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        // Tugas yang ada pengumpulan belum dinilai
        $tugasBelumDinilai = Tugas::where('guru_id', $guru->id)
            ->whereHas('pengumpulan', fn($q) => $q->where('status', 'dikumpulkan'))
            ->withCount(['pengumpulan' => fn($q) => $q->where('status', 'dikumpulkan')])
            ->latest()
            ->take(5)
            ->get();

        // Semua tugas untuk tabel
        $daftarTugas = Tugas::where('guru_id', $guru->id)
            ->withCount('pengumpulan')
            ->latest()
            ->take(10)
            ->get();

        return view('guru.dashboard', compact(
            'totalTugas', 'totalBelumDinilai', 'totalSudahDinilai',
            'jadwalHariIni', 'tugasBelumDinilai', 'daftarTugas'
        ));
    }
}
