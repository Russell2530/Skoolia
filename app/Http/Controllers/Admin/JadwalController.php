<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $hariList  = Jadwal::hariList();
        $kelasList = Jadwal::distinct()->orderBy('kelas')->pluck('kelas');
        $guruList  = User::where('role','guru')->orderBy('name')->get();

        $filterKelas = $request->kelas;
        $filterGuru  = $request->guru_id;

        $jadwalQuery = Jadwal::with('guru')
            ->when($filterKelas, fn($q) => $q->where('kelas', $filterKelas))
            ->when($filterGuru,  fn($q) => $q->where('guru_id', $filterGuru))
            ->orderBy('jam_mulai')
            ->get()
            ->sortBy(fn($j) => array_search($j->hari, $hariList));

        // Susun ke grid: ['Senin' => [jadwal,...], 'Selasa' => [...], ...]
        $grid = collect($hariList)->mapWithKeys(fn($h) => [
            $h => $jadwalQuery->where('hari', $h)->values()
        ]);

        return view('admin.jadwal.index', compact(
            'grid','hariList','kelasList','guruList','filterKelas','filterGuru'
        ));
    }

    public function create()
    {
        $guruList  = User::where('role','guru')->orderBy('name')->get();
        $hariList  = Jadwal::hariList();
        $kelasList = Jadwal::distinct()->orderBy('kelas')->pluck('kelas');
        return view('admin.jadwal.create', compact('guruList','hariList','kelasList'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'guru_id'       => ['required','exists:users,id'],
            'nama_pelajaran'=> ['required','string','max:100'],
            'kelas'         => ['required','string','max:20'],
            'hari'          => ['required','in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai'     => ['required','date_format:H:i'],
            'jam_selesai'   => ['required','date_format:H:i','after:jam_mulai'],
            'ruang'         => ['nullable','string','max:20'],
        ]);

        // Cek konflik jadwal guru
        $konflik = Jadwal::where('guru_id', $v['guru_id'])
            ->where('hari', $v['hari'])
            ->where(fn($q) => $q
                ->whereBetween('jam_mulai',  [$v['jam_mulai'], $v['jam_selesai']])
                ->orWhereBetween('jam_selesai', [$v['jam_mulai'], $v['jam_selesai']])
            )->exists();

        if ($konflik) {
            return back()->withErrors(['jam_mulai' => 'Guru sudah memiliki jadwal di waktu tersebut.'])->withInput();
        }

        Jadwal::create($v);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $guruList  = User::where('role','guru')->orderBy('name')->get();
        $hariList  = Jadwal::hariList();
        $kelasList = Jadwal::distinct()->orderBy('kelas')->pluck('kelas');
        return view('admin.jadwal.edit', compact('jadwal','guruList','hariList','kelasList'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $v = $request->validate([
            'guru_id'       => ['required','exists:users,id'],
            'nama_pelajaran'=> ['required','string','max:100'],
            'kelas'         => ['required','string','max:20'],
            'hari'          => ['required','in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai'     => ['required','date_format:H:i'],
            'jam_selesai'   => ['required','date_format:H:i','after:jam_mulai'],
            'ruang'         => ['nullable','string','max:20'],
        ]);

        $konflik = Jadwal::where('guru_id', $v['guru_id'])
            ->where('hari', $v['hari'])
            ->where('id', '!=', $jadwal->id)
            ->where(fn($q) => $q
                ->whereBetween('jam_mulai',  [$v['jam_mulai'], $v['jam_selesai']])
                ->orWhereBetween('jam_selesai', [$v['jam_mulai'], $v['jam_selesai']])
            )->exists();

        if ($konflik) {
            return back()->withErrors(['jam_mulai' => 'Guru sudah memiliki jadwal di waktu tersebut.'])->withInput();
        }

        $jadwal->update($v);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}