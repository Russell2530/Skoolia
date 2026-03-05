@extends('layouts.dashboard')
@section('title','Dashboard Siswa — Skoolia')
@section('page-title','Dashboard Siswa')
@section('page-subtitle','Halo, ' . auth()->user()->name . '! Semangat belajar hari ini.')

@section('content')

{{-- INFO SISWA --}}
<div class="card" style="padding:20px;margin-bottom:24px;display:flex;align-items:center;gap:20px">
    <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#7ED321,#4DB8E8);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700;flex-shrink:0">
        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
    </div>
    <div style="flex:1">
        <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1.1rem">{{ auth()->user()->name }}</div>
        <div style="font-size:.85rem;color:rgba(255,255,255,.5);margin-top:3px">
            @if(auth()->user()->kelas) Kelas {{ auth()->user()->kelas }} @endif
        </div>
    </div>
    <div style="display:flex;gap:12px">
        <div style="text-align:center;padding:12px 20px;border-radius:12px;background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.2)">
            <div style="font-family:Sora,sans-serif;font-weight:800;font-size:1.5rem;color:#F59E0B">{{ $totalBelumDikerjakan }}</div>
            <div style="font-size:.72rem;color:rgba(255,255,255,.5);margin-top:2px">Belum Dikerjakan</div>
        </div>
        <div style="text-align:center;padding:12px 20px;border-radius:12px;background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.2)">
            <div style="font-family:Sora,sans-serif;font-weight:800;font-size:1.5rem;color:#7ED321">{{ $totalSudahDikumpulkan }}</div>
            <div style="font-size:.72rem;color:rgba(255,255,255,.5);margin-top:2px">Sudah Dikumpulkan</div>
        </div>
    </div>
</div>

{{-- ROW: Jadwal + Tugas Belum Dikerjakan --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">

{{-- Jadwal Hari Ini --}}
<div class="card" style="padding:24px">
    <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">Jadwal Pelajaran Hari Ini</div>
    <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-bottom:16px">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>

    @forelse($jadwalHariIni as $j)
    @php
        $mulai   = \Carbon\Carbon::parse($j->jam_mulai);
        $selesai = \Carbon\Carbon::parse($j->jam_selesai);
        $aktif   = now()->between($mulai, $selesai);
    @endphp
    <div style="display:flex;gap:12px;align-items:start;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.05)">
        <div style="flex-shrink:0;text-align:center;min-width:44px">
            <div style="font-size:.72rem;font-weight:700;color:{{ $aktif ? '#7ED321' : '#4DB8E8' }}">{{ substr($j->jam_mulai,0,5) }}</div>
            <div style="font-size:.65rem;color:rgba(255,255,255,.3)">|</div>
            <div style="font-size:.72rem;color:rgba(255,255,255,.4)">{{ substr($j->jam_selesai,0,5) }}</div>
        </div>
        <div style="width:2px;min-height:44px;border-radius:4px;background:{{ $aktif ? 'linear-gradient(180deg,#7ED321,#4DB8E8)' : 'linear-gradient(180deg,#4DB8E8,#7ED321)' }};flex-shrink:0"></div>
        <div style="flex:1">
            <div style="font-size:.9rem;font-weight:600">{{ $j->nama_pelajaran }}</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:3px">
                {{ $j->guru->name ?? 'Guru' }}{{ $j->ruang ? ' · 🏫 '.$j->ruang : '' }}
            </div>
            @if($aktif)
            <span style="display:inline-block;margin-top:4px;font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:10px;background:rgba(126,211,33,.15);color:#7ED321;border:1px solid rgba(126,211,33,.3)">🟢 Berlangsung</span>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,.3)">
        <div style="font-size:2.5rem;margin-bottom:8px">📅</div>
        <div style="font-size:.875rem">Tidak ada jadwal hari ini</div>
        <div style="font-size:.75rem;margin-top:4px;color:rgba(255,255,255,.2)">Selamat bersantai!</div>
    </div>
    @endforelse
</div>

{{-- Tugas Belum Dikerjakan --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <div>
            <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem">Belum Dikerjakan</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">Segera selesaikan!</div>
        </div>
        @if($totalBelumDikerjakan > 0)
        <span style="font-size:.75rem;font-weight:700;padding:4px 10px;border-radius:20px;background:rgba(245,158,11,.15);color:#F59E0B;border:1px solid rgba(245,158,11,.3)">
            {{ $totalBelumDikerjakan }} tugas
        </span>
        @endif
    </div>

    @forelse($tugasBelumDikerjakan as $t)
    @php
        $dl       = $t->deadline;
        $daysLeft = (int) now()->startOfDay()->diffInDays($dl->startOfDay(), false);
        $isPast   = $dl->isPast();
        $isUrgent = !$isPast && $daysLeft <= 2;
    @endphp
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.05)">
        <div style="width:36px;height:36px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:1rem;
            {{ $isPast ? 'background:rgba(239,68,68,.12)' : ($isUrgent ? 'background:rgba(245,158,11,.12)' : 'background:rgba(77,184,232,.12)') }}">
            {{ $isPast ? '⚠️' : '📚' }}
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $t->judul }}</div>
            <div style="font-size:.72rem;margin-top:2px;{{ $isPast ? 'color:#f87171' : ($isUrgent ? 'color:#F59E0B' : 'color:rgba(255,255,255,.4)') }}">
                {{ $isPast ? 'Terlambat' : ($daysLeft === 0 ? 'Hari ini!' : $daysLeft.' hari lagi') }}
                · {{ $t->mata_pelajaran }}
            </div>
        </div>
        <a href="{{ route('siswa.tugas.show', $t) }}" style="font-size:.75rem;padding:5px 10px;border-radius:7px;text-decoration:none;flex-shrink:0;white-space:nowrap;
            {{ $isPast ? 'background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.2)' : 'background:rgba(77,184,232,.12);color:#4DB8E8;border:1px solid rgba(77,184,232,.2)' }}">
            Kerjakan →
        </a>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,.3)">
        <div style="font-size:2.5rem;margin-bottom:8px">🎉</div>
        <div style="font-size:.875rem">Semua tugas sudah dikerjakan!</div>
    </div>
    @endforelse
