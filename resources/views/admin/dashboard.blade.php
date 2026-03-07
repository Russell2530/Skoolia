@extends('layouts.dashboard')
@section('title','Dashboard Admin — Skoolia')
@section('page-title','Dashboard Admin')
@section('page-subtitle','Selamat datang kembali, ' . auth()->user()->name . '!')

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
<div class="rg-stat" style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px">
@foreach([
    ['icon'=>'users-guru','label'=>'Total Guru',  'value'=>$totalGuru,  'color'=>'#0D9488','bg'=>'rgba(13,148,136,0.12)'],
    ['icon'=>'graduation', 'label'=>'Total Siswa', 'value'=>$totalSiswa, 'color'=>'#059669','bg'=>'rgba(5,150,105,0.12)'],
    ['icon'=>'calendar', 'label'=>'Jadwal Aktif','value'=>$totalJadwal,'color'=>'#F59E0B','bg'=>'rgba(245,158,11,0.12)'],
    ['icon'=>'book', 'label'=>'Tugas Aktif', 'value'=>$totalTugas, 'color'=>'#818CF8','bg'=>'rgba(99,102,241,0.08)'],
] as $s)
<div class="card" style="padding:20px;transition:transform .2s,box-shadow .2s;cursor:default"
    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 12px 40px rgba(0,0,0,.3)'"
    onmouseout="this.style.transform='none';this.style.boxShadow='none'">
    <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:14px">
        <div style="width:44px;height:44px;border-radius:12px;background:{{ $s['bg'] }};display:flex;align-items:center;justify-content:center">
                    @switch($s['icon'])
                        @case('users-guru')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            @break
                        @case('graduation')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                            @break
                        @case('calendar')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            @break
                        @case('book')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                            @break
                        @case('bell')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                            @break
                        @default
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $s['color'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    @endswitch
                </div>
        <span style="font-size:.7rem;font-weight:600;padding:3px 8px;border-radius:6px;background:{{ $s['bg'] }};color:{{ $s['color'] }}">Live</span>
    </div>
    <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:2rem;color:{{ $s['color'] }}">{{ $s['value'] }}</div>
    <div style="font-size:.85rem;color:#64748B;margin-top:4px">{{ $s['label'] }}</div>
</div>
@endforeach
</div>

{{-- ROW 2: Chart + Jadwal Hari Ini --}}
<div class="rg-main" style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px">

<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem">Aktivitas 7 Hari Terakhir</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">Tugas masuk & selesai</div>
        </div>
        <div style="display:flex;gap:16px;font-size:.75rem">
            <span style="display:flex;align-items:center;gap:6px"><span style="width:10px;height:10px;border-radius:50%;background:#0D9488;display:inline-block"></span>Masuk</span>
            <span style="display:flex;align-items:center;gap:6px"><span style="width:10px;height:10px;border-radius:50%;background:#059669;display:inline-block"></span>Selesai</span>
        </div>
    </div>
    <canvas id="activityChart" height="100"></canvas>
</div>

<div class="card" style="padding:24px">
    <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">Jadwal Hari Ini</div>
    <div style="font-size:.75rem;color:#64748B;margin-bottom:16px">{{ now()->locale('id')->isoFormat('dddd, D MMMM') }}</div>
    @forelse($jadwalHariIni as $j)
    @php
        $mulai  = \Carbon\Carbon::parse($j->jam_mulai);
        $akhir  = \Carbon\Carbon::parse($j->jam_selesai);
        $aktif  = now()->between($mulai, $akhir);
    @endphp
    <div style="display:flex;gap:12px;align-items:start;padding:12px 0;border-bottom:1px solid #F1F5F9">
        <div style="width:3px;min-height:36px;border-radius:4px;background:{{ $aktif ? '#059669' : '#0D9488' }};flex-shrink:0;margin-top:2px"></div>
        <div style="flex:1">
            <div style="font-size:.875rem;font-weight:600">{{ $j->nama_pelajaran }}</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">
                {{ substr($j->jam_mulai,0,5) }} – {{ substr($j->jam_selesai,0,5) }} · Kelas {{ $j->kelas }}
            </div>
            <div style="font-size:.72rem;color:#94A3B8;margin-top:1px">{{ $j->guru->name ?? '-' }}</div>
            @if($aktif)
            <span style="display:inline-block;margin-top:3px;font-size:.65rem;font-weight:700;padding:1px 7px;border-radius:8px;background:rgba(5,150,105,.15);color:#059669"><svg width="8" height="8" viewBox="0 0 24 24" fill="#059669" stroke="none" style="display:inline;margin-right:3px"><circle cx="12" cy="12" r="10"/></svg>Berlangsung</span>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:#94A3B8">
        <div style="margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></div>
        <div style="font-size:.875rem">Belum ada jadwal</div>
    </div>
    @endforelse
</div>
</div>

{{-- ROW 3: Tugas + User --}}
<div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem">Tugas Terbaru</div>
        <a href="{{ route('admin.tugas.index') }}" style="font-size:.75rem;color:#0D9488">Lihat semua →</a>
    </div>
    @forelse($tugasTerbaru as $t)
    @php
        $daysLeft = (int) now()->startOfDay()->diffInDays($t->deadline->startOfDay(), false);
        $isPast   = $t->deadline->isPast();
    @endphp
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #F1F5F9">
        <div style="width:36px;height:36px;border-radius:10px;background:rgba(99,102,241,0.1);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $t->judul }}</div>
            <div style="font-size:.75rem;color:#64748B;margin-top:2px">
                {{ $t->mata_pelajaran }} · 
                <span style="color:{{ $isPast ? '#EF4444' : '#64748B' }}">
                    {{ $isPast ? 'Lewat' : $daysLeft.' hr lagi' }} ({{ $t->deadline->format('d M') }})
                </span>
            </div>
        </div>
        <span style="font-size:.72rem;font-weight:600;padding:3px 8px;border-radius:6px;flex-shrink:0;
            {{ $t->status==='aktif' ? 'background:rgba(5,150,105,.1);color:#059669;border:1px solid rgba(5,150,105,.2)' : 'background:#F8FAFB;color:#64748B;border:1px solid #D1D9E0' }}">
            {{ ucfirst($t->status) }}
        </span>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:#94A3B8">
        <div style="font-size:2rem;margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>"/></svg></div>
        <div style="font-size:.875rem">Belum ada tugas</div>
    </div>
    @endforelse
</div>

<div class="card" style="padding:24px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem">User Terbaru</div>
        <a href="{{ route('admin.users.index') }}" style="font-size:.75rem;color:#0D9488">Lihat semua →</a>
    </div>
    @forelse($userTerbaru as $u)
    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #F1F5F9">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#059669,#0D9488);display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;flex-shrink:0">
            {{ strtoupper(substr($u->name,0,1)) }}
        </div>
        <div style="flex:1;min-width:0">
            <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->name }}</div>
            <div style="font-size:.75rem;color:#64748B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->email }}</div>
        </div>
        <span style="font-size:.72rem;font-weight:600;padding:3px 8px;border-radius:6px;flex-shrink:0;
            {{ $u->role==='admin' ? 'background:rgba(13,148,136,.15);color:#0D9488;border:1px solid rgba(13,148,136,.25)' :
               ($u->role==='guru'  ? 'background:rgba(5,150,105,.15);color:#059669;border:1px solid rgba(5,150,105,.25)' :
                                     'background:#F1F5F9;color:#475569;border:1px solid #CBD5E1') }}">
            {{ $u->role_label ?? ucfirst($u->role) }}
        </span>
    </div>
    @empty
    <div style="text-align:center;padding:32px 0;color:#94A3B8">
        <div style="font-size:2rem;margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>"/></svg></div>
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
            { label:'Tugas Masuk',  data: @json($chartMasuk),   borderColor:'#0D9488', backgroundColor:'rgba(13,148,136,0.08)',  borderWidth:2, pointBackgroundColor:'#0D9488', pointRadius:4, fill:true, tension:0.4 },
            { label:'Tugas Selesai',data: @json($chartSelesai), borderColor:'#059669', backgroundColor:'rgba(5,150,105,0.06)', borderWidth:2, pointBackgroundColor:'#059669', pointRadius:4, fill:true, tension:0.4 },
        ]
    },
    options: {
        responsive:true,
        plugins: {
            legend:{display:false},
            tooltip:{ backgroundColor:'rgba(17,30,74,.95)', borderColor:'rgba(13,148,136,.3)', borderWidth:1, titleColor:'white', bodyColor:'#475569' }
        },
        scales: {
            x:{ grid:{color:'#F8FAFB'}, ticks:{color:'#64748B',font:{size:11}} },
            y:{ grid:{color:'#F8FAFB'}, ticks:{color:'#64748B',font:{size:11},stepSize:1}, beginAtZero:true }
        }
    }
});
</script>
@endpush
