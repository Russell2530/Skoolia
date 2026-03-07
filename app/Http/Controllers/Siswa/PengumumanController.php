<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index()
    {
        $siswa = Auth::user();

        $pengumuman = Pengumuman::with('guru')
            ->where(function($q) use ($siswa) {
                $q->where('target_kelas', 'semua')
                  ->orWhere('target_kelas', $siswa->kelas);
            })
            ->latest()
            ->get();

        return view('siswa.pengumuman.index', compact('pengumuman'));
    }
}
