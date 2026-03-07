@extends('layouts.dashboard')
@section('title','Tugas Saya — Skoolia')
@section('page-title','Tugas Saya')
@section('page-subtitle','Daftar tugas yang perlu dikerjakan')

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


@if($tugas->isEmpty())
<div style="text-align:center;padding:64px;background:#F8FAFB;border:1px dashed rgba(255,255,255,.1);border-radius:16px;color:#94A3B8">
    <div style="font-size:2.5rem;margin-bottom:12px"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
    <div style="font-size:.95rem">Tidak ada tugas aktif saat ini.</div>
</div>
@else
<div style="display:flex;flex-direction:column;gap:12px">
    @foreach($tugas as $t)
    @php
        $kumpul      = $t->pengumpulan->first();
        $sudahKumpul = $kumpul !== null;
        $daysLeft    = (int) now()->startOfDay()->diffInDays($t->deadline->startOfDay(), false);
        $isPast      = $t->deadline->isPast();
        $isUrgent    = !$isPast && $daysLeft <= 2;
    @endphp
    <div style="background:#FFFFFF;border:1px solid {{ $sudahKumpul ? 'rgba(5,150,105,.2)' : ($isPast ? 'rgba(239,68,68,.2)' : '#F1F5F9') }};border-radius:14px;padding:20px 24px;display:flex;align-items:center;gap:20px">

        {{-- Icon --}}
       <div style="width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;background:{{ $sudahKumpul ? 'rgba(5,150,105,.12)' : ($isPast ? 'rgba(239,68,68,.1)' : 'rgba(255,255,255,.05)') }}">
        {!! $sudahKumpul 
        ? '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>' 
        : ($isPast 
        ? '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>' 
        : '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect width="6" height="4" x="9" y="3" rx="1"/></svg>') 
        !!}
        </div>

        {{-- Info --}}
        <div style="flex:1;min-width:0">
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:4px">{{ $t->judul }}</div>
            <div style="font-size:.8rem;color:#64748B">{{ $t->mata_pelajaran }} · oleh {{ $t->guru->name ?? '-' }}</div>
        </div>

        {{-- Deadline --}}
        <div style="text-align:center;min-width:110px;padding:10px 14px;border-radius:10px;
            background:{{ $isPast ? 'rgba(239,68,68,.08)' : ($isUrgent ? 'rgba(245,158,11,.08)' : '#F8FAFB') }};
            border:1px solid {{ $isPast ? 'rgba(239,68,68,.2)' : ($isUrgent ? 'rgba(245,158,11,.2)' : 'rgba(0,0,0,0.04)') }}">
            <div style="font-size:.68rem;color:#94A3B8;margin-bottom:3px">Deadline</div>
            <div style="font-size:.875rem;font-weight:700;color:{{ $isPast ? '#EF4444' : ($isUrgent ? '#fb923c' : '#1E293B') }}">
                {{ $t->deadline->format('d M Y') }}
            </div>
            <div style="font-size:.68rem;margin-top:2px;color:{{ $isPast ? '#EF4444' : ($isUrgent ? '#fb923c' : '#94A3B8') }}">
                @if($isPast) Sudah lewat
                @elseif($daysLeft === 0) Hari ini!
                @else {{ $daysLeft }} hari lagi
                @endif
            </div>
        </div>

        {{-- Nilai (jika sudah dinilai) --}}
        @if($kumpul && $kumpul->status === 'dinilai')
        <div style="text-align:center;padding:10px 16px;border-radius:10px;background:rgba(5,150,105,.08);border:1px solid rgba(5,150,105,.2);min-width:70px">
            <div style="font-size:.68rem;color:#94A3B8;margin-bottom:2px">Nilai</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.5rem;font-weight:800;color:#059669">{{ $kumpul->nilai }}</div>
        </div>
        @endif

        {{-- Aksi --}}
        <a href="{{ route('siswa.tugas.show', $t) }}" style="font-size:.82rem;padding:9px 18px;border-radius:10px;text-decoration:none;white-space:nowrap;font-weight:600;{{ $sudahKumpul ? 'background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.2);color:#059669' : 'background:linear-gradient(135deg,#0D9488,#3A9DC8);color:#1E293B' }}">
            {{ $sudahKumpul ? 'Lihat Detail' : 'Kumpulkan' }}
        </a>
    </div>
    @endforeach
</div>
@endif

@endsection
