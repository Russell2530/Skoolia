@extends('layouts.dashboard')
@section('title','Edit Tugas — Skoolia')
@section('page-title','Edit Tugas')
@section('page-subtitle','Perbarui detail tugas')

@section('content')
<div style="display:flex;justify-content:center">
<div style="width:100%;max-width:720px">
    <form action="{{ route('guru.tugas.update', $tuga) }}" method="POST">
        @csrf @method('PUT')
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:32px;display:flex;flex-direction:column;gap:20px">

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Judul Tugas <span style="color:#f87171">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $tuga->judul) }}" required
                       style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box"
                       onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                @error('judul') <p style="color:#f87171;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Mata Pelajaran <span style="color:#f87171">*</span></label>
                    <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran', $tuga->mata_pelajaran) }}" required
                           style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box"
                           onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Kelas <span style="color:#f87171">*</span></label>
                    <input type="text" name="kelas" value="{{ old('kelas', $tuga->kelas) }}" required
                           style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box"
                           onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
            </div>

            <div>
                <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Deskripsi / Instruksi</label>
                <textarea name="deskripsi" rows="5"
                          style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;resize:vertical;box-sizing:border-box"
                          onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">{{ old('deskripsi', $tuga->deskripsi) }}</textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Deadline <span style="color:#f87171">*</span></label>
                    <input type="date" name="deadline" value="{{ old('deadline', $tuga->deadline->format('Y-m-d')) }}" required
                           style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box;color-scheme:dark"
                           onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div>
                    <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.6);margin-bottom:8px">Status</label>
                    <select name="status" style="width:100%;background:#111E4A;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;box-sizing:border-box">
                        <option value="aktif"   {{ old('status', $tuga->status)==='aktif'   ?'selected':'' }}>Aktif</option>
                        <option value="selesai" {{ old('status', $tuga->status)==='selesai' ?'selected':'' }}>Selesai</option>
                        <option value="draft"   {{ old('status', $tuga->status)==='draft'   ?'selected':'' }}>Draft</option>
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:10px;padding-top:8px;border-top:1px solid rgba(255,255,255,.07)">
                <button type="submit" style="background:linear-gradient(135deg,#4DB8E8,#3A9DC8);color:white;font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:pointer">Simpan Perubahan</button>
                <a href="{{ route('guru.tugas.index') }}" style="padding:11px 20px;border-radius:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);text-decoration:none;font-size:.9rem">Batal</a>
            </div>
        </div>
    </form>
</div>
</div>
@endsection
