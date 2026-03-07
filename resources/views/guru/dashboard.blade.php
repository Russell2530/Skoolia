@extends('layouts.dashboard')
@section('title','Dashboard Guru — Skoolia')
@section('page-title','Dashboard Guru')
@section('page-subtitle','Selamat datang, ' . auth()->user()->name . '!')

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


{{-- STAT CARDS --}}
<div class="rg-stat" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
@foreach([
    ['icon_svg'=>'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>','label'=>'Tugas Dibuat',    'value'=>$totalTugas,       'color'=>'#0D9488','bg'=>'rgba(13,148,136,0.12)'],
    ['icon_svg'=>'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48 2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48 2.83-2.83"/></svg>','label'=>'Belum Dinilai',   'value'=>$totalBelumDinilai, 'color'=>'#D97706','bg'=>'rgba(245,158,11,0.12)'],
    ['icon_svg'=>'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>','label'=>'Sudah Dinilai',   'value'=>$totalSudahDinilai, 'color'=>'#059669','bg'=>'rgba(5,150,105,0.12)'],
] as $s)
<div class="card" style="padding:20px;transition:transform .2s,box-shadow .2s"
    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,.3)'"
    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
    <div style="width:44px;height:44px;border-radius:12px;background:{{ $s['bg'] }};display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:14px">
        {!! $s['icon_svg'] !!}
    </div>
    <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:2rem;color:{{ $s['color'] }}">{{ $s['value'] }}</div>
    <div style="font-size:.85rem;color:#64748B;margin-top:4px">{{ $s['label'] }}</div>
</div>
@endforeach
</div>

{{-- ROW 2: Jadwal + Belum Dinilai --}}
<div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">

{{-- Jadwal Hari Ini --}}
<div class="card" style="padding:24px">
    <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">Jadwal Mengajar Hari Ini</div>
    <div style="font-size:.75rem;color:#64748B;margin-bottom:16px">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>

    @forelse($jadwalHariIni as $j)
    @php
        $mulai    = \Carbon\Carbon::parse($j->jam_mulai);
        $selesai  = \Carbon\Carbon::parse($j->jam_selesai);
        $aktif    = now()->between($mulai, $selesai);
    @endphp
    <div style="display:flex;gap:12px;align-items:start;padding:12px 0;border-bottom:1px solid #F1F5F9">
        <div style="flex-shrink:0;text-align:center;min-width:48px">
            <div style="font-size:.72rem;font-weight:700;color:#0D9488" id="jamMulai_{{ $loop->index }}">{{ substr($j->jam_mulai,0,5) }}</div>
            <div style="font-size:.65rem;color:#94A3B8;margin:2px 0">|</div>
            <div style="font-size:.72rem;color:#64748B">{{ substr($j->jam_selesai,0,5) }}</div>
        </div>
        @if($aktif)<div style="width:2px;min-height:44px;border-radius:4px;background:linear-gradient(180deg,#059669,#0D9488);flex-shrink:0"></div>@else<div style="width:2px;min-height:44px;border-radius:4px;background:linear-gradient(180deg,#0D9488,#059669);flex-shrink:0"></div>@endif
        <div style="flex:1">
            <div style="font-size:.9rem;font-weight:600">{{ $j->nama_pelajaran }}</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:3px">
                Kelas {{ $j->kelas }}@if($j->ruang) &middot; <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg> {{ $j->ruang }}@endif
            </div>
            @if($aktif)
            <span style="display:inline-block;margin-top:4px;font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:10px;background:rgba(5,150,105,.15);color:#059669;border:1px solid rgba(5,150,105,.3)"><svg width="8" height="8" viewBox="0 0 24 24" fill="#059669" stroke="none" style="display:inline;margin-right:3px"><circle cx="12" cy="12" r="10"/></svg>Berlangsung</span>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:#94A3B8">
        <div style="margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></div>
        <div style="font-size:.875rem">Tidak ada jadwal mengajar hari ini</div>
        <div style="font-size:.75rem;margin-top:4px;color:#CBD5E1">Selamat beristirahat!</div>
    </div>
    @endforelse
</div>

