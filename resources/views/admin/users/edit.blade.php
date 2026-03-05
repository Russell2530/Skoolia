@extends('layouts.dashboard')
@section('title','Edit User — Skoolia')
@section('page-title','Edit User')
@section('page-subtitle','Perbarui data akun ' . $user->name)

@section('content')
<div style="display:flex;justify-content:center"><div style="width:100%;max-width:640px">
    <a href="{{ route('admin.users.index') }}" style="color:rgba(255,255,255,.5);font-size:.875rem;text-decoration:none;display:inline-flex;align-items:center;gap:4px;margin-bottom:20px">← Kembali</a>

    <div class="card" style="padding:32px">
        <form action="{{ route('admin.users.update',$user) }}" method="POST" style="display:flex;flex-direction:column;gap:16px">
            @csrf @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name',$user->name) }}" required
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Email *</label>
                    <input type="email" name="email" value="{{ old('email',$user->email) }}" required
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" placeholder="Min. 8 karakter"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone',$user->phone) }}"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:6px">
                <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Role *</label>
                <select name="role" style="background:#111E4A;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none">
                    <option value="admin" {{ old('role',$user->role)==='admin'?'selected':'' }}>🛡️ Admin</option>
                    <option value="guru"  {{ old('role',$user->role)==='guru' ?'selected':'' }}>👨‍🏫 Guru</option>
                    <option value="siswa" {{ old('role',$user->role)==='siswa'?'selected':'' }}>🎓 Siswa</option>
                </select>
            </div>

            @if($user->role==='guru')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip',$user->nip) }}"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran',$user->mata_pelajaran) }}"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
            </div>
            @endif

            @if($user->role==='siswa')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">NIS</label>
                    <input type="text" name="nis" value="{{ old('nis',$user->nis) }}"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7)">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas',$user->kelas) }}"
                        style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 14px;color:white;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">
                </div>
            </div>
            @endif

            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1" {{ $user->is_active?'checked':'' }} style="width:16px;height:16px;accent-color:#7ED321">
                <span style="font-size:.875rem;color:rgba(255,255,255,.7)">Akun Aktif</span>
            </label>

            <div style="display:flex;gap:10px;padding-top:8px">
                <button type="submit" style="flex:1;background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;font-weight:700;padding:12px;border-radius:10px;border:none;cursor:pointer;font-size:.9rem">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index') }}" style="padding:12px 20px;border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.7);border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:500">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div></div>
@endsection