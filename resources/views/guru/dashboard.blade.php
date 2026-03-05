@extends('layouts.dashboard')
@section('title','Dashboard Guru — Skoolia')
@section('page-title','Dashboard Guru')
@section('page-subtitle','Selamat datang, ' . auth()->user()->name . '!')

@section('content')

{{-- STAT CARDS --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px">
@foreach([
    ['icon'=>'&#x1F4DA;','label'=>'Tugas Dibuat',    'value'=>$totalTugas,       'color'=>'#4DB8E8','bg'=>'rgba(77,184,232,0.12)'],
    ['icon'=>'&#x23F3;',  'label'=>'Belum Dinilai',  'value'=>$totalBelumDinilai, 'color'=>'#F59E0B','bg'=>'rgba(245,158,11,0.12)'],
    ['icon'=>'&#x2705;',  'label'=>'Sudah Dinilai',  'value'=>$totalSudahDinilai, 'color'=>'#7ED321','bg'=>'rgba(126,211,33,0.12)'],
] as $s)
<div class="card" style="padding:20px;transition:transform .2s,box-shadow .2s"
    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,.3)'"
    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
    <div style="width:44px;height:44px;border-radius:12px;background:{{ $s['bg'] }};display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:14px">
        {!! $s['icon'] !!}
    </div>
    <div style="font-family:Sora,sans-serif;font-weight:800;font-size:2rem;color:{{ $s['color'] }}">{{ $s['value'] }}</div>
    <div style="font-size:.85rem;color:rgba(255,255,255,.5);margin-top:4px">{{ $s['label'] }}</div>
</div>
@endforeach
</div>

{{-- ROW 2: Jadwal + Belum Dinilai --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">

{{-- Jadwal Hari Ini --}}
<div class="card" style="padding:24px">
    <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">Jadwal Mengajar Hari Ini</div>
    <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-bottom:16px">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>

    @forelse($jadwalHariIni as $j)
    @php
        $mulai    = \Carbon\Carbon::parse($j->jam_mulai);
        $selesai  = \Carbon\Carbon::parse($j->jam_selesai);
        $aktif    = now()->between($mulai, $selesai);
    @endphp
    <div style="display:flex;gap:12px;align-items:start;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.05)">
        <div style="flex-shrink:0;text-align:center;min-width:48px">
            <div style="font-size:.72rem;font-weight:700;color:{{ $aktif ? '#7ED321' : '#4DB8E8' }}">{{ substr($j->jam_mulai,0,5) }}</div>
            <div style="font-size:.65rem;color:rgba(255,255,255,.3);margin:2px 0">|</div>
            <div style="font-size:.72rem;color:rgba(255,255,255,.4)">{{ substr($j->jam_selesai,0,5) }}</div>
        </div>
        <div style="width:2px;min-height:44px;border-radius:4px;background:{{ $aktif ? 'linear-gradient(180deg,#7ED321,#4DB8E8)' : 'linear-gradient(180deg,#4DB8E8,#7ED321)' }};flex-shrink:0"></div>
        <div style="flex:1">
            <div style="font-size:.9rem;font-weight:600">{{ $j->nama_pelajaran }}</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:3px">
                Kelas {{ $j->kelas }}{{ $j->ruang ? ' · 🏫 '.$j->ruang : '' }}
            </div>
            @if($aktif)
            <span style="display:inline-block;margin-top:4px;font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:10px;background:rgba(126,211,33,.15);color:#7ED321;border:1px solid rgba(126,211,33,.3)">🟢 Berlangsung</span>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,.3)">
        <div style="font-size:2.5rem;margin-bottom:8px">📅</div>
        <div style="font-size:.875rem">Tidak ada jadwal mengajar hari ini</div>
        <div style="font-size:.75rem;margin-top:4px;color:rgba(255,255,255,.2)">Selamat beristirahat!</div>
    </div>
    @endforelse
</div>

{{-- Tugas Belum Dinilai --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <div>
            <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem">Belum Dinilai</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">Perlu perhatian segera</div>
        </div>
        @if($totalBelumDinilai > 0)
        <span style="font-size:.75rem;font-weight:700;padding:4px 10px;border-radius:20px;background:rgba(245,158,11,.15);color:#F59E0B;border:1px solid rgba(245,158,11,.3)">
            {{ $totalBelumDinilai }} pengumpulan
        </span>
        @endif
    </div>

    @forelse($tugasBelumDinilai as $t)
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.05)">
        <div style="width:36px;height:36px;border-radius:10px;background:rgba(245,158,11,.12);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0">⏳</div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $t->judul }}</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">
                Kelas {{ $t->kelas }} · {{ $t->pengumpulan_count }} pengumpulan menunggu
            </div>
        </div>
        <a href="{{ route('guru.tugas.pengumpulan', $t) }}" style="font-size:.75rem;padding:5px 10px;border-radius:7px;background:rgba(245,158,11,.12);color:#F59E0B;border:1px solid rgba(245,158,11,.2);text-decoration:none;flex-shrink:0;white-space:nowrap">
            Nilai →
        </a>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,.3)">
        <div style="font-size:2.5rem;margin-bottom:8px">✅</div>
        <div style="font-size:.875rem">Semua tugas sudah dinilai!</div>
    </div>
    @endforelse