{{-- Tugas Belum Dinilai --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem">Belum Dinilai</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">Perlu perhatian segera</div>
        </div>
        @if($totalBelumDinilai > 0)
        <span style="font-size:.75rem;font-weight:700;padding:4px 10px;border-radius:20px;background:rgba(245,158,11,.15);color:#D97706;border:1px solid rgba(245,158,11,.3)">
            {{ $totalBelumDinilai }} pengumpulan
        </span>
        @endif
    </div>

    @forelse($tugasBelumDinilai as $t)
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #F1F5F9">
        <div style="width:36px;height:36px;border-radius:10px;background:rgba(245,158,11,.12);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48 2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48 2.83-2.83"/></svg></div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $t->judul }}</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">
                Kelas {{ $t->kelas }} · {{ $t->pengumpulan_count }} pengumpulan menunggu
            </div>
        </div>
        <a href="{{ route('guru.tugas.pengumpulan', $t) }}" style="font-size:.75rem;padding:5px 10px;border-radius:7px;background:rgba(245,158,11,.12);color:#D97706;border:1px solid rgba(245,158,11,.2);text-decoration:none;flex-shrink:0;white-space:nowrap">
            Nilai →
        </a>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:#94A3B8">
        <div style="font-size:2.5rem;margin-bottom:8px"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
        <div style="font-size:.875rem">Semua tugas sudah dinilai!</div>
    </div>
    @endforelse
</div>
</div>

{{-- Daftar Tugas --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem">Tugas yang Dibuat</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">Semua tugas yang pernah kamu buat</div>
        </div>
        <a href="{{ route('guru.tugas.create') }}" style="font-size:.8rem;font-weight:600;padding:7px 14px;border-radius:8px;background:linear-gradient(135deg,#059669,#047857);color:#ffffff;text-decoration:none">
            + Buat Tugas
        </a>
    </div>

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
                @foreach(['Judul Tugas','Kelas','Deadline','Pengumpulan','Status','Aksi'] as $h)
                <th style="padding:10px 14px;text-align:left;font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;white-space:nowrap">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($daftarTugas as $t)
            @php
                $dl       = $t->deadline;
                $daysLeft = (int) now()->diffInDays($dl, false);
                $isPast   = $dl->isPast();
            @endphp
            <tr style="border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s"
                onmouseover="this.style.background='#F8FAFB'" onmouseout="this.style.background='transparent'">
                <td style="padding:12px 14px">
                    <div style="font-size:.875rem;font-weight:600">{{ $t->judul }}</div>
                    <div style="font-size:.72rem;color:#64748B;margin-top:2px">{{ $t->mata_pelajaran }}</div>
                </td>
                <td style="padding:12px 14px;font-size:.875rem;color:#475569">{{ $t->kelas }}</td>
                <td style="padding:12px 14px">
                    <div style="font-size:.85rem;color:{{ $isPast ? '#EF4444' : ($daysLeft <= 2 ? '#fb923c' : '#475569') }}">
                        {{ $dl->format('d M Y') }}
                    </div>
                    <div style="font-size:.7rem;color:{{ $isPast ? '#EF4444' : '#94A3B8' }}">
                        {{ $isPast ? 'Sudah lewat' : $daysLeft.' hari lagi' }}
                    </div>
                </td>
                <td style="padding:12px 14px">
                    <div style="font-size:.875rem;font-weight:600;color:#0D9488">{{ $t->pengumpulan_count }}</div>
                    <div style="font-size:.7rem;color:#94A3B8">pengumpulan</div>
                </td>
                <td style="padding:12px 14px">
                    @if($t->status === 'aktif')
                        <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(5,150,105,.12);color:#059669;border:1px solid rgba(5,150,105,.25)">Aktif</span>
                    @elseif($t->status === 'selesai')
                        <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(13,148,136,.12);color:#0D9488;border:1px solid rgba(13,148,136,.25)">Selesai</span>
                    @else
                        <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:#F8FAFB;color:#64748B;border:1px solid #D1D9E0">Draft</span>
                    @endif
                </td>
                <td style="padding:12px 14px">
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('guru.tugas.pengumpulan', $t) }}" style="font-size:.75rem;padding:4px 10px;border-radius:6px;background:rgba(13,148,136,.12);color:#0D9488;border:1px solid rgba(13,148,136,.2);text-decoration:none">Detail</a>
                        <a href="{{ route('guru.tugas.edit', $t) }}" style="font-size:.75rem;padding:4px 10px;border-radius:6px;background:rgba(5,150,105,.1);color:#059669;border:1px solid rgba(5,150,105,.2);text-decoration:none">Edit</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding:40px;text-align:center;color:#94A3B8">
                    <div style="font-size:2rem;margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>"/></svg></div>
                    <div style="font-size:.875rem">Belum ada tugas yang dibuat</div>
                    <a href="{{ route('guru.tugas.create') }}" style="display:inline-block;margin-top:12px;font-size:.8rem;padding:7px 16px;border-radius:8px;background:rgba(5,150,105,.12);color:#059669;border:1px solid rgba(5,150,105,.2);text-decoration:none">
                        Buat Tugas Pertama
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
