@extends('layouts.dashboard')
@section('title','Jadwal Kelas — Skoolia')
@section('page-title','Jadwal Kelas')
@section('page-subtitle','Jadwal pelajaran kelas {{ $siswa->kelas }}')

@section('content')

{{-- Info bar --}}
<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;flex-wrap:wrap">
    <div style="display:flex;align-items:center;gap:10px;padding:10px 18px;background:rgba(77,184,232,.08);border:1px solid rgba(77,184,232,.15);border-radius:10px">
        <span style="font-size:1.1rem">🏫</span>
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.4)">Kelas</div>
            <div style="font-family:Sora,sans-serif;font-weight:700;color:#4DB8E8">{{ $siswa->kelas ?? '—' }}</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;padding:10px 18px;background:rgba(126,211,33,.08);border:1px solid rgba(126,211,33,.15);border-radius:10px">
        <span style="font-size:1.1rem">📅</span>
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.4)">Total Pelajaran</div>
            <div style="font-family:Sora,sans-serif;font-weight:700;color:#7ED321">{{ $totalJam }} sesi / minggu</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;padding:10px 18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px">
        <span style="font-size:1.1rem">📆</span>
        <div>
            <div style="font-size:.7rem;color:rgba(255,255,255,.4)">Hari Ini</div>
            <div style="font-family:Sora,sans-serif;font-weight:700;color:white">{{ now()->locale('id')->isoFormat('dddd, D MMMM') }}</div>
        </div>
    </div>
</div>

@if($totalJam === 0)
<div style="text-align:center;padding:64px;background:rgba(255,255,255,.03);border:1px dashed rgba(255,255,255,.1);border-radius:16px;color:rgba(255,255,255,.3)">
    <div style="font-size:2.5rem;margin-bottom:12px">📭</div>
    <div style="font-size:.95rem">Belum ada jadwal untuk kelas {{ $siswa->kelas ?? 'kamu' }}.</div>
</div>
@else

{{-- Grid Mingguan --}}
<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px">
    @foreach($hariList as $hari)
    @php $isToday = $hari === now()->locale('id')->isoFormat('dddd'); @endphp
    <div>
        {{-- Header Hari --}}
        <div style="text-align:center;padding:10px;border-radius:10px;margin-bottom:10px;font-family:Sora,sans-serif;font-weight:700;font-size:.85rem;
            {{ $isToday ? 'background:rgba(126,211,33,.15);border:1px solid rgba(126,211,33,.3);color:#7ED321' : 'background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);color:rgba(255,255,255,.7)' }}">
            {{ $hari }}
            @if($isToday)
            <div style="font-size:.65rem;font-weight:400;opacity:.8;margin-top:1px">Hari ini</div>
            @endif
        </div>

        {{-- Slot Jadwal --}}
        <div style="display:flex;flex-direction:column;gap:8px">
            @forelse($grid[$hari] as $j)
            <div style="border-radius:10px;padding:12px;border:1px solid {{ $isToday ? 'rgba(126,211,33,.25)' : 'rgba(77,184,232,.2)' }};background:{{ $isToday ? 'rgba(126,211,33,.07)' : 'rgba(77,184,232,.07)' }};transition:transform .15s"
                 onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:.78rem;font-weight:700;color:{{ $isToday ? '#7ED321' : '#4DB8E8' }};margin-bottom:4px">
                    {{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }}
                </div>
                <div style="font-size:.85rem;font-weight:600;color:white;margin-bottom:3px">{{ $j->nama_pelajaran }}</div>
                <div style="font-size:.72rem;color:rgba(255,255,255,.5)">{{ $j->guru->name ?? '-' }}</div>
                @if($j->ruang)
                <div style="font-size:.7rem;color:rgba(255,255,255,.35);margin-top:3px">🏫 {{ $j->ruang }}</div>
                @endif
            </div>
            @empty
            <div style="border-radius:10px;padding:20px 8px;border:1px dashed rgba(255,255,255,.07);text-align:center;color:rgba(255,255,255,.2);font-size:.75rem">
                Kosong
            </div>
            @endforelse
        </div>
    </div>
    @endforeach
</div>

{{-- Jadwal hari ini detail --}}
@php
    $hariIni       = now()->locale('id')->isoFormat('dddd');
    $jadwalHariIni = $grid[$hariIni] ?? collect();
@endphp

@if($jadwalHariIni->isNotEmpty())
<div style="margin-top:28px">
    <div style="font-family:Sora,sans-serif;font-weight:700;font-size:.95rem;margin-bottom:12px;color:#7ED321">
        📋 Pelajaran Hari Ini
    </div>
    <div style="display:flex;flex-direction:column;gap:8px">
        @foreach($jadwalHariIni as $j)
        @php
            $jamMulai          = \Carbon\Carbon::parse($j->jam_mulai);
            $jamSelesai        = \Carbon\Carbon::parse($j->jam_selesai);
            $sedangBerlangsung = now()->between($jamMulai, $jamSelesai);
            $sudahSelesai      = now()->gt($jamSelesai);
        @endphp
        <div style="display:flex;align-items:center;gap:16px;padding:14px 20px;background:{{ $sedangBerlangsung ? 'rgba(126,211,33,.06)' : 'rgba(255,255,255,.03)' }};border:1px solid {{ $sedangBerlangsung ? 'rgba(126,211,33,.2)' : 'rgba(255,255,255,.07)' }};border-radius:12px;opacity:{{ $sudahSelesai ? '0.6' : '1' }}">
            <div style="text-align:center;padding:8px 14px;background:rgba(77,184,232,.1);border-radius:8px;min-width:90px">
                <div style="font-family:Sora,sans-serif;font-weight:700;font-size:.9rem;color:#4DB8E8">{{ substr($j->jam_mulai,0,5) }}</div>
                <div style="font-size:.68rem;color:rgba(255,255,255,.4)">– {{ substr($j->jam_selesai,0,5) }}</div>
            </div>
            <div style="flex:1">
                <div style="font-weight:600;font-size:.9rem">{{ $j->nama_pelajaran }}</div>
                <div style="font-size:.78rem;color:rgba(255,255,255,.45);margin-top:2px">
                    {{ $j->guru->name ?? '-' }}{{ $j->ruang ? ' · 🏫 '.$j->ruang : '' }}
                </div>
            </div>
            @if($sedangBerlangsung)
            <span style="background:rgba(126,211,33,.2);border:1px solid rgba(126,211,33,.4);color:#7ED321;padding:4px 12px;border-radius:20px;font-size:.72rem;font-weight:700">🟢 Sedang Berlangsung</span>
            @elseif($sudahSelesai)
            <span style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.3);padding:4px 12px;border-radius:20px;font-size:.72rem">Selesai</span>
            @else
            <span style="background:rgba(77,184,232,.1);border:1px solid rgba(77,184,232,.2);color:#4DB8E8;padding:4px 12px;border-radius:20px;font-size:.72rem;font-weight:600">Akan Datang</span>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif

@endif

@endsection
