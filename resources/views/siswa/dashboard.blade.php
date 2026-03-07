@extends('layouts.dashboard')
@section('title','Dashboard Siswa — Skoolia')
@section('page-title','Dashboard Siswa')
@section('page-subtitle','Halo, ' . auth()->user()->name . '! Semangat belajar hari ini.')

@section('content')

@push('styles')
<style>
@media(max-width:1024px){
    .rg-stat{grid-template-columns:repeat(2,1fr)!important}
    .rg-main{grid-template-columns:1fr!important}
    .rg-half{grid-template-columns:1fr!important}
}
@media(max-width:768px){
    .rg-stat{grid-template-columns:1fr 1fr!important;gap:10px!important}
    .rg-main{grid-template-columns:1fr!important;gap:12px!important}
    .rg-half{grid-template-columns:1fr!important;gap:12px!important}
    .hide-mobile{display:none!important}
    .card{border-radius:10px}
}
@media(max-width:480px){
    .rg-stat{grid-template-columns:1fr!important}
}
</style>
@endpush


{{-- INFO SISWA --}}
<div class="card" style="padding:20px;margin-bottom:24px;display:flex;align-items:center;gap:20px">
    <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#059669,#0D9488);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700;flex-shrink:0">
        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
    </div>
    <div style="flex:1">
        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1.1rem">{{ auth()->user()->name }}</div>
        <div style="font-size:.85rem;color:#64748B;margin-top:3px">
            @if(auth()->user()->kelas) Kelas {{ auth()->user()->kelas }} @endif
        </div>
    </div>
    <div style="display:flex;gap:12px">
        <div style="text-align:center;padding:12px 20px;border-radius:12px;background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.2)">
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.5rem;color:#D97706">{{ $totalBelumDikerjakan }}</div>
            <div style="font-size:.72rem;color:#64748B;margin-top:2px">Belum Dikerjakan</div>
        </div>
        <div style="text-align:center;padding:12px 20px;border-radius:12px;background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.2)">
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.5rem;color:#059669">{{ $totalSudahDikumpulkan }}</div>
            <div style="font-size:.72rem;color:#64748B;margin-top:2px">Sudah Dikumpulkan</div>
        </div>
    </div>
</div>

{{-- ROW: Jadwal + Tugas Belum Dikerjakan --}}
<div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">

{{-- Jadwal Hari Ini --}}
<div class="card" style="padding:24px">
    <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">Jadwal Pelajaran Hari Ini</div>
    <div style="font-size:.75rem;color:#64748B;margin-bottom:16px">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>

    @forelse($jadwalHariIni as $j)
    @php
        $mulai   = \Carbon\Carbon::parse($j->jam_mulai);
        $selesai = \Carbon\Carbon::parse($j->jam_selesai);
        $aktif   = now()->between($mulai, $selesai);
    @endphp
    <div style="display:flex;gap:12px;align-items:start;padding:12px 0;border-bottom:1px solid #F1F5F9">
        <div style="flex-shrink:0;text-align:center;min-width:44px">
            @if($aktif)<div style="font-size:.72rem;font-weight:700;color:#059669">@else<div style="font-size:.72rem;font-weight:700;color:#0D9488">@endif{{ substr($j->jam_mulai,0,5) }}</div>
            <div style="font-size:.65rem;color:#94A3B8">|</div>
            <div style="font-size:.72rem;color:#64748B">{{ substr($j->jam_selesai,0,5) }}</div>
        </div>
        @if($aktif)<div style="width:2px;min-height:44px;border-radius:4px;background:linear-gradient(180deg,#059669,#0D9488);flex-shrink:0">@else<div style="width:2px;min-height:44px;border-radius:4px;background:linear-gradient(180deg,#0D9488,#059669);flex-shrink:0">@endif</div>
        <div style="flex:1">
            <div style="font-size:.9rem;font-weight:600">{{ $j->nama_pelajaran }}</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:3px">
                {{ $j->guru->name ?? (str_contains("siswa/dashboard.blade.php", "guru") ? "Guru" : "-") }}@if($j->ruang) &middot; <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg> {{ $j->ruang }}@endif
            </div>
            @if($aktif)
            <span style="display:inline-block;margin-top:4px;font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:10px;background:rgba(5,150,105,.15);color:#059669;border:1px solid rgba(5,150,105,.3)"><svg width="8" height="8" viewBox="0 0 24 24" fill="#059669" stroke="none" style="display:inline;margin-right:3px"><circle cx="12" cy="12" r="10"/></svg>Berlangsung</span>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:#94A3B8">
        <div style="margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></div>
        <div style="font-size:.875rem">Tidak ada jadwal hari ini</div>
        <div style="font-size:.75rem;margin-top:4px;color:#CBD5E1">Selamat bersantai!</div>
    </div>
    @endforelse
