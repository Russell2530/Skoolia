@extends('layouts.dashboard')
@section('title','Tugas Saya — Skoolia')
@section('page-title','Tugas Saya')
@section('page-subtitle','Kelola dan pantau tugas yang kamu buat')

@section('content')

<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
    <a href="{{ route('guru.tugas.create') }}" style="background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;font-weight:700;font-size:.875rem;padding:10px 22px;border-radius:10px;text-decoration:none">
        + Buat Tugas Baru
    </a>
</div>

@if($tugas->isEmpty())
<div style="text-align:center;padding:64px;background:rgba(255,255,255,.03);border:1px dashed rgba(255,255,255,.1);border-radius:16px;color:rgba(255,255,255,.3)">
    <div style="font-size:2.5rem;margin-bottom:12px">📋</div>
    <div style="font-size:.95rem">Belum ada tugas. Mulai buat tugas pertama!</div>
    <a href="{{ route('guru.tugas.create') }}" style="display:inline-block;margin-top:16px;background:rgba(126,211,33,.15);border:1px solid rgba(126,211,33,.3);color:#7ED321;padding:8px 20px;border-radius:8px;text-decoration:none;font-size:.875rem;font-weight:600">Buat Tugas</a>
</div>
@else
<div style="display:flex;flex-direction:column;gap:12px">
    @foreach($tugas as $t)
    @php
        $daysLeft = (int) now()->startOfDay()->diffInDays($t->deadline->startOfDay(), false);
        $isPast   = $t->deadline->isPast();
        $isUrgent = !$isPast && $daysLeft <= 2;
    @endphp
    <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:20px 24px;display:flex;align-items:center;gap:20px;transition:border-color .2s"
         onmouseover="this.style.borderColor='rgba(77,184,232,.25)'"
         onmouseout="this.style.borderColor='rgba(255,255,255,.08)'">

        {{-- Info --}}
        <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:5px">
                <span style="font-family:Sora,sans-serif;font-weight:700;font-size:.95rem">{{ $t->judul }}</span>
                @if($t->status === 'aktif')
                    <span style="background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.25);color:#7ED321;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">AKTIF</span>
                @elseif($t->status === 'draft')
                    <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.4);padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">DRAFT</span>
                @else
                    <span style="background:rgba(77,184,232,.1);border:1px solid rgba(77,184,232,.25);color:#4DB8E8;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">SELESAI</span>
                @endif
            </div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4)">{{ $t->mata_pelajaran }} · Kelas {{ $t->kelas }}</div>
        </div>

        {{-- Deadline --}}
        <div style="text-align:center;padding:10px 16px;border-radius:10px;min-width:120px;
            background:{{ $isPast ? 'rgba(239,68,68,.08)' : ($isUrgent ? 'rgba(245,158,11,.08)' : 'rgba(255,255,255,.04)') }};
            border:1px solid {{ $isPast ? 'rgba(239,68,68,.2)' : ($isUrgent ? 'rgba(245,158,11,.2)' : 'rgba(255,255,255,.07)') }}">
            <div style="font-size:.68rem;color:rgba(255,255,255,.35);margin-bottom:4px">Deadline</div>
            <div style="font-size:.875rem;font-weight:700;color:{{ $isPast ? '#f87171' : ($isUrgent ? '#fb923c' : 'white') }}">
                {{ $t->deadline->format('d M Y') }}
            </div>
            <div style="font-size:.68rem;margin-top:2px;color:{{ $isPast ? '#f87171' : ($isUrgent ? '#fb923c' : 'rgba(255,255,255,.3)') }}">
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
        <div style="text-align:center;padding:10px 16px;border-radius:10px;background:rgba(77,184,232,.08);border:1px solid rgba(77,184,232,.15);min-width:90px">
            <div style="font-size:.68rem;color:rgba(255,255,255,.35);margin-bottom:4px">Dikumpulkan</div>
            <div style="font-family:Sora,sans-serif;font-size:1.4rem;font-weight:800;color:#4DB8E8">{{ $t->pengumpulan_count }}</div>
            <div style="font-size:.68rem;color:rgba(255,255,255,.3)">siswa</div>
        </div>

        {{-- Aksi --}}
        <div style="display:flex;flex-direction:column;gap:6px">
            <a href="{{ route('guru.tugas.pengumpulan', $t) }}" style="font-size:.78rem;padding:6px 14px;border-radius:8px;background:rgba(77,184,232,.12);color:#4DB8E8;border:1px solid rgba(77,184,232,.2);text-decoration:none;text-align:center;white-space:nowrap">📋 Pengumpulan</a>
            <a href="{{ route('guru.tugas.edit', $t) }}"        style="font-size:.78rem;padding:6px 14px;border-radius:8px;background:rgba(255,255,255,.07);color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.1);text-decoration:none;text-align:center">✏️ Edit</a>
            <form action="{{ route('guru.tugas.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="width:100%;font-size:.78rem;padding:6px 14px;border-radius:8px;background:rgba(239,68,68,.08);color:#f87171;border:1px solid rgba(239,68,68,.18);cursor:pointer">🗑️ Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
