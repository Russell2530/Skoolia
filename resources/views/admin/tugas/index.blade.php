@extends('layouts.dashboard')
@section('title','Manajemen Tugas — Skoolia')
@section('page-title','Manajemen Tugas')
@section('page-subtitle','Pantau semua tugas dari seluruh guru')

@section('content')

{{-- Filter --}}
<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:24px">
    <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
        <select name="kelas" style="background:#111E4A;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:8px 14px;color:white;font-size:.875rem;outline:none">
            <option value="">Semua Kelas</option>
            @foreach($kelasList as $k)
            <option value="{{ $k }}" {{ $filterKelas===$k?'selected':'' }}>{{ $k }}</option>
            @endforeach
        </select>
        <select name="guru_id" style="background:#111E4A;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:8px 14px;color:white;font-size:.875rem;outline:none">
            <option value="">Semua Guru</option>
            @foreach($guruList as $g)
            <option value="{{ $g->id }}" {{ $filterGuru==$g->id?'selected':'' }}>{{ $g->name }}</option>
            @endforeach
        </select>
        <select name="status" style="background:#111E4A;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:8px 14px;color:white;font-size:.875rem;outline:none">
            <option value="">Semua Status</option>
            <option value="aktif"   {{ $filterStatus==='aktif'   ?'selected':'' }}>Aktif</option>
            <option value="selesai" {{ $filterStatus==='selesai' ?'selected':'' }}>Selesai</option>
            <option value="draft"   {{ $filterStatus==='draft'   ?'selected':'' }}>Draft</option>
        </select>
        <button type="submit" style="background:rgba(77,184,232,.15);border:1px solid rgba(77,184,232,.25);color:#4DB8E8;border-radius:10px;padding:8px 16px;font-size:.875rem;font-weight:600;cursor:pointer">Filter</button>
        @if($filterKelas || $filterGuru || $filterStatus)
        <a href="{{ route('admin.tugas.index') }}" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);border-radius:10px;padding:8px 16px;font-size:.875rem;text-decoration:none">Reset</a>
        @endif
    </form>
</div>

{{-- Tabel --}}
<div style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);border-radius:16px;overflow:hidden">
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,.07)">
                <th style="padding:14px 20px;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em">Judul Tugas</th>
                <th style="padding:14px 20px;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em">Guru</th>
                <th style="padding:14px 20px;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em">Kelas</th>
                <th style="padding:14px 20px;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em">Deadline</th>
                <th style="padding:14px 20px;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em">Status</th>
                <th style="padding:14px 20px;text-align:right;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tugas as $t)
            @php
                $daysLeft = now()->diffInDays($t->deadline, false);
                $isPast   = $daysLeft < 0;
                $isUrgent = !$isPast && $daysLeft <= 2;
            @endphp
            <tr style="border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s"
                onmouseover="this.style.background='rgba(255,255,255,.03)'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:14px 20px">
                    <div style="font-weight:600;font-size:.9rem;color:white">{{ $t->judul }}</div>
                    <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">{{ $t->mata_pelajaran }}</div>
                </td>
                <td style="padding:14px 20px;font-size:.85rem;color:rgba(255,255,255,.7)">{{ $t->guru->name ?? '-' }}</td>
                <td style="padding:14px 20px;font-size:.85rem;color:rgba(255,255,255,.7)">Kelas {{ $t->kelas }}</td>
                <td style="padding:14px 20px">
                    <div style="font-size:.85rem;color:{{ $isPast ? '#f87171' : ($isUrgent ? '#fb923c' : 'rgba(255,255,255,.7)') }}">
                        {{ $t->deadline->format('d M Y') }}
                    </div>
                    <div style="font-size:.7rem;color:{{ $isPast ? '#f87171' : ($isUrgent ? '#fb923c' : 'rgba(255,255,255,.3)') }}">
                        {{ $isPast ? 'Sudah lewat' : $daysLeft.' hari lagi' }}
                    </div>
                </td>
                <td style="padding:14px 20px">
                    @if($t->status === 'aktif')
                        <span style="background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.25);color:#7ED321;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600">Aktif</span>
                    @elseif($t->status === 'selesai')
                        <span style="background:rgba(77,184,232,.1);border:1px solid rgba(77,184,232,.25);color:#4DB8E8;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600">Selesai</span>
                    @else
                        <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.4);padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600">Draft</span>
                    @endif
                </td>
                <td style="padding:14px 20px;text-align:right">
                    <div style="display:flex;gap:6px;justify-content:flex-end">
                        <a href="{{ route('admin.tugas.show', $t) }}" style="font-size:.78rem;padding:5px 12px;border-radius:8px;background:rgba(77,184,232,.12);color:#4DB8E8;border:1px solid rgba(77,184,232,.2);text-decoration:none">Detail</a>
                        <form action="{{ route('admin.tugas.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="font-size:.78rem;padding:5px 12px;border-radius:8px;background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.2);cursor:pointer">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding:48px;text-align:center;color:rgba(255,255,255,.25);font-size:.9rem">
                    Belum ada tugas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($tugas->hasPages())
<div style="margin-top:20px;display:flex;justify-content:center">
    {{ $tugas->appends(request()->query())->links() }}
</div>
@endif

@endsection
