<?php
namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function index()
    {
        $tugas = Tugas::where('guru_id', Auth::id())
            ->withCount('pengumpulan')
            ->orderByDesc('deadline')
            ->get();

        return view('guru.tugas.index', compact('tugas'));
    }

    public function create()
    {
        return view('guru.tugas.create');
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'judul'          => ['required', 'string', 'max:200'],
            'deskripsi'      => ['nullable', 'string'],
            'kelas'          => ['required', 'string', 'max:20'],
            'mata_pelajaran' => ['required', 'string', 'max:100'],
            'deadline'       => ['required', 'date', 'after:today'],
            'status'         => ['required', 'in:aktif,draft'],
        ]);

        $v['guru_id'] = Auth::id();
        Tugas::create($v);

        return redirect()->route('guru.tugas.index')
            ->with('success', 'Tugas berhasil dibuat.');
    }

    public function edit(Tugas $tuga)
    {
        abort_if($tuga->guru_id !== Auth::id(), 403);
        return view('guru.tugas.edit', compact('tuga'));
    }

    public function update(Request $request, Tugas $tuga)
    {
        abort_if($tuga->guru_id !== Auth::id(), 403);

        $v = $request->validate([
            'judul'          => ['required', 'string', 'max:200'],
            'deskripsi'      => ['nullable', 'string'],
            'kelas'          => ['required', 'string', 'max:20'],
            'mata_pelajaran' => ['required', 'string', 'max:100'],
            'deadline'       => ['required', 'date'],
            'status'         => ['required', 'in:aktif,selesai,draft'],
        ]);

        $tuga->update($v);

        return redirect()->route('guru.tugas.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $tuga)
    {
        abort_if($tuga->guru_id !== Auth::id(), 403);
        $tuga->delete();
        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function pengumpulan(Tugas $tuga)
    {
        abort_if($tuga->guru_id !== Auth::id(), 403);
        $tuga->load('pengumpulan.siswa');
        return view('guru.tugas.pengumpulan', compact('tuga'));
    }

    public function beriNilai(Request $request, PengumpulanTugas $pengumpulan)
    {
        abort_if($pengumpulan->tugas->guru_id !== Auth::id(), 403);

        $request->validate([
            'nilai'    => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
        ]);

        $pengumpulan->update([
            'nilai'    => $request->nilai,
            'feedback' => $request->feedback,
            'status'   => 'dinilai',
        ]);

        return back()->with('success', 'Nilai berhasil disimpan.');
    }
}
