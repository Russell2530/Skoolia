@extends('layouts.dashboard')
@section('title','Pengumpulan Tugas — Skoolia')
@section('page-title','Pengumpulan Tugas')
@section('page-subtitle', $tuga->judul)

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


<div style="background:rgba(13,148,136,.07);border:1px solid rgba(13,148,136,.15);border-radius:12px;padding:16px 20px;display:flex;align-items:center;gap:16px;margin-bottom:20px">
    <div style="flex:1">
        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1rem;margin-bottom:4px">{{ $tuga->judul }}</div>
        <div style="font-size:.8rem;color:#64748B">{{ $tuga->mata_pelajaran }} · Kelas {{ $tuga->kelas }} · Deadline: {{ $tuga->deadline->format('d M Y') }}</div>
    </div>
    <a href="{{ route('guru.tugas.index') }}" style="font-size:.8rem;padding:7px 16px;border-radius:8px;background:#F1F5F9;color:#475569;border:1px solid #E2E8F0;text-decoration:none;white-space:nowrap">← Kembali</a>
</div>

<div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:16px;overflow:hidden">
    <div style="padding:16px 20px;border-bottom:1px solid rgba(0,0,0,0.04)">
        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700">Daftar Pengumpulan ({{ $tuga->pengumpulan->count() }})</span>
    </div>

    @forelse($tuga->pengumpulan as $p)
    <div style="border-bottom:1px solid #F1F5F9;padding:20px 24px">
        <div style="display:flex;align-items:flex-start;gap:14px">
            <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#059669,#0D9488);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;flex-shrink:0">
                {{ strtoupper(substr($p->siswa->name ?? '?', 0, 1)) }}
            </div>
            <div style="flex:1">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;flex-wrap:wrap">
                    <span style="font-weight:600;font-size:.9rem">{{ $p->siswa->name ?? '—' }}</span>
                    @if($p->status === 'dinilai')
                        <span style="background:rgba(5,150,105,.1);border:1px solid rgba(5,150,105,.2);color:#059669;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">DINILAI</span>
                    @else
                        <span style="background:rgba(13,148,136,.1);border:1px solid rgba(13,148,136,.2);color:#0D9488;padding:2px 8px;border-radius:10px;font-size:.68rem;font-weight:700">DIKUMPULKAN</span>
                    @endif
                    <span style="font-size:.75rem;color:#94A3B8">{{ $p->dikumpulkan_at?->format('d M Y, H:i') }}</span>
                </div>

                @if($p->catatan)
                <div style="font-size:.85rem;color:#475569;padding:10px 14px;background:#FFFFFF;border-radius:8px;border:1px solid #E8ECF0;margin-bottom:12px">
                    {{ $p->catatan }}
                </div>
                @endif

                <form action="{{ route('guru.tugas.nilai', $p) }}" method="POST" style="display:flex;align-items:flex-end;gap:10px;flex-wrap:wrap">
                    @csrf @method('PATCH')
                    <div>
                        <label style="display:block;font-size:.7rem;color:#94A3B8;margin-bottom:4px">Nilai (0–100)</label>
                        <input type="number" name="nilai" value="{{ $p->nilai }}" min="0" max="100" placeholder="—"
                               style="width:80px;background:#F1F5F9;border:1px solid #D1D9E0;border-radius:8px;padding:7px 12px;color:#1E293B;font-size:.9rem;font-weight:700;outline:none;text-align:center">
                    </div>
                    <div style="flex:1;min-width:180px">
                        <label style="display:block;font-size:.7rem;color:#94A3B8;margin-bottom:4px">Feedback (opsional)</label>
                        <input type="text" name="feedback" value="{{ $p->feedback }}" placeholder="Komentar untuk siswa..."
                               style="width:100%;background:#F1F5F9;border:1px solid #D1D9E0;border-radius:8px;padding:7px 12px;color:#1E293B;font-size:.85rem;outline:none;box-sizing:border-box">
                    </div>
                    <button type="submit" style="background:linear-gradient(135deg,#059669,#047857);color:#ffffff;font-weight:700;font-size:.82rem;padding:8px 18px;border-radius:8px;border:none;cursor:pointer;white-space:nowrap">
                        {{ $p->status === 'dinilai' ? 'Update Nilai' : 'Beri Nilai' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="padding:48px;text-align:center;color:#94A3B8;font-size:.9rem">
        Belum ada siswa yang mengumpulkan.
    </div>
    @endforelse
</div>

@endsection
