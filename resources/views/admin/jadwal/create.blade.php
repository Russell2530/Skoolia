@extends('layouts.dashboard')
@section('title','Tambah Jadwal — Skoolia')
@section('page-title','Tambah Jadwal')
@section('page-subtitle','Buat jadwal pelajaran baru')

@section('content')
<div style="display:flex;justify-content:center"><div style="width:100%;max-width:580px">
    <a href="{{ route('admin.jadwal.index') }}" style="color:rgba(255,255,255,.5);font-size:.875rem;text-decoration:none;display:inline-flex;align-items:center;gap:4px;margin-bottom:20px">
        &#x2190; Kembali ke Jadwal
    </a>

    <div class="card" style="padding:32px">
        @if($errors->any())
        <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;border-radius:10px;padding:12px 16px;font-size:.875rem;margin-bottom:20px">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('admin.jadwal.store') }}" method="POST" style="display:flex;flex-direction:column;gap:16px">
            @csrf

            <div style="display:flex;flex-direction:column;gap:6px">
                <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Guru *</label>
                <select name="guru_id" required style="background:#111E4A;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                    onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($guruList as $g)
                    <option value="{{ $g->id }}" {{ old('guru_id')==$g->id?'selected':'' }}>
                        {{ $g->name }} {{ $g->mata_pelajaran ? '('.$g->mata_pelajaran.')' : '' }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Mata Pelajaran *</label>
                    <input type="text" name="nama_pelajaran" value="{{ old('nama_pelajaran') }}" required placeholder="e.g. Matematika"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Kelas *</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" required placeholder="e.g. X IPA 1"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:6px">
                <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Hari *</label>
                <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:6px">
                    @foreach($hariList as $h)
                    <label style="cursor:pointer">
                        <input type="radio" name="hari" value="{{ $h }}" class="sr-only" {{ old('hari')===$h?'checked':'' }}>
                        <div class="hari-opt" style="text-align:center;padding:8px 4px;border-radius:8px;font-size:.8rem;font-weight:600;border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.5);transition:all .2s;cursor:pointer;
                            {{ old('hari')===$h ? 'background:rgba(77,184,232,.15);border-color:rgba(77,184,232,.4);color:#4DB8E8' : '' }}">
                            {{ $h }}
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Jam Mulai *</label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai','07:00') }}" required
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none;color-scheme:dark"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Jam Selesai *</label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai','08:00') }}" required
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none;color-scheme:dark"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
            </div>

            <div style="display:flex;gap:10px;padding-top:8px">
                <button type="submit" style="flex:1;background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;font-weight:700;padding:12px;border-radius:10px;border:none;cursor:pointer;font-size:.9rem">
                    Simpan Jadwal
                </button>
                <a href="{{ route('admin.jadwal.index') }}" style="padding:12px 20px;border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.7);border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:500">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div></div>

<script>
document.querySelectorAll('input[name="hari"]').forEach(r => {
    r.addEventListener('change', function() {
        document.querySelectorAll('.hari-opt').forEach(el => {
            el.style.background = '';
            el.style.borderColor = 'rgba(255,255,255,.1)';
            el.style.color = 'rgba(255,255,255,.5)';
        });
        const opt = this.closest('label').querySelector('.hari-opt');
        opt.style.background = 'rgba(77,184,232,.15)';
        opt.style.borderColor = 'rgba(77,184,232,.4)';
        opt.style.color = '#4DB8E8';
    });
});
</script>
@endsection