</div>
</div>

{{-- Daftar Tugas --}}
<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div>
            <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem">Tugas yang Dibuat</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">Semua tugas yang pernah kamu buat</div>
        </div>
        <a href="{{ route('guru.tugas.create') }}" style="font-size:.8rem;font-weight:600;padding:7px 14px;border-radius:8px;background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;text-decoration:none">
            + Buat Tugas
        </a>
    </div>

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
                @foreach(['Judul Tugas','Kelas','Deadline','Pengumpulan','Status','Aksi'] as $h)
                <th style="padding:10px 14px;text-align:left;font-size:.7rem;font-weight:700;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em;white-space:nowrap">{{ $h }}</th>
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
                onmouseover="this.style.background='rgba(255,255,255,.03)'" onmouseout="this.style.background='transparent'">
                <td style="padding:12px 14px">
                    <div style="font-size:.875rem;font-weight:600">{{ $t->judul }}</div>
                    <div style="font-size:.72rem;color:rgba(255,255,255,.4);margin-top:2px">{{ $t->mata_pelajaran }}</div>
                </td>
                <td style="padding:12px 14px;font-size:.875rem;color:rgba(255,255,255,.6)">{{ $t->kelas }}</td>
                <td style="padding:12px 14px">
                    <div style="font-size:.85rem;color:{{ $isPast ? '#f87171' : ($daysLeft <= 2 ? '#fb923c' : 'rgba(255,255,255,.7)') }}">
                        {{ $dl->format('d M Y') }}
                    </div>
                    <div style="font-size:.7rem;color:{{ $isPast ? '#f87171' : 'rgba(255,255,255,.3)' }}">
                        {{ $isPast ? 'Sudah lewat' : $daysLeft.' hari lagi' }}
                    </div>
                </td>
                <td style="padding:12px 14px">
                    <div style="font-size:.875rem;font-weight:600;color:#4DB8E8">{{ $t->pengumpulan_count }}</div>
                    <div style="font-size:.7rem;color:rgba(255,255,255,.35)">pengumpulan</div>
                </td>
                <td style="padding:12px 14px">
                    @if($t->status === 'aktif')
                        <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(126,211,33,.12);color:#7ED321;border:1px solid rgba(126,211,33,.25)">Aktif</span>
                    @elseif($t->status === 'selesai')
                        <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(77,184,232,.12);color:#4DB8E8;border:1px solid rgba(77,184,232,.25)">Selesai</span>
                    @else
                        <span style="font-size:.72rem;font-weight:600;padding:4px 9px;border-radius:6px;background:rgba(255,255,255,.07);color:rgba(255,255,255,.4);border:1px solid rgba(255,255,255,.12)">Draft</span>
                    @endif
                </td>
                <td style="padding:12px 14px">
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('guru.tugas.pengumpulan', $t) }}" style="font-size:.75rem;padding:4px 10px;border-radius:6px;background:rgba(77,184,232,.12);color:#4DB8E8;border:1px solid rgba(77,184,232,.2);text-decoration:none">Detail</a>
                        <a href="{{ route('guru.tugas.edit', $t) }}" style="font-size:.75rem;padding:4px 10px;border-radius:6px;background:rgba(126,211,33,.1);color:#7ED321;border:1px solid rgba(126,211,33,.2);text-decoration:none">Edit</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding:40px;text-align:center;color:rgba(255,255,255,.3)">
                    <div style="font-size:2rem;margin-bottom:8px">📚</div>
                    <div style="font-size:.875rem">Belum ada tugas yang dibuat</div>
                    <a href="{{ route('guru.tugas.create') }}" style="display:inline-block;margin-top:12px;font-size:.8rem;padding:7px 16px;border-radius:8px;background:rgba(126,211,33,.12);color:#7ED321;border:1px solid rgba(126,211,33,.2);text-decoration:none">
                        Buat Tugas Pertama
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
