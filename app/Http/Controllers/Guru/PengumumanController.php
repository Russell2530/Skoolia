<?php
namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index()
    {
        // Semua pengumuman yang relevan untuk guru ini (buatan sendiri + semua kelas yang dia ajar)
        $kelasDiajar = Jadwal::where('guru_id', Auth::id())->distinct()->pluck('kelas');

        $pengumuman = Pengumuman::with('guru')
            ->where(function($q) use ($kelasDiajar) {
                $q->where('guru_id', Auth::id())
                  ->orWhere('target_kelas', 'semua')
                  ->orWhereIn('target_kelas', $kelasDiajar);
            })
            ->latest()
            ->get();

        return view('guru.pengumuman.index', compact('pengumuman'));
    }

    public function create()
    {
        $kelasList = Jadwal::where('guru_id', Auth::id())->distinct()->pluck('kelas');
        return view('guru.pengumuman.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'        => ['required', 'string', 'max:200'],
            'isi'          => ['required', 'string'],
            'target_kelas' => ['required', 'string'],
            'prioritas'    => ['required', 'in:normal,penting,mendesak'],
        ]);

        Pengumuman::create([
            'guru_id'      => Auth::id(),
            'judul'        => $request->judul,
            'isi'          => $request->isi,
            'target_kelas' => $request->target_kelas,
            'prioritas'    => $request->prioritas,
            'published_at' => now(),
        ]);

        return redirect()->route('guru.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        abort_if($pengumuman->guru_id !== Auth::id(), 403);
        $kelasList = Jadwal::where('guru_id', Auth::id())->distinct()->pluck('kelas');
        return view('guru.pengumuman.edit', compact('pengumuman', 'kelasList'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        abort_if($pengumuman->guru_id !== Auth::id(), 403);

        $request->validate([
            'judul'        => ['required', 'string', 'max:200'],
            'isi'          => ['required', 'string'],
            'target_kelas' => ['required', 'string'],
            'prioritas'    => ['required', 'in:normal,penting,mendesak'],
        ]);

        $pengumuman->update($request->only('judul', 'isi', 'target_kelas', 'prioritas'));

        return redirect()->route('guru.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        abort_if($pengumuman->guru_id !== Auth::id(), 403);
        $pengumuman->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
