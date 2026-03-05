@extends('layouts.dashboard')
@section('title','Dashboard Admin — Skoolia')
@section('page-title','Dashboard Admin')
@section('page-subtitle','Selamat datang kembali, ' . auth()->user()->name . '!')

@section('content')

{{-- STAT CARDS --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px">
@foreach([
    ['icon'=>'👨‍🏫','label'=>'Total Guru',  'value'=>$totalGuru,  'color'=>'#4DB8E8','bg'=>'rgba(77,184,232,0.12)'],
    ['icon'=>'🎓', 'label'=>'Total Siswa', 'value'=>$totalSiswa, 'color'=>'#7ED321','bg'=>'rgba(126,211,33,0.12)'],
    ['icon'=>'📅', 'label'=>'Jadwal Aktif','value'=>$totalJadwal,'color'=>'#F59E0B','bg'=>'rgba(245,158,11,0.12)'],
    ['icon'=>'📚', 'label'=>'Tugas Aktif', 'value'=>$totalTugas, 'color'=>'#A78BFA','bg'=>'rgba(167,139,250,0.12)'],
] as $s)
<div class="card" style="padding:20px;transition:transform .2s,box-shadow .2s;cursor:default"
    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,.3)'"
    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
    <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:14px">
        <div style="width:44px;height:44px;border-radius:12px;background:{{ $s['bg'] }};display:flex;align-items:center;justify-content:center;font-size:1.2rem">{{ $s['icon'] }}</div>
        <span style="font-size:.7rem;font-weight:600;padding:3px 8px;border-radius:6px;background:{{ $s['bg'] }};color:{{ $s['color'] }}">Live</span>
    </div>
    <div style="font-family:Sora,sans-serif;font-weight:800;font-size:2rem;color:{{ $s['color'] }}">{{ $s['value'] }}</div>
    <div style="font-size:.85rem;color:rgba(255,255,255,.5);margin-top:4px">{{ $s['label'] }}</div>
</div>
@endforeach
</div>

{{-- ROW 2: Chart + Jadwal Hari Ini --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px">

<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div>
            <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem">Aktivitas 7 Hari Terakhir</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">Tugas masuk & selesai</div>
        </div>
        <div style="display:flex;gap:16px;font-size:.75rem">
            <span style="display:flex;align-items:center;gap:6px"><span style="width:10px;height:10px;border-radius:50%;background:#4DB8E8;display:inline-block"></span>Masuk</span>
            <span style="display:flex;align-items:center;gap:6px"><span style="width:10px;height:10px;border-radius:50%;background:#7ED321;display:inline-block"></span>Selesai</span>
        </div>
    </div>
    <canvas id="activityChart" height="100"></canvas>
</div>

<div class="card" style="padding:24px">
    <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">Jadwal Hari Ini</div>
    <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-bottom:16px">{{ now()->locale('id')->isoFormat('dddd, D MMMM') }}</div>
    @forelse($jadwalHariIni as $j)
    @php
        $mulai  = \Carbon\Carbon::parse($j->jam_mulai);
        $akhir  = \Carbon\Carbon::parse($j->jam_selesai);
        $aktif  = now()->between($mulai, $akhir);
    @endphp
    <div style="display:flex;gap:12px;align-items:start;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.05)">
        <div style="width:3px;min-height:36px;border-radius:4px;background:{{ $aktif ? '#7ED321' : '#4DB8E8' }};flex-shrink:0;margin-top:2px"></div>
        <div style="flex:1">
            <div style="font-size:.875rem;font-weight:600">{{ $j->nama_pelajaran }}</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">
                {{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }} · Kelas {{ $j->kelas }}
            </div>
            <div style="font-size:.72rem;color:rgba(255,255,255,.3);margin-top:1px">{{ $j->guru->name ?? '-' }}</div>
            @if($aktif)
            <span style="display:inline-block;margin-top:3px;font-size:.65rem;font-weight:700;padding:1px 7px;border-radius:8px;background:rgba(126,211,33,.15);color:#7ED321">🟢 Berlangsung</span>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,.3)">
        <div style="font-size:2rem;margin-bottom:8px">📅</div>
        <div style="font-size:.875rem">Belum ada jadwal</div>
    </div>
    @endforelse
</div>
</div>

{{-- ROW 3: Tugas + User --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem">Tugas Terbaru</div>
        <a href="{{ route('admin.tugas.index') }}" style="font-size:.75rem;color:#4DB8E8">Lihat semua →</a>
    </div>
    @forelse($tugasTerbaru as $t)
    @php
        $daysLeft = (int) now()->startOfDay()->diffInDays($t->deadline->startOfDay(), false);
        $isPast   = $t->deadline->isPast();
    @endphp
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.05)">
        <div style="width:36px;height:36px;border-radius:10px;background:rgba(167,139,250,.15);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0">📚</div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $t->judul }}</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">
                {{ $t->mata_pelajaran }} · 
                <span style="color:{{ $isPast ? '#f87171' : 'rgba(255,255,255,.4)' }}">
                    {{ $isPast ? 'Lewat' : $daysLeft.' hr lagi' }} ({{ $t->deadline->format('d M') }})
                </span>
            </div>
        </div>
        <span style="font-size:.72rem;font-weight:600;padding:3px 8px;border-radius:6px;flex-shrink:0;
            {{ $t->status==='aktif' ? 'background:rgba(126,211,33,.1);color:#7ED321;border:1px solid rgba(126,211,33,.2)' : 'background:rgba(255,255,255,.07);color:rgba(255,255,255,.4);border:1px solid rgba(255,255,255,.12)' }}">
            {{ ucfirst($t->status) }}
        </span>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,.3)">
        <div style="font-size:2rem;margin-bottom:8px">📚</div>
        <div style="font-size:.875rem">Belum ada tugas</div>
    </div>
    @endforelse