</div>
</div>

{{-- Riwayat Pengumpulan --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div>
            <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem">Riwayat Pengumpulan</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">Tugas yang sudah dikumpulkan</div>
        </div>
        <a href="{{ route('siswa.tugas.index') }}" style="font-size:.75rem;color:#4DB8E8">Lihat semua →</a>
    </div>

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
                @foreach(['Judul Tugas','Mata Pelajaran','Dikumpulkan','Nilai','Status'] as $h)
                <th style="padding:10px 14px;text-align:left;font-size:.7rem;font-weight:700;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em;white-space:nowrap">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($tugasSudahDikumpulkan as $p)
            <tr style="border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s"
                onmouseover="this.style.background='rgba(255,255,255,.03)'" onmouseout="this.style.background='transparent'">
                <td style="padding:12px 14px">
                    <div style="font-size:.875rem;font-weight:600">{{ $p->tugas->judul ?? '—' }}</div>
                </td>
                <td style="padding:12px 14px;font-size:.875rem;color:rgba(255,255,255,.6)">{{ $p->tugas->mata_pelajaran ?? '—' }}</td>
                <td style="padding:12px 14px;font-size:.85rem;color:rgba(255,255,255,.5)">
                    {{ $p->dikumpulkan_at?->format('d M Y, H:i') ?? '-' }}
                </td>
                <td style="padding:12px 14px">
                    @if($p->nilai !== null)
                    <span style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem;color:{{ $p->nilai >= 80 ? '#7ED321' : ($p->nilai >= 60 ? '#F59E0B' : '#f87171') }}">
                        {{ $p->nilai }}
                    </span>
                    @else
                    <span style="font-size:.8rem;color:rgba(255,255,255,.3)">Belum dinilai</span>
                    @endif
                </td>
                <td style="padding:12px 14px">
                    @if($p->status === 'dinilai')
                    <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(126,211,33,.12);color:#7ED321;border:1px solid rgba(126,211,33,.25)">Dinilai</span>
                    @else
                    <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(77,184,232,.12);color:#4DB8E8;border:1px solid rgba(77,184,232,.25)">Dikumpulkan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:40px;text-align:center;color:rgba(255,255,255,.3)">
                    <div style="font-size:2rem;margin-bottom:8px">📂</div>
                    <div style="font-size:.875rem">Belum ada tugas yang dikumpulkan</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
