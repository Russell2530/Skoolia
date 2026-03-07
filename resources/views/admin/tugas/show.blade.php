@extends('layouts.dashboard')
@section('title','Detail Tugas — Skoolia')
@section('page-title','Detail Tugas')
@section('page-subtitle','Pantau pengumpulan siswa')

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

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

    {{-- Kiri --}}
    <div>
        {{-- Info tugas --}}
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:28px;margin-bottom:20px">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:18px">
                <div>
                    <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1.2rem;margin-bottom:6px">{{ $tuga->judul }}</h2>
                    <div style="font-size:.85rem;color:#0D9488">{{ $tuga->mata_pelajaran }} — Kelas {{ $tuga->kelas }}</div>
                </div>
                @if($tuga->status === 'aktif')
                    <span style="background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.25);color:#059669;padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;white-space:nowrap">Aktif</span>
                @elseif($tuga->status === 'selesai')
                    <span style="background:rgba(13,148,136,.1);border:1px solid rgba(13,148,136,.25);color:#0D9488;padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;white-space:nowrap">Selesai</span>
                @else
                    <span style="background:#F8FAFB;border:1px solid #D1D9E0;color:#64748B;padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;white-space:nowrap">Draft</span>
                @endif
            </div>

            @if($tuga->deskripsi)
            <p style="color:#475569;font-size:.875rem;line-height:1.7;padding:14px;background:#F8FAFB;border-radius:10px;border:1px solid #E8ECF0;margin-bottom:16px">
                {{ $tuga->deskripsi }}
            </p>
            @endif

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px">
                <div style="padding:12px;background:#F8FAFB;border-radius:10px;border:1px solid #E8ECF0">
                    <div style="font-size:.68rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">Guru</div>
                    <div style="font-size:.875rem;font-weight:600">{{ $tuga->guru->name ?? '-' }}</div>
                </div>
                <div style="padding:12px;background:#F8FAFB;border-radius:10px;border:1px solid #E8ECF0">
                    <div style="font-size:.68rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">Deadline</div>
                    <div style="font-size:.875rem;font-weight:600;color:{{ $tuga->isDeadlinePassed() ? '#EF4444' : '#059669' }}">{{ $tuga->deadline->format('d M Y') }}</div>
                </div>
                <div style="padding:12px;background:#F8FAFB;border-radius:10px;border:1px solid #E8ECF0">
                    <div style="font-size:.68rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px">Dikumpulkan</div>
                    <div style="font-size:.875rem;font-weight:600;color:#0D9488">{{ $tuga->pengumpulan->count() }} siswa</div>
                </div>
            </div>
        </div>

        {{-- Tabel pengumpulan --}}
        <div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:16px;overflow:hidden">
            <div style="padding:16px 20px;border-bottom:1px solid rgba(0,0,0,0.04)">
                <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem">Daftar Pengumpulan</span>
            </div>
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="border-bottom:1px solid #E8ECF0">
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em">Siswa</th>
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em">Dikumpulkan</th>
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em">Status</th>
                        <th style="padding:12px 20px;text-align:left;font-size:.72rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tuga->pengumpulan as $p)
                    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
                        <td style="padding:12px 20px;font-size:.875rem;font-weight:600">{{ $p->siswa->name ?? '-' }}</td>
                        <td style="padding:12px 20px;font-size:.8rem;color:#64748B">{{ $p->dikumpulkan_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td style="padding:12px 20px">
                            @if($p->status === 'dinilai')
                                <span style="background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.2);color:#059669;padding:2px 8px;border-radius:10px;font-size:.7rem">Dinilai</span>
                            @else
                                <span style="background:rgba(13,148,136,.1);border:1px solid rgba(13,148,136,.2);color:#0D9488;padding:2px 8px;border-radius:10px;font-size:.7rem">Dikumpulkan</span>
                            @endif
                        </td>
                        <td style="padding:12px 20px;font-size:.875rem;font-weight:700;color:{{ $p->nilai !== null ? '#059669' : '#94A3B8' }}">
                            {{ $p->nilai ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding:32px;text-align:center;color:#94A3B8;font-size:.875rem">Belum ada yang mengumpulkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sidebar --}}
    <div style="display:flex;flex-direction:column;gap:14px">
        @php
            $totalSiswa   = $siswaDiKelas->count();
            $sudahKumpul  = $tuga->pengumpulan->count();
            $belumKumpul  = max(0, $totalSiswa - $sudahKumpul);
            $sudahDinilai = $tuga->pengumpulan->where('status','dinilai')->count();
            $pct          = $totalSiswa > 0 ? round($sudahKumpul / $totalSiswa * 100) : 0;
        @endphp
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:20px">
            <div style="font-size:.7rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:14px">Statistik</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:2rem;color:#059669;margin-bottom:2px">{{ $pct }}%</div>
            <div style="font-size:.8rem;color:#64748B;margin-bottom:12px">Sudah mengumpulkan</div>
            <div style="height:6px;background:#F8FAFB;border-radius:100px;overflow:hidden;margin-bottom:16px">
                <div style="height:100%;border-radius:100px;background:linear-gradient(90deg,#0D9488,#059669);width:{{ $pct }}%"></div>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:#64748B">Total siswa</span><span style="font-weight:600">{{ $totalSiswa }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:#64748B">Sudah kumpul</span><span style="font-weight:600;color:#0D9488">{{ $sudahKumpul }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:#64748B">Belum kumpul</span><span style="font-weight:600;color:#EF4444">{{ $belumKumpul }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:.82rem"><span style="color:#64748B">Sudah dinilai</span><span style="font-weight:600;color:#059669">{{ $sudahDinilai }}</span></div>
            </div>
        </div>
        <a href="{{ route('admin.tugas.index') }}" style="display:block;text-align:center;padding:11px;border-radius:10px;background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;text-decoration:none;font-size:.875rem;font-weight:600">← Kembali</a>
    </div>
</div>
@endsection
