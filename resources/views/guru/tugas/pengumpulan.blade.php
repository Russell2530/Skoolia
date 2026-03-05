@extends('layouts.dashboard')
@section('title','Pengumpulan Tugas — Skoolia')
@section('page-title','Pengumpulan Tugas')
@section('page-subtitle', $tuga->judul)

@section('content')

<div style="background:rgba(77,184,232,.07);border:1px solid rgba(77,184,232,.15);border-radius:12px;padding:16px 20px;display:flex;align-items:center;gap:16px;margin-bottom:20px">
    <div style="flex:1">
        <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">{{ $tuga->judul }}</div>
        <div style="font-size:.8rem;color:rgba(255,255,255,.5)">{{ $tuga->mata_pelajaran }} · Kelas {{ $tuga->kelas }} · Deadline: {{ $tuga->deadline->format('d M Y') }}</div>
    </div>
    <a href="{{ route('guru.tugas.index') }}" style="font-size:.8rem;padding:7px 16px;border-radius:8px;background:rgba(255,255,255,.08);color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.1);text-decoration:none;white-space:nowrap">← Kembali</a>
</div>

<div style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);border-radius:16px;overflow:hidden">
    <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,.07)">
        <span style="font-family:Sora,sans-serif;font-weight:700">Daftar Pengumpulan ({{ $tuga->pengumpulan->count() }})</span>
    </div>

    @forelse($tuga->pengumpulan as $p)
    <div style="border-bottom:1px solid rgba(255,255,255,.05);padding:20px 24px">
        <div style="display:flex;align-items:flex-start;gap:14px">
            <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#7ED321,#4DB8E8);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;flex-shrink:0">
                {{ strtoupper(substr($p->siswa->name ?? '?', 0, 1)) }}
            </div>
            <div style="flex:1">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;flex-wrap:wrap">
                    <span style="font-weight:600;font-size:.9rem">{{ $p->siswa->name ?? '—' }}</span>
                    @if($p->status === 'dinilai')
                        <span style="background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.2);color:#7ED321;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">DINILAI</span>
                    @else
                        <span style="background:rgba(77,184,232,.1);border:1px solid rgba(77,184,232,.2);color:#4DB8E8;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">DIKUMPULKAN</span>
                    @endif
                    <span style="font-size:.75rem;color:rgba(255,255,255,.3)">{{ $p->dikumpulkan_at?->format('d M Y, H:i') }}</span>
                </div>

                @if($p->catatan)
                <div style="font-size:.85rem;color:rgba(255,255,255,.55);padding:10px 14px;background:rgba(255,255,255,.04);border-radius:8px;border:1px solid rgba(255,255,255,.07);margin-bottom:12px">
                    {{ $p->catatan }}
                </div>
                @endif

                {{-- Preview file/foto --}}
                @if($p->file_path)
                <div style="margin-bottom:12px">
                    @php $ext = strtolower(pathinfo($p->file_path, PATHINFO_EXTENSION)); @endphp
                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                    <img src="{{ asset('storage/'.$p->file_path) }}" alt="File jawaban"
                         style="max-width:300px;max-height:200px;border-radius:10px;border:1px solid rgba(255,255,255,.1);object-fit:contain;background:rgba(0,0,0,.3);display:block;margin-bottom:6px">
                    @else
                    <a href="{{ asset('storage/'.$p->file_path) }}" target="_blank"
                       style="display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:8px;background:rgba(77,184,232,.1);border:1px solid rgba(77,184,232,.2);color:#4DB8E8;text-decoration:none;font-size:.82rem;margin-bottom:12px">
                        📎 Lihat File Jawaban
                    </a>
                    @endif
                </div>
                @endif

                <form action="{{ route('guru.tugas.nilai', $p) }}" method="POST" style="display:flex;align-items:flex-end;gap:10px;flex-wrap:wrap">
                    @csrf @method('PATCH')
                    <div>
                        <label style="display:block;font-size:.7rem;color:rgba(255,255,255,.35);margin-bottom:4px">Nilai (0–100)</label>
                        <input type="number" name="nilai" value="{{ $p->nilai }}" min="0" max="100" placeholder="—"
                               style="width:80px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:8px;padding:7px 12px;color:white;font-size:.9rem;font-weight:700;outline:none;text-align:center">
                    </div>
                    <div style="flex:1;min-width:180px">
                        <label style="display:block;font-size:.7rem;color:rgba(255,255,255,.35);margin-bottom:4px">Feedback (opsional)</label>
                        <input type="text" name="feedback" value="{{ $p->feedback }}" placeholder="Komentar untuk siswa..."
                               style="width:100%;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:8px;padding:7px 12px;color:white;font-size:.85rem;outline:none;box-sizing:border-box">
                    </div>
                    <button type="submit" style="background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;font-weight:700;font-size:.82rem;padding:8px 18px;border-radius:8px;border:none;cursor:pointer;white-space:nowrap">
                        {{ $p->status === 'dinilai' ? 'Update Nilai' : 'Beri Nilai' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="padding:48px;text-align:center;color:rgba(255,255,255,.25);font-size:.9rem">
        Belum ada siswa yang mengumpulkan.
    </div>
    @endforelse
</div>

@endsection