<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Jadwal;
use App\Models\Tugas;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGuru   = User::where('role', 'guru')->count();
        $totalSiswa  = User::where('role', 'siswa')->count();
        $totalJadwal = Jadwal::where('is_active', true)->count();
        $totalTugas  = Tugas::where('status', 'aktif')->count();

        // Jadwal hari ini
        $hariIni = now()->locale('id')->isoFormat('dddd');
        $jadwalHariIni = Jadwal::with('guru')
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        // Tugas terbaru
        $tugasTerbaru = Tugas::with('guru')
            ->withCount('pengumpulan')
            ->latest()
            ->take(5)
            ->get();

        // User terbaru
        $userTerbaru = User::latest()->take(5)->get();

        // Chart 7 hari terakhir
        $chartLabels = $chartMasuk = $chartSelesai = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[]  = $date->format('d M');
            $chartMasuk[]   = Tugas::whereDate('created_at', $date)->count();
            $chartSelesai[] = Tugas::whereDate('updated_at', $date)->where('status', 'selesai')->count();
        }

        return view('admin.dashboard', compact(
            'totalGuru', 'totalSiswa', 'totalJadwal', 'totalTugas',
            'jadwalHariIni', 'tugasTerbaru', 'userTerbaru',
            'chartLabels', 'chartMasuk', 'chartSelesai'
        ));
    }
}
