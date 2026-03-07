@extends('layouts.dashboard')
@section('title','Pengumuman — Skoolia')
@section('page-title','Pengumuman')
@section('page-subtitle','Kelola dan lihat pengumuman')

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


@if(session('success'))
<div style="background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.25);color:#059669;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:.875rem">
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> {{ session('success') }}
</div>
@endif

<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
    <a href="{{ route('guru.pengumuman.create') }}" style="background:linear-gradient(135deg,#059669,#047857);color:#ffffff;font-weight:700;font-size:.875rem;padding:10px 22px;border-radius:10px;text-decoration:none">
        + Buat Pengumuman
    </a>
</div>

@if($pengumuman->isEmpty())
<div style="text-align:center;padding:64px;background:#F8FAFB;border:1px dashed rgba(255,255,255,.1);border-radius:16px;color:#94A3B8">
    <div style="font-size:2.5rem;margin-bottom:12px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="M3 11l19-9-9 19-2-8-8-2z"/>"/></svg></div>
    <div style="font-size:.95rem">Belum ada pengumuman.</div>
</div>
@else
<div style="display:flex;flex-direction:column;gap:14px">
    @foreach($pengumuman as $p)
    @php
        $warna = $p->prioritasBadgeColor();
        $bg    = $p->prioritasBg();
        $milik = $p->guru_id === auth()->id();
    @endphp
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;transition:border-color .2s"
         onmouseover="this.style.borderColor='rgba(13,148,136,.2)'" onmouseout="this.style.borderColor='#F1F5F9'">

        {{-- Bar prioritas --}}
        <div style="height:3px;background:{{ $warna }};opacity:.7"></div>

        <div style="padding:20px 24px">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:10px">
                <div style="flex:1">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem">{{ $p->judul }}</span>
                        <span style="background:{{ $bg }};border:1px solid {{ $warna }}33;color:{{ $warna }};padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700;text-transform:uppercase">
                            {{ $p->prioritas }}
                        </span>
                        @if($p->isUntukSemua())
                        <span style="background:rgba(5,150,105,.08);border:1px solid rgba(5,150,105,.2);color:#059669;padding:2px 8px;border-radius:10px;font-size:.68rem"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:3px"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>Semua Kelas</span>
                        @else
                        <span style="background:#F1F5F9;border:1px solid #E2E8F0;color:#64748B;padding:2px 8px;border-radius:10px;font-size:.68rem"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:3px"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Kelas {{ $p->target_kelas }}</span>
                        @endif
                    </div>
                    <div style="font-size:.75rem;color:#94A3B8">
                        Oleh {{ $p->guru->name ?? '-' }} · {{ $p->published_at?->diffForHumans() ?? $p->created_at->diffForHumans() }}
                    </div>
                </div>

                @if($milik)
                <div style="display:flex;gap:6px;flex-shrink:0">
                    <a href="{{ route('guru.pengumuman.edit', $p) }}" style="font-size:.78rem;padding:5px 12px;border-radius:8px;background:rgba(13,148,136,.12);color:#0D9488;border:1px solid rgba(13,148,136,.2);text-decoration:none">Edit</a>
                    <form action="{{ route('guru.pengumuman.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="font-size:.78rem;padding:5px 12px;border-radius:8px;background:rgba(239,68,68,.1);color:#EF4444;border:1px solid rgba(239,68,68,.2);cursor:pointer">Hapus</button>
                    </form>
                </div>
                @endif
            </div>

            <p style="font-size:.875rem;line-height:1.7;color:#374151;white-space:pre-wrap;margin:0">{{ $p->isi }}</p>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
