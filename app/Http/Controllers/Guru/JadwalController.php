<?php
namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $hariList = Jadwal::hariList();

        $jadwalQuery = Jadwal::where('guru_id', Auth::id())
            ->orderBy('jam_mulai')
            ->get()
            ->sortBy(fn($j) => array_search($j->hari, $hariList));

        // Susun ke grid per hari
        $grid = collect($hariList)->mapWithKeys(fn($h) => [
            $h => $jadwalQuery->where('hari', $h)->values()
        ]);

        $totalJam = $jadwalQuery->count();

        return view('guru.jadwal.index', compact('grid', 'hariList', 'totalJam'));
    }
}