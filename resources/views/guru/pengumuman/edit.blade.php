@extends('layouts.dashboard')
@section('title','Edit Pengumuman — Skoolia')
@section('page-title','Edit Pengumuman')
@section('page-subtitle','Perbarui isi pengumuman')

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

<div style="display:flex;justify-content:center">
<div style="width:100%;max-width:720px">
    <form action="{{ route('guru.pengumuman.update', $pengumuman) }}" method="POST">
        @csrf @method('PUT')
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:32px;display:flex;flex-direction:column;gap:20px">

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Judul Pengumuman <span style="color:#EF4444">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $pengumuman->judul) }}" required
                       style="width:100%;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;box-sizing:border-box"
                       onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
            </div>

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Isi Pengumuman <span style="color:#EF4444">*</span></label>
                <textarea name="isi" rows="6" required
                          style="width:100%;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;resize:vertical;box-sizing:border-box"
                          onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">{{ old('isi', $pengumuman->isi) }}</textarea>
            </div>

            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Target Penerima</label>
                    <select name="target_kelas" style="width:100%;background:#0F766E;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#ffffff;font-size:.9rem;outline:none;box-sizing:border-box">
                        <option value="semua" {{ old('target_kelas',$pengumuman->target_kelas)==='semua'?'selected':'' }}><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:3px"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>Semua Kelas</option>
                        @foreach($kelasList as $kelas)
                        <option value="{{ $kelas }}" {{ old('target_kelas',$pengumuman->target_kelas)===$kelas?'selected':'' }}><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:3px"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Kelas {{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Prioritas</label>
                    <div style="display:flex;flex-direction:column;gap:8px;margin-top:4px">
                        @foreach(['normal'=>['label'=>'Normal','color'=>'#0D9488','bg'=>'rgba(13,148,136,.12)'],'penting'=>['label'=>'Penting','color'=>'#F59E0B','bg'=>'rgba(245,158,11,.12)'],'mendesak'=>['label'=>'Mendesak','color'=>'#EF4444','bg'=>'rgba(239,68,68,.12)']] as $val => $opt)
                        @php $checked = old('prioritas', $pengumuman->prioritas) === $val; @endphp
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:8px 12px;border-radius:8px;border:1px solid {{ $checked ? $opt['color'].'55' : '#E8ECF0' }};background:{{ $checked ? $opt['bg'] : 'transparent' }}"
                               id="label_{{ $val }}" onclick="selectPrioritas('{{ $val }}')">
                            <input type="radio" name="prioritas" value="{{ $val }}" {{ $checked?'checked':'' }}
                                   style="accent-color:{{ $opt['color'] }}" onchange="selectPrioritas('{{ $val }}')">
                            <span style="font-size:.875rem;font-weight:600;color:{{ $opt['color'] }}">{{ $opt['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid rgba(0,0,0,0.04)">
                <button type="submit" style="background:linear-gradient(135deg,#0D9488,#3A9DC8);color:#ffffff;font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('guru.pengumuman.index') }}" style="padding:11px 20px;border-radius:10px;background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;text-decoration:none;font-size:.9rem">Batal</a>
            </div>
        </div>
    </form>
</div>
</div>

<script>
const colors = { normal:'#0D9488', penting:'#F59E0B', mendesak:'#EF4444' };
const bgs    = { normal:'rgba(13,148,136,.12)', penting:'rgba(245,158,11,.12)', mendesak:'rgba(239,68,68,.12)' };
function selectPrioritas(val) {
    ['normal','penting','mendesak'].forEach(v => {
        const el = document.getElementById('label_'+v);
        if (v === val) {
            el.style.borderColor = colors[v]+'88';
            el.style.background  = bgs[v];
        } else {
            el.style.borderColor = '#F1F5F9';
            el.style.background  = 'transparent';
        }
    });
}
</script>
@endsection
