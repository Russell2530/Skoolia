@extends('layouts.dashboard')
@section('title','Jadwal Kelas — Skoolia')
@section('page-title','Jadwal Kelas')
@section('page-subtitle','Jadwal pelajaran kelas {{ $siswa->kelas }}')

@section('content')

@push('styles')
<style>
@media(max-width:1024px){
    .rg-stat{grid-template-columns:repeat(2,1fr)!important}
    .rg-main{grid-template-columns:1fr!important}
    .rg-half{grid-template-columns:1fr!important}
    .form-grid{grid-template-columns:1fr!important}
}
@media(max-width:768px){
    .rg-stat{grid-template-columns:1fr 1fr!important;gap:10px!important}
    .rg-main{grid-template-columns:1fr!important;gap:12px!important}
    .rg-half{grid-template-columns:1fr!important;gap:12px!important}
    .form-grid{grid-template-columns:1fr!important;gap:12px!important}
    .table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch}
    .hide-mobile{display:none!important}
    .card{border-radius:10px}
    .btn-group{flex-wrap:wrap;gap:8px!important}
}
@media(max-width:480px){
    .rg-stat{grid-template-columns:1fr!important}
}
</style>
@endpush


{{-- Info bar --}}
<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;flex-wrap:wrap">
    <div style="display:flex;align-items:center;gap:10px;padding:10px 18px;background:rgba(13,148,136,.08);border:1px solid rgba(13,148,136,.15);border-radius:10px">
        <span style="font-size:1.1rem"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
        <div>
            <div style="font-size:.7rem;color:#64748B">Kelas</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#0D9488">{{ $siswa->kelas ?? '—' }}</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;padding:10px 18px;background:rgba(5,150,105,.08);border:1px solid rgba(5,150,105,.15);border-radius:10px">
        <span style="font-size:1.1rem"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></span>
        <div>
            <div style="font-size:.7rem;color:#64748B">Total Pelajaran</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#059669">{{ $totalJam }} sesi / minggu</div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;padding:10px 18px;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px">
        <span style="font-size:1.1rem"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></span>
        <div>
            <div style="font-size:.7rem;color:#64748B">Hari Ini</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#1E293B">{{ now()->locale('id')->isoFormat('dddd, D MMMM') }}</div>
        </div>
    </div>
</div>

@if($totalJam === 0)
<div style="text-align:center;padding:64px;background:#F8FAFB;border:1px dashed rgba(255,255,255,.1);border-radius:16px;color:#94A3B8">
    <div style="font-size:2.5rem;margin-bottom:12px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="M22 13V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v12c0 1.1.9 2 2 2h9"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>"/></svg></div>
    <div style="font-size:.95rem">Belum ada jadwal untuk kelas {{ $siswa->kelas ?? 'kamu' }}.</div>
</div>
@else

{{-- Grid Mingguan --}}
<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px">
    @foreach($hariList as $hari)
    @php $isToday = $hari === now()->locale('id')->isoFormat('dddd'); @endphp
    <div>
        {{-- Header Hari --}}
        <div style="text-align:center;padding:10px;border-radius:10px;margin-bottom:10px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.85rem;
            {{ $isToday ? 'background:rgba(5,150,105,.15);border:1px solid rgba(5,150,105,.3);color:#059669' : 'background:#F1F5F9;border:1px solid #E2E8F0;color:#374151' }}">
            {{ $hari }}
            @if($isToday)
            <div style="font-size:.65rem;font-weight:400;opacity:.8;margin-top:1px">Hari ini</div>
            @endif
        </div>

        {{-- Slot Jadwal --}}
        <div style="display:flex;flex-direction:column;gap:8px">
            @forelse($grid[$hari] as $j)
            <div style="border-radius:10px;padding:12px;border:1px solid {{ $isToday ? 'rgba(5,150,105,.25)' : 'rgba(13,148,136,.2)' }};background:{{ $isToday ? 'rgba(5,150,105,.07)' : 'rgba(13,148,136,.07)' }};transition:transform .15s"
                 onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:.78rem;font-weight:700;color:{{ $isToday ? '#059669' : '#0D9488' }};margin-bottom:4px">
                    {{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }}
                </div>
                <div style="font-size:.85rem;font-weight:600;color:#1E293B;margin-bottom:3px">{{ $j->nama_pelajaran }}</div>
                <div style="font-size:.72rem;color:#64748B">{{ $j->guru->name ?? '-' }}</div>
                @if($j->ruang)
                <div style="font-size:.7rem;color:#94A3B8;margin-top:3px"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:3px"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>{{ $j->ruang }}</div>
                @endif
            </div>
            @empty
            <div style="border-radius:10px;padding:20px 8px;border:1px dashed rgba(0,0,0,0.04);text-align:center;color:#CBD5E1;font-size:.75rem">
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
    <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:12px;color:#059669">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect width="6" height="4" x="9" y="3" rx="1"/></svg> Pelajaran Hari Ini
    </div>
    <div style="display:flex;flex-direction:column;gap:8px">
        @foreach($jadwalHariIni as $j)
        @php
            $jamMulai          = \Carbon\Carbon::parse($j->jam_mulai);
            $jamSelesai        = \Carbon\Carbon::parse($j->jam_selesai);
            $sedangBerlangsung = now()->between($jamMulai, $jamSelesai);
            $sudahSelesai      = now()->gt($jamSelesai);
        @endphp
        <div style="display:flex;align-items:center;gap:16px;padding:14px 20px;background:{{ $sedangBerlangsung ? 'rgba(5,150,105,.06)' : '#FFFFFF' }};border:1px solid {{ $sedangBerlangsung ? 'rgba(5,150,105,.2)' : '#E8ECF0' }};border-radius:12px;opacity:{{ $sudahSelesai ? '0.6' : '1' }}">
            <div style="text-align:center;padding:8px 14px;background:rgba(13,148,136,.1);border-radius:8px;min-width:90px">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:#0D9488">{{ substr($j->jam_mulai,0,5) }}</div>
                <div style="font-size:.68rem;color:#64748B">– {{ substr($j->jam_selesai,0,5) }}</div>
            </div>
            <div style="flex:1">
                <div style="font-weight:600;font-size:.9rem">{{ $j->nama_pelajaran }}</div>
                <div style="font-size:.78rem;color:#64748B;margin-top:2px">
                    {{ $j->guru->name ?? '-' }}@if($j->ruang) &middot; <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg> {{ $j->ruang }}@endif
                </div>
            </div>
            @if($sedangBerlangsung)
            <span style="background:rgba(5,150,105,.2);border:1px solid rgba(5,150,105,.4);color:#059669;padding:4px 12px;border-radius:20px;font-size:.72rem;font-weight:700"><svg width="8" height="8" viewBox="0 0 24 24" fill="#059669" stroke="none" style="display:inline;margin-right:3px"><circle cx="12" cy="12" r="10"/></svg>Sedang Berlangsung</span>
            @elseif($sudahSelesai)
            <span style="background:#F1F5F9;border:1px solid #E2E8F0;color:#94A3B8;padding:4px 12px;border-radius:20px;font-size:.72rem">Selesai</span>
            @else
            <span style="background:rgba(13,148,136,.1);border:1px solid rgba(13,148,136,.2);color:#0D9488;padding:4px 12px;border-radius:20px;font-size:.72rem;font-weight:600">Akan Datang</span>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif

@endif

@endsection