</div>

{{-- Tugas Belum Dikerjakan --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem">Belum Dikerjakan</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">Segera selesaikan!</div>
        </div>
        @if($totalBelumDikerjakan > 0)
        <span style="font-size:.75rem;font-weight:700;padding:4px 10px;border-radius:20px;background:rgba(245,158,11,.15);color:#D97706;border:1px solid rgba(245,158,11,.3)">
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
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #F1F5F9">
        <div style="width:36px;height:36px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:1rem;
            {{ $isPast ? 'background:rgba(239,68,68,.12)' : ($isUrgent ? 'background:rgba(245,158,11,.12)' : 'background:rgba(13,148,136,.12)') }}">
            {{ $isPast ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>️' : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>' }}
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $t->judul }}</div>
            <div style="font-size:.72rem;margin-top:2px;{{ $isPast ? 'color:#EF4444' : ($isUrgent ? 'color:#D97706' : 'color:#64748B') }}">
                {{ $isPast ? 'Terlambat' : ($daysLeft === 0 ? 'Hari ini!' : $daysLeft.' hari lagi') }}
                · {{ $t->mata_pelajaran }}
            </div>
        </div>
        <a href="{{ route('siswa.tugas.show', $t) }}" style="font-size:.75rem;padding:5px 10px;border-radius:7px;text-decoration:none;flex-shrink:0;white-space:nowrap;
            {{ $isPast ? 'background:rgba(239,68,68,.12);color:#EF4444;border:1px solid rgba(239,68,68,.2)' : 'background:rgba(13,148,136,.12);color:#0D9488;border:1px solid rgba(13,148,136,.2)' }}">
            Kerjakan →
        </a>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:#94A3B8">
        <div style="font-size:2.5rem;margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="m3 3 7.07 16.97 2.51-7.39 7.39-2.51L3 3z"/>"/></svg></div>
        <div style="font-size:.875rem">Semua tugas sudah dikerjakan!</div>
    </div>
    @endforelse
</div>
</div>

{{-- Riwayat Pengumpulan --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem">Riwayat Pengumpulan</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">Tugas yang sudah dikumpulkan</div>
        </div>
        <a href="{{ route('siswa.tugas.index') }}" style="font-size:.75rem;color:#0D9488">Lihat semua →</a>
    </div>

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
                @foreach(['Judul Tugas','Mata Pelajaran','Dikumpulkan','Nilai','Status'] as $h)
                <th style="padding:10px 14px;text-align:left;font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;white-space:nowrap">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($tugasSudahDikumpulkan as $p)
            <tr style="border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s"
                onmouseover="this.style.background='#F8FAFB'" onmouseout="this.style.background='transparent'">
                <td style="padding:12px 14px">
                    <div style="font-size:.875rem;font-weight:600">{{ $p->tugas->judul ?? '—' }}</div>
                </td>
                <td style="padding:12px 14px;font-size:.875rem;color:#475569">{{ $p->tugas->mata_pelajaran ?? '—' }}</td>
                <td style="padding:12px 14px;font-size:.85rem;color:#64748B">
                    {{ $p->dikumpulkan_at?->format('d M Y, H:i') ?? '-' }}
                </td>
                <td style="padding:12px 14px">
                    @if($p->nilai !== null)
                    <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem;color:{{ $p->nilai >= 80 ? '#059669' : ($p->nilai >= 60 ? '#F59E0B' : '#EF4444') }}">
                        {{ $p->nilai }}
                    </span>
                    @else
                    <span style="font-size:.8rem;color:#94A3B8">Belum dinilai</span>
                    @endif
                </td>
                <td style="padding:12px 14px">
                    @if($p->status === 'dinilai')
                    <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(5,150,105,.12);color:#059669;border:1px solid rgba(5,150,105,.25)">Dinilai</span>
                    @else
                    <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(13,148,136,.12);color:#0D9488;border:1px solid rgba(13,148,136,.25)">Dikumpulkan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:40px;text-align:center;color:#94A3B8">
                    <div style="font-size:2rem;margin-bottom:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg></div>
                    <div style="font-size:.875rem">Belum ada tugas yang dikumpulkan</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
