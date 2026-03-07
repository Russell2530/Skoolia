@extends('layouts.dashboard')
@section('title','Buat Tugas — Skoolia')
@section('page-title','Buat Tugas Baru')
@section('page-subtitle','Isi detail tugas untuk siswa')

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
    <form action="{{ route('guru.tugas.store') }}" method="POST">
        @csrf
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:32px;display:flex;flex-direction:column;gap:20px">

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Judul Tugas <span style="color:#EF4444">*</span></label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Latihan Soal BAB 3 — Turunan"
                       style="width:100%;background:#F1F5F9;border:1px solid {{ $errors->has('judul') ? '#EF4444' : '#E2E8F0' }};border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;box-sizing:border-box"
                       onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                @error('judul') <p style="color:#EF4444;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Mata Pelajaran <span style="color:#EF4444">*</span></label>
                    <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}" required placeholder="Matematika"
                           style="width:100%;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;box-sizing:border-box"
                           onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                    @error('mata_pelajaran') <p style="color:#EF4444;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Kelas <span style="color:#EF4444">*</span></label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" required placeholder="X IPA 1"
                           style="width:100%;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;box-sizing:border-box"
                           onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                    @error('kelas') <p style="color:#EF4444;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Deskripsi / Instruksi</label>
                <textarea name="deskripsi" rows="5" placeholder="Jelaskan instruksi tugas secara detail..."
                          style="width:100%;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;resize:vertical;box-sizing:border-box"
                          onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Deadline <span style="color:#EF4444">*</span></label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" required
                           style="width:100%;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;box-sizing:border-box;color-scheme:dark"
                           onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                    @error('deadline') <p style="color:#EF4444;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Status</label>
                    <select name="status" style="width:100%;background:#0F766E;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#ffffff;font-size:.9rem;outline:none;box-sizing:border-box">
                        <option value="aktif" {{ old('status')==='aktif'?'selected':'' }}>Aktif (langsung terlihat siswa)</option>
                        <option value="draft" {{ old('status')==='draft'?'selected':'' }}>Draft (simpan dulu)</option>
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid rgba(0,0,0,0.04)">
                <button type="submit" style="background:linear-gradient(135deg,#059669,#047857);color:#ffffff;font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:pointer">Buat Tugas</button>
                <a href="{{ route('guru.tugas.index') }}" style="padding:11px 20px;border-radius:10px;background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;text-decoration:none;font-size:.9rem">Batal</a>
            </div>
        </div>
    </form>
</div>
</div>
@endsection
