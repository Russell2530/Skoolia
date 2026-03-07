@extends('layouts.dashboard')
@section('title','Manajemen Jadwal — Skoolia')
@section('page-title','Manajemen Jadwal')
@section('page-subtitle','Kelola jadwal pelajaran semua kelas')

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


{{-- Filter + Tombol Tambah --}}
<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:24px">
    <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
        <select name="kelas" style="background:#0F766E;border:1px solid #E2E8F0;border-radius:10px;padding:8px 14px;color:#fff;font-size:.875rem;outline:none">
            <option value="">Semua Kelas</option>
            @foreach($kelasList as $k)
            <option value="{{ $k }}" {{ $filterKelas===$k?'selected':'' }}>{{ $k }}</option>
            @endforeach
        </select>
        <select name="guru_id" style="background:#0F766E;border:1px solid #E2E8F0;border-radius:10px;padding:8px 14px;color:#fff;font-size:.875rem;outline:none">
            <option value="">Semua Guru</option>
            @foreach($guruList as $g)
            <option value="{{ $g->id }}" {{ $filterGuru==$g->id?'selected':'' }}>{{ $g->name }}</option>
            @endforeach
        </select>
        <button type="submit" style="background:rgba(13,148,136,.15);border:1px solid rgba(13,148,136,.25);color:#0D9488;border-radius:10px;padding:8px 16px;font-size:.875rem;font-weight:600;cursor:pointer">Filter</button>
        @if($filterKelas || $filterGuru)
        <a href="{{ route('admin.jadwal.index') }}" style="background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;border-radius:10px;padding:8px 16px;font-size:.875rem;text-decoration:none">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.jadwal.create') }}" style="background:linear-gradient(135deg,#059669,#047857);color:#ffffff;font-weight:700;font-size:.875rem;padding:9px 20px;border-radius:10px;text-decoration:none">
        + Tambah Jadwal
    </a>
</div>

{{-- Grid Mingguan --}}
<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px">
    @foreach($hariList as $hari)
    <div>
        {{-- Header Hari --}}
        <div style="text-align:center;padding:10px;border-radius:10px;margin-bottom:10px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.85rem;
            {{ $hari===now()->locale('id')->isoFormat('dddd') ? 'background:rgba(5,150,105,.15);border:1px solid rgba(5,150,105,.3);color:#059669' : 'background:#F1F5F9;border:1px solid #E2E8F0;color:#374151' }}">
            {{ $hari }}
            @if($hari===now()->locale('id')->isoFormat('dddd'))
            <div style="font-size:.65rem;font-weight:400;opacity:.8;margin-top:1px">Hari ini</div>
            @endif
        </div>

        {{-- Slot Jadwal --}}
        <div style="display:flex;flex-direction:column;gap:8px">
            @forelse($grid[$hari] as $j)
            <div style="border-radius:10px;padding:12px;border:1px solid rgba(13,148,136,.2);background:rgba(13,148,136,.07);position:relative;transition:transform .15s"
                onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:.78rem;font-weight:700;color:#0D9488;margin-bottom:4px">
                    {{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }}
                </div>
                <div style="font-size:.85rem;font-weight:600;color:#1E293B;margin-bottom:3px">{{ $j->nama_pelajaran }}</div>
                <div style="font-size:.72rem;color:#64748B">Kelas {{ $j->kelas }}</div>
                <div style="font-size:.72rem;color:#64748B;margin-top:2px">{{ $j->guru->name ?? '-' }}</div>
                {{-- Aksi --}}
                <div style="display:flex;gap:4px;margin-top:8px">
                    <a href="{{ route('admin.jadwal.edit',$j) }}" style="flex:1;text-align:center;font-size:.7rem;padding:4px;border-radius:6px;background:rgba(13,148,136,.15);color:#0D9488;border:1px solid rgba(13,148,136,.2);text-decoration:none">Edit</a>
                    <form action="{{ route('admin.jadwal.destroy',$j) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')" style="flex:1">
                        @csrf @method('DELETE')
                        <button type="submit" style="width:100%;font-size:.7rem;padding:4px;border-radius:6px;background:rgba(239,68,68,.1);color:#EF4444;border:1px solid rgba(239,68,68,.2);cursor:pointer">Hapus</button>
                    </form>
                </div>
            </div>
            @empty
            <div style="border-radius:10px;padding:20px 8px;border:1px dashed rgba(255,255,255,.08);text-align:center;color:#CBD5E1;font-size:.75rem">
                Kosong
            </div>
            @endforelse
        </div>
    </div>
    @endforeach
</div>

@endsection