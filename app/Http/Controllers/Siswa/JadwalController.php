<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $siswa    = Auth::user();
        $hariList = Jadwal::hariList();

        $jadwalQuery = Jadwal::with('guru')
            ->where('kelas', $siswa->kelas)
            ->orderBy('jam_mulai')
            ->get()
            ->sortBy(fn($j) => array_search($j->hari, $hariList));

        // Susun ke grid per hari
        $grid = collect($hariList)->mapWithKeys(fn($h) => [
            $h => $jadwalQuery->where('hari', $h)->values()
        ]);

        $totalJam = $jadwalQuery->count();

        return view('siswa.jadwal.index', compact('grid', 'hariList', 'totalJam', 'siswa'));
    }
}