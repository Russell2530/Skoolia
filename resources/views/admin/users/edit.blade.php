@extends('layouts.dashboard')
@section('title','Edit User — Skoolia')
@section('page-title','Edit User')
@section('page-subtitle','Perbarui data akun ' . $user->name)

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

<div style="display:flex;justify-content:center"><div style="width:100%;max-width:640px">
    <a href="{{ route('admin.users.index') }}" style="color:#64748B;font-size:.875rem;text-decoration:none;display:inline-flex;align-items:center;gap:4px;margin-bottom:20px">← Kembali</a>

    <div class="card" style="padding:32px">
        <form action="{{ route('admin.users.update',$user) }}" method="POST" style="display:flex;flex-direction:column;gap:16px">
            @csrf @method('PUT')

            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name',$user->name) }}" required
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Email *</label>
                    <input type="email" name="email" value="{{ old('email',$user->email) }}" required
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
            </div>

            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" placeholder="Min. 8 karakter"
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone',$user->phone) }}"
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:6px">
                <label style="font-size:.75rem;font-weight:600;color:#374151">Role *</label>
                <select name="role" style="background:#0F766E;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#ffffff;font-size:.875rem;outline:none">
                    <option value="admin" {{ old('role',$user->role)==='admin'?'selected':'' }}>Admin</option>
                    <option value="guru"  {{ old('role',$user->role)==='guru' ?'selected':'' }}>Guru</option>
                    <option value="siswa" {{ old('role',$user->role)==='siswa'?'selected':'' }}>Siswa</option>
                </select>
            </div>

            @if($user->role==='guru')
            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip',$user->nip) }}"
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran',$user->mata_pelajaran) }}"
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
            </div>
            @endif

            @if($user->role==='siswa')
            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">NIS</label>
                    <input type="text" name="nis" value="{{ old('nis',$user->nis) }}"
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas',$user->kelas) }}"
                        style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none"
                        onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
            </div>
            @endif

            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1" {{ $user->is_active?'checked':'' }} style="width:16px;height:16px;accent-color:#059669">
                <span style="font-size:.875rem;color:#374151">Akun Aktif</span>
            </label>

            <div style="display:flex;gap:10px;padding-top:8px">
                <button type="submit" style="flex:1;background:linear-gradient(135deg,#059669,#047857);color:#ffffff;font-weight:700;padding:12px;border-radius:10px;border:none;cursor:pointer;font-size:.9rem">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index') }}" style="padding:12px 20px;border:1px solid #CBD5E1;color:#374151;border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:500">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div></div>
@endsection