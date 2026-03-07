@extends('layouts.dashboard')
@section('title','Tugas Saya — Skoolia')
@section('page-title','Tugas Saya')
@section('page-subtitle','Kelola dan pantau tugas yang kamu buat')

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


<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
    <a href="{{ route('guru.tugas.create') }}" style="background:linear-gradient(135deg,#059669,#047857);color:#ffffff;font-weight:700;font-size:.875rem;padding:10px 22px;border-radius:10px;text-decoration:none">
        + Buat Tugas Baru
    </a>
</div>

@if($tugas->isEmpty())
<div style="text-align:center;padding:64px;background:#F8FAFB;border:1px dashed rgba(255,255,255,.1);border-radius:16px;color:#94A3B8">
    <div style="font-size:2.5rem;margin-bottom:12px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect width="6" height="4" x="9" y="3" rx="1"/>"/></svg></div>
    <div style="font-size:.95rem">Belum ada tugas. Mulai buat tugas pertama!</div>
    <a href="{{ route('guru.tugas.create') }}" style="display:inline-block;margin-top:16px;background:rgba(5,150,105,.15);border:1px solid rgba(5,150,105,.3);color:#059669;padding:8px 20px;border-radius:8px;text-decoration:none;font-size:.875rem;font-weight:600">Buat Tugas</a>
</div>
@else
<div style="display:flex;flex-direction:column;gap:12px">
    @foreach($tugas as $t)
    @php
        $daysLeft = (int) now()->startOfDay()->diffInDays($t->deadline->startOfDay(), false);
        $isPast   = $t->deadline->isPast();
        $isUrgent = !$isPast && $daysLeft <= 2;
    @endphp
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:20px 24px;display:flex;align-items:center;gap:20px;transition:border-color .2s"
         onmouseover="this.style.borderColor='rgba(13,148,136,.25)'"
         onmouseout="this.style.borderColor='#F1F5F9'">

        {{-- Info --}}
        <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:5px">
                <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem">{{ $t->judul }}</span>
                @if($t->status === 'aktif')
                    <span style="background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.25);color:#059669;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">AKTIF</span>
                @elseif($t->status === 'draft')
                    <span style="background:#F8FAFB;border:1px solid #D1D9E0;color:#64748B;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">DRAFT</span>
                @else
                    <span style="background:rgba(13,148,136,.1);border:1px solid rgba(13,148,136,.25);color:#0D9488;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">SELESAI</span>
                @endif
            </div>
            <div style="font-size:.8rem;color:#64748B">{{ $t->mata_pelajaran }} · Kelas {{ $t->kelas }}</div>
        </div>

        {{-- Deadline --}}
        <div style="text-align:center;padding:10px 16px;border-radius:10px;min-width:120px;
            background:{{ $isPast ? 'rgba(239,68,68,.08)' : ($isUrgent ? 'rgba(245,158,11,.08)' : '#F8FAFB') }};
            border:1px solid {{ $isPast ? 'rgba(239,68,68,.2)' : ($isUrgent ? 'rgba(245,158,11,.2)' : 'rgba(0,0,0,0.04)') }}">
            <div style="font-size:.68rem;color:#94A3B8;margin-bottom:4px">Deadline</div>
            <div style="font-size:.875rem;font-weight:700;color:{{ $isPast ? '#EF4444' : ($isUrgent ? '#fb923c' : '#1E293B') }}">
                {{ $t->deadline->format('d M Y') }}
            </div>
            <div style="font-size:.68rem;margin-top:2px;color:{{ $isPast ? '#EF4444' : ($isUrgent ? '#fb923c' : '#94A3B8') }}">
                @if($isPast)
                    Sudah lewat
                @elseif($daysLeft === 0)
                    Hari ini!
                @else
                    {{ $daysLeft }} hari lagi
                @endif
            </div>
        </div>

        {{-- Dikumpulkan --}}
        <div style="text-align:center;padding:10px 16px;border-radius:10px;background:rgba(13,148,136,.08);border:1px solid rgba(13,148,136,.15);min-width:90px">
            <div style="font-size:.68rem;color:#94A3B8;margin-bottom:4px">Dikumpulkan</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.4rem;font-weight:800;color:#0D9488">{{ $t->pengumpulan_count }}</div>
            <div style="font-size:.68rem;color:#94A3B8">siswa</div>
        </div>

        {{-- Aksi --}}
        <div style="display:flex;flex-direction:column;gap:6px">
            <a href="{{ route('guru.tugas.pengumpulan', $t) }}" style="font-size:.78rem;padding:6px 14px;border-radius:8px;background:rgba(13,148,136,.12);color:#0D9488;border:1px solid rgba(13,148,136,.2);text-decoration:none;text-align:center;white-space:nowrap"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:4px"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect width="6" height="4" x="9" y="3" rx="1"/></svg>Pengumpulan</a>
            <a href="{{ route('guru.tugas.edit', $t) }}"        style="font-size:.78rem;padding:6px 14px;border-radius:8px;background:#F8FAFB;color:#475569;border:1px solid #E2E8F0;text-decoration:none;text-align:center"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:4px"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>Edit</a>
            <form action="{{ route('guru.tugas.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="width:100%;font-size:.78rem;padding:6px 14px;border-radius:8px;background:rgba(239,68,68,.08);color:#EF4444;border:1px solid rgba(239,68,68,.18);cursor:pointer"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:4px"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
