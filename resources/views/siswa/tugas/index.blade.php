@extends('layouts.dashboard')
@section('title','Tugas Saya — Skoolia')
@section('page-title','Tugas Saya')
@section('page-subtitle','Daftar tugas yang perlu dikerjakan')

@section('content')

@if($tugas->isEmpty())
<div style="text-align:center;padding:64px;background:rgba(255,255,255,.03);border:1px dashed rgba(255,255,255,.1);border-radius:16px;color:rgba(255,255,255,.3)">
    <div style="font-size:2.5rem;margin-bottom:12px">✅</div>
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
    <div style="background:rgba(255,255,255,.04);border:1px solid {{ $sudahKumpul ? 'rgba(126,211,33,.2)' : ($isPast ? 'rgba(239,68,68,.2)' : 'rgba(255,255,255,.08)') }};border-radius:14px;padding:20px 24px;display:flex;align-items:center;gap:20px">

        {{-- Icon --}}
        <div style="width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;background:{{ $sudahKumpul ? 'rgba(126,211,33,.12)' : ($isPast ? 'rgba(239,68,68,.1)' : 'rgba(255,255,255,.05)') }}">
            {{ $sudahKumpul ? '✅' : ($isPast ? '❌' : '📋') }}
        </div>

        {{-- Info --}}
        <div style="flex:1;min-width:0">
            <div style="font-family:Sora,sans-serif;font-weight:700;font-size:.95rem;margin-bottom:4px">{{ $t->judul }}</div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4)">{{ $t->mata_pelajaran }} · oleh {{ $t->guru->name ?? '-' }}</div>
        </div>

        {{-- Deadline --}}
        <div style="text-align:center;min-width:110px;padding:10px 14px;border-radius:10px;
            background:{{ $isPast ? 'rgba(239,68,68,.08)' : ($isUrgent ? 'rgba(245,158,11,.08)' : 'rgba(255,255,255,.04)') }};
            border:1px solid {{ $isPast ? 'rgba(239,68,68,.2)' : ($isUrgent ? 'rgba(245,158,11,.2)' : 'rgba(255,255,255,.07)') }}">
            <div style="font-size:.68rem;color:rgba(255,255,255,.35);margin-bottom:3px">Deadline</div>
            <div style="font-size:.875rem;font-weight:700;color:{{ $isPast ? '#f87171' : ($isUrgent ? '#fb923c' : 'white') }}">
                {{ $t->deadline->format('d M Y') }}
            </div>
            <div style="font-size:.68rem;margin-top:2px;color:{{ $isPast ? '#f87171' : ($isUrgent ? '#fb923c' : 'rgba(255,255,255,.3)') }}">
                @if($isPast) Sudah lewat
                @elseif($daysLeft === 0) Hari ini!
                @else {{ $daysLeft }} hari lagi
                @endif
            </div>
        </div>

        {{-- Nilai (jika sudah dinilai) --}}
        @if($kumpul && $kumpul->status === 'dinilai')
        <div style="text-align:center;padding:10px 16px;border-radius:10px;background:rgba(126,211,33,.08);border:1px solid rgba(126,211,33,.2);min-width:70px">
            <div style="font-size:.68rem;color:rgba(255,255,255,.35);margin-bottom:2px">Nilai</div>
            <div style="font-family:Sora,sans-serif;font-size:1.5rem;font-weight:800;color:#7ED321">{{ $kumpul->nilai }}</div>
        </div>
        @endif

        {{-- Aksi --}}
        <a href="{{ route('siswa.tugas.show', $t) }}" style="font-size:.82rem;padding:9px 18px;border-radius:10px;text-decoration:none;white-space:nowrap;font-weight:600;{{ $sudahKumpul ? 'background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.2);color:#7ED321' : 'background:linear-gradient(135deg,#4DB8E8,#3A9DC8);color:white' }}">
            {{ $sudahKumpul ? 'Lihat Detail' : 'Kumpulkan' }}
        </a>
    </div>
    @endforeach
</div>
@endif

@endsection
