<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    public function index()
    {
        $siswa = Auth::user();

        $tugas = Tugas::where('kelas', $siswa->kelas)
            ->where('status', 'aktif')
            ->with(['pengumpulan' => fn($q) => $q->where('siswa_id', $siswa->id)])
            ->orderBy('deadline')
            ->get();

        return view('siswa.tugas.index', compact('tugas'));
    }

    public function show(Tugas $tuga)
    {
        $siswa       = Auth::user();
        $pengumpulan = PengumpulanTugas::where('tugas_id', $tuga->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        return view('siswa.tugas.show', compact('tuga', 'pengumpulan'));
    }

    public function kumpulkan(Request $request, Tugas $tuga)
    {
        $request->validate([
            'catatan' => ['nullable', 'string'],
            'file'    => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx', 'max:5120'],
        ]);

        $data = [
            'catatan'        => $request->catatan,
            'status'         => 'dikumpulkan',
            'dikumpulkan_at' => now(),
        ];

        // Handle file upload
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            $existing = PengumpulanTugas::where('tugas_id', $tuga->id)
                ->where('siswa_id', Auth::id())->first();
            if ($existing && $existing->file_path) {
                Storage::disk('public')->delete($existing->file_path);
            }

            $path = $request->file('file')->store(
                'pengumpulan/' . $tuga->id,
                'public'
            );
            $data['file_path'] = $path;
        }

        PengumpulanTugas::updateOrCreate(
            ['tugas_id' => $tuga->id, 'siswa_id' => Auth::id()],
            $data
        );

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }
}