</div>

<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div style="font-family:Sora,sans-serif;font-weight:700;font-size:1rem">User Terbaru</div>
        <a href="{{ route('admin.users.index') }}" style="font-size:.75rem;color:#4DB8E8">Lihat semua →</a>
    </div>
    @forelse($userTerbaru as $u)
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.05)">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#7ED321,#4DB8E8);display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;flex-shrink:0">
            {{ strtoupper(substr($u->name,0,1)) }}
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->name }}</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.4);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->email }}</div>
        </div>
        <span style="font-size:.72rem;font-weight:600;padding:3px 8px;border-radius:6px;flex-shrink:0;
            {{ $u->role==='admin' ? 'background:rgba(77,184,232,.15);color:#4DB8E8;border:1px solid rgba(77,184,232,.25)' :
               ($u->role==='guru'  ? 'background:rgba(126,211,33,.15);color:#7ED321;border:1px solid rgba(126,211,33,.25)' :
                                     'background:rgba(255,255,255,.08);color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.15)') }}">
            {{ $u->role_label ?? ucfirst($u->role) }}
        </span>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,.3)">
        <div style="font-size:2rem;margin-bottom:8px">👥</div>
        <div style="font-size:.875rem">Belum ada user</div>
    </div>
    @endforelse
</div>
</div>

@endsection

@push('scripts')
<script>
new Chart(document.getElementById('activityChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [
            { label:'Tugas Masuk',  data: @json($chartMasuk),   borderColor:'#4DB8E8', backgroundColor:'rgba(77,184,232,0.08)',  borderWidth:2, pointBackgroundColor:'#4DB8E8', pointRadius:4, fill:true, tension:0.4 },
            { label:'Tugas Selesai',data: @json($chartSelesai), borderColor:'#7ED321', backgroundColor:'rgba(126,211,33,0.06)', borderWidth:2, pointBackgroundColor:'#7ED321', pointRadius:4, fill:true, tension:0.4 },
        ]
    },
    options: {
        responsive:true,
        plugins: {
            legend:{display:false},
            tooltip:{ backgroundColor:'rgba(17,30,74,.95)', borderColor:'rgba(77,184,232,.3)', borderWidth:1, titleColor:'white', bodyColor:'rgba(255,255,255,.7)' }
        },
        scales: {
            x:{ grid:{color:'rgba(255,255,255,.04)'}, ticks:{color:'rgba(255,255,255,.4)',font:{size:11}} },
            y:{ grid:{color:'rgba(255,255,255,.04)'}, ticks:{color:'rgba(255,255,255,.4)',font:{size:11},stepSize:1}, beginAtZero:true }
        }
    }
});
</script>
@endpush
