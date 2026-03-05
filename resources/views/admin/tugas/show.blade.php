@extends('layouts.dashboard')
@section('title','Detail Tugas — Skoolia')
@section('page-title','Detail Tugas')
@section('page-subtitle','Pantau pengumpulan siswa')

@section('content')
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

    {{-- Kiri --}}
    <div>
        {{-- Info tugas --}}
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px;margin-bottom:20px">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:18px">
                <div>
                    <h2 style="font-family:Sora,sans-serif;font-weight:700;font-size:1.2rem;margin-bottom:6px">{{ $tuga->judul }}</h2>
                    <div style="font-size:.85rem;color:#4DB8E8">{{ $tuga->mata_pelajaran }} — Kelas {{ $tuga->kelas }}</div>
                </div>
                @if($tuga->status === 'aktif')
                    <span style="background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.25);color:#7ED321;padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;white-space:nowrap">Aktif</span>
                @elseif($tuga->status === 'selesai')
                    <span style="background:rgba(77,184,232,.1);border:1px solid rgba(77,184,232,.25);color:#4DB8E8;padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;white-space:nowrap">Selesai</span>
                @else
                    <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.4);padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;white-space:nowrap">Draft</span>
                @endif
            </div>

            @if($tuga->deskripsi)
            <p style="color:rgba(255,255,255,.6);font-size:.875rem;line-height:1.7;padding:14px;background:rgba(255,255,255,.03);border-radius:10px;border:1px solid rgba(255,255,255,.06);margin-bottom:16px">
                {{ $tuga->deskripsi }}
            </p>
            @endif

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">
                <div style="padding:12px;background:rgba(255,255,255,.03);border-radius:10px;border:1px solid rgba(255,255,255,.06)">
                    <div style="font-size:.68rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">Guru</div>
                    <div style="font-size:.875rem;font-weight:600">{{ $tuga->guru->name ?? '-' }}</div>
                </div>
                <div style="padding:12px;background:rgba(255,255,255,.03);border-radius:10px;border:1px solid rgba(255,255,255,.06)">
                    <div style="font-size:.68rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">Deadline</div>
                    <div style="font-size:.875rem;font-weight:600;color:{{ $tuga->isDeadlinePassed() ? '#f87171' : '#7ED321' }}">{{ $tuga->deadline->format('d M Y') }}</div>
                </div>
                <div style="padding:12px;background:rgba(255,255,255,.03);border-radius:10px;border:1px solid rgba(255,255,255,.06)">
                    <div style="font-size:.68rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">Dikumpulkan</div>
                    <div style="font-size:.875rem;font-weight:600;color:#4DB8E8">{{ $tuga->pengumpulan->count() }} siswa</div>
                </div>
            </div>
        </div>

        {{-- Tabel pengumpulan --}}
        <div style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);border-radius:16px;overflow:hidden">
            <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,.07)">
                <span style="font-family:Sora,sans-serif;font-weight:700;font-size:.9rem">Daftar Pengumpulan</span>
            </div>
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="border-bottom:1px solid rgba(255,255,255,.06)">
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em">Siswa</th>
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em">Dikumpulkan</th>
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em">Status</th>
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tuga->pengumpulan as $p)
                    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
                        <td style="padding:12px 20px;font-size:.875rem;font-weight:600">{{ $p->siswa->name ?? '-' }}</td>
                        <td style="padding:12px 20px;font-size:.8rem;color:rgba(255,255,255,.5)">{{ $p->dikumpulkan_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td style="padding:12px 20px">
                            @if($p->status === 'dinilai')
                                <span style="background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.2);color:#7ED321;padding:2px 8px;border-radius:10px;font-size:.7rem">Dinilai</span>
                            @else
                                <span style="background:rgba(77,184,232,.1);border:1px solid rgba(77,184,232,.2);color:#4DB8E8;padding:2px 8px;border-radius:10px;font-size:.7rem">Dikumpulkan</span>
                            @endif
                        </td>
                        <td style="padding:12px 20px;font-size:.875rem;font-weight:700;color:{{ $p->nilai !== null ? '#7ED321' : 'rgba(255,255,255,.25)' }}">
                            {{ $p->nilai ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding:32px;text-align:center;color:rgba(255,255,255,.25);font-size:.875rem">Belum ada yang mengumpulkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sidebar --}}
    <div style="display:flex;flex-direction:column;gap:14px">
        @php
            $totalSiswa   = $siswaDiKelas->count();
            $sudahKumpul  = $tuga->pengumpulan->count();
            $belumKumpul  = max(0, $totalSiswa - $sudahKumpul);
            $sudahDinilai = $tuga->pengumpulan->where('status','dinilai')->count();
            $pct          = $totalSiswa > 0 ? round($sudahKumpul / $totalSiswa * 100) : 0;
        @endphp
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:20px">
            <div style="font-size:.7rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em;margin-bottom:14px">Statistik</div>
            <div style="font-family:Sora,sans-serif;font-weight:800;font-size:2rem;color:#7ED321;margin-bottom:2px">{{ $pct }}%</div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-bottom:12px">Sudah mengumpulkan</div>
            <div style="height:6px;background:rgba(255,255,255,.07);border-radius:100px;overflow:hidden;margin-bottom:16px">
                <div style="height:100%;border-radius:100px;background:linear-gradient(90deg,#4DB8E8,#7ED321);width:{{ $pct }}%"></div>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:rgba(255,255,255,.45)">Total siswa</span><span style="font-weight:600">{{ $totalSiswa }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:rgba(255,255,255,.45)">Sudah kumpul</span><span style="font-weight:600;color:#4DB8E8">{{ $sudahKumpul }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:rgba(255,255,255,.45)">Belum kumpul</span><span style="font-weight:600;color:#f87171">{{ $belumKumpul }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:rgba(255,255,255,.45)">Sudah dinilai</span><span style="font-weight:600;color:#7ED321">{{ $sudahDinilai }}</span></div>
            </div>
        </div>
        <a href="{{ route('admin.tugas.index') }}" style="display:block;text-align:center;padding:11px;border-radius:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);text-decoration:none;font-size:.875rem;font-weight:600">← Kembali</a>
    </div>
</div>
@endsection
