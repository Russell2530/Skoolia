<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $kelasList    = Tugas::distinct()->orderBy('kelas')->pluck('kelas');
        $guruList     = User::where('role', 'guru')->orderBy('name')->get();
        $filterKelas  = $request->kelas;
        $filterGuru   = $request->guru_id;
        $filterStatus = $request->status;

        $tugas = Tugas::with('guru')
            ->when($filterKelas,  fn($q) => $q->where('kelas', $filterKelas))
            ->when($filterGuru,   fn($q) => $q->where('guru_id', $filterGuru))
            ->when($filterStatus, fn($q) => $q->where('status', $filterStatus))
            ->orderByDesc('deadline')
            ->paginate(15);

        return view('admin.tugas.index', compact(
            'tugas', 'kelasList', 'guruList',
            'filterKelas', 'filterGuru', 'filterStatus'
        ));
    }

    public function show(Tugas $tuga)
    {
        $tuga->load(['guru', 'pengumpulan.siswa']);
        $siswaDiKelas = User::where('role', 'siswa')
            ->where('kelas', $tuga->kelas)
            ->get();
        return view('admin.tugas.show', compact('tuga', 'siswaDiKelas'));
    }

    public function destroy(Tugas $tuga)
    {
        $tuga->delete();
        return back()->with('success', 'Tugas berhasil dihapus.');
    }
}
