@extends('layouts.dashboard')
@section('title','Buat Tugas — Skoolia')
@section('page-title','Buat Tugas Baru')
@section('page-subtitle','Isi detail tugas untuk siswa')

@section('content')
<div style="display:flex;justify-content:center">
<div style="width:100%;max-width:720px">
    <form action="{{ route('guru.tugas.store') }}" method="POST">
        @csrf
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:32px;display:flex;flex-direction:column;gap:20px">

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Judul Tugas <span style="color:#f87171">*</span></label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Latihan Soal BAB 3 — Turunan"
                       style="width:100%;background:rgba(255,255,255,.05);border:1px solid {{ $errors->has('judul') ? '#f87171' : 'rgba(255,255,255,.1)' }};border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box"
                       onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                @error('judul') <p style="color:#f87171;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Mata Pelajaran <span style="color:#f87171">*</span></label>
                    <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}" required placeholder="Matematika"
                           style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box"
                           onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                    @error('mata_pelajaran') <p style="color:#f87171;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Kelas <span style="color:#f87171">*</span></label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" required placeholder="X IPA 1"
                           style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box"
                           onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                    @error('kelas') <p style="color:#f87171;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Deskripsi / Instruksi</label>
                <textarea name="deskripsi" rows="5" placeholder="Jelaskan instruksi tugas secara detail..."
                          style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;resize:vertical;box-sizing:border-box"
                          onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Deadline <span style="color:#f87171">*</span></label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" required
                           style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box;color-scheme:dark"
                           onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                    @error('deadline') <p style="color:#f87171;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Status</label>
                    <select name="status" style="width:100%;background:#111E4A;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box">
                        <option value="aktif" {{ old('status')==='aktif'?'selected':'' }}>Aktif (langsung terlihat siswa)</option>
                        <option value="draft" {{ old('status')==='draft'?'selected':'' }}>Draft (simpan dulu)</option>
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid rgba(255,255,255,.07)">
                <button type="submit" style="background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:pointer">Buat Tugas</button>
                <a href="{{ route('guru.tugas.index') }}" style="padding:11px 20px;border-radius:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);text-decoration:none;font-size:.9rem">Batal</a>
            </div>
        </div>
    </form>
</div>
</div>
@endsection
