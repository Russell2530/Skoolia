@extends('layouts.dashboard')
@section('title','Tambah User — Skoolia')
@section('page-title','Tambah User')
@section('page-subtitle','Buat akun baru untuk guru, siswa, atau admin')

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

    <a href="{{ route('admin.users.index') }}"
       style="color:#64748B;font-size:.875rem;text-decoration:none;display:inline-flex;align-items:center;gap:6px;margin-bottom:20px">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        Kembali ke daftar user
    </a>

    @if($errors->any())
    <div style="background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.18);color:#EF4444;border-radius:10px;padding:12px 16px;font-size:.84rem;margin-bottom:18px;display:flex;align-items:flex-start;gap:8px">
        <svg width="15" height="15" style="flex-shrink:0;margin-top:1px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
        <ul style="margin:0;padding-left:14px">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="card" style="padding:32px">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid #F1F5F9">
            <div style="width:40px;height:40px;border-radius:10px;background:rgba(13,148,136,0.1);border:1px solid rgba(13,148,136,0.2);display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
            </div>
            <div>
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem;color:#0F172A">Akun Baru</div>
                <div style="font-size:.78rem;color:#94A3B8;margin-top:2px">Isi semua field yang bertanda *</div>
            </div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" style="display:flex;flex-direction:column;gap:18px">
            @csrf

            {{-- Nama & Email --}}
            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Nama Lengkap <span style="color:#EF4444">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="Contoh: Budi Santoso"
                           style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;transition:border-color .15s;font-family:'DM Sans',sans-serif"
                           onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                           onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Email <span style="color:#EF4444">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="user@sekolah.sch.id"
                           style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;transition:border-color .15s;font-family:'DM Sans',sans-serif"
                           onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                           onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                </div>
            </div>

            {{-- Password --}}
            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Password <span style="color:#EF4444">*</span></label>
                    <div style="position:relative">
                        <input type="password" name="password" id="pwd1" required
                               placeholder="Min. 8 karakter"
                               style="width:100%;background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 40px 10px 14px;color:#1E293B;font-size:.875rem;outline:none;transition:border-color .15s;font-family:'DM Sans',sans-serif"
                               onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                               onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                        <button type="button" onclick="var i=document.getElementById('pwd1');i.type=i.type==='password'?'text':'password'"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94A3B8;line-height:0">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Konfirmasi Password <span style="color:#EF4444">*</span></label>
                    <div style="position:relative">
                        <input type="password" name="password_confirmation" id="pwd2" required
                               placeholder="Ulangi password"
                               style="width:100%;background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 40px 10px 14px;color:#1E293B;font-size:.875rem;outline:none;transition:border-color .15s;font-family:'DM Sans',sans-serif"
                               onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                               onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                        <button type="button" onclick="var i=document.getElementById('pwd2');i.type=i.type==='password'?'text':'password'"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94A3B8;line-height:0">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Role & Phone --}}
            <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Role <span style="color:#EF4444">*</span></label>
                    <select name="role" id="roleSelect" onchange="toggleFields()"
                            style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;font-family:'DM Sans',sans-serif;cursor:pointer"
                            onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                        <option value="">— Pilih Role —</option>
                        <option value="admin" {{ old('role')==='admin'?'selected':'' }}>Administrator</option>
                        <option value="guru"  {{ old('role')==='guru' ?'selected':'' }}>Guru / Pengajar</option>
                        <option value="siswa" {{ old('role')==='siswa'?'selected':'' }}>Siswa / Peserta Didik</option>
                    </select>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           placeholder="+62 8xx-xxxx-xxxx"
                           style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;transition:border-color .15s;font-family:'DM Sans',sans-serif"
                           onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                           onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                </div>
            </div>

            {{-- Guru fields --}}
            <div id="guruFields" style="display:none;flex-direction:column;gap:18px">
                <div style="height:1px;background:#F1F5F9"></div>
                <div style="display:flex;align-items:center;gap:6px">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span style="font-size:.75rem;font-weight:700;color:#0D9488;text-transform:uppercase;letter-spacing:.07em">Data Guru</span>
                </div>
                <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                    <div style="display:flex;flex-direction:column;gap:6px">
                        <label style="font-size:.75rem;font-weight:600;color:#374151">NIP</label>
                        <input type="text" name="nip" value="{{ old('nip') }}"
                               placeholder="19XXXXXXXXXX"
                               style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;font-family:'DM Sans',sans-serif"
                               onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                               onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px">
                        <label style="font-size:.75rem;font-weight:600;color:#374151">Mata Pelajaran</label>
                        <input type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}"
                               placeholder="Matematika, Fisika, ..."
                               style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;font-family:'DM Sans',sans-serif"
                               onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                               onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                    </div>
                </div>
            </div>

            {{-- Siswa fields --}}
            <div id="siswaFields" style="display:none;flex-direction:column;gap:18px">
                <div style="height:1px;background:#F1F5F9"></div>
                <div style="display:flex;align-items:center;gap:6px">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    <span style="font-size:.75rem;font-weight:700;color:#0D9488;text-transform:uppercase;letter-spacing:.07em">Data Siswa</span>
                </div>
                <div class="rg-half" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                    <div style="display:flex;flex-direction:column;gap:6px">
                        <label style="font-size:.75rem;font-weight:600;color:#374151">NIS</label>
                        <input type="text" name="nis" value="{{ old('nis') }}"
                               placeholder="20240001"
                               style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;font-family:'DM Sans',sans-serif"
                               onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                               onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px">
                        <label style="font-size:.75rem;font-weight:600;color:#374151">Kelas</label>
                        <input type="text" name="kelas" value="{{ old('kelas') }}"
                               placeholder="X IPA 1"
                               style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;font-family:'DM Sans',sans-serif"
                               onfocus="this.style.borderColor='#0D9488';this.style.background='#fff'"
                               onblur="this.style.borderColor='#E2E8F0';this.style.background='#F8FAFB'">
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="font-size:.75rem;font-weight:600;color:#374151">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                           style="background:#F8FAFB;border:1px solid #E2E8F0;border-radius:9px;padding:10px 14px;color:#1E293B;font-size:.875rem;outline:none;font-family:'DM Sans',sans-serif"
                           onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
            </div>

            {{-- Status --}}
            <div style="padding:14px 16px;background:#F8FAFB;border:1px solid #E8ECF0;border-radius:9px;display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div style="font-size:.84rem;font-weight:600;color:#1E293B">Status Akun</div>
                    <div style="font-size:.75rem;color:#94A3B8;margin-top:2px">Aktifkan akun agar user bisa login</div>
                </div>
                <label style="position:relative;display:inline-block;width:42px;height:24px;cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active','1')==='1' ? 'checked' : '' }}
                           style="opacity:0;width:0;height:0" id="toggleActive">
                    <span onclick="var c=document.getElementById('toggleActive');c.checked=!c.checked;this.style.background=c.checked?'#0D9488':'#CBD5E1'"
                          id="toggleSpan"
                          style="position:absolute;inset:0;border-radius:24px;background:{{ old('is_active','1')==='1'?'#0D9488':'#CBD5E1' }};transition:background .2s">
                        <span style="position:absolute;width:18px;height:18px;background:white;border-radius:50%;top:3px;left:3px;transition:transform .2s;box-shadow:0 1px 3px rgba(0,0,0,0.2)"
                              id="toggleKnob"></span>
                    </span>
                </label>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:8px;border-top:1px solid #F1F5F9;margin-top:4px">
                <a href="{{ route('admin.users.index') }}"
                   style="padding:10px 20px;border-radius:9px;font-size:.875rem;font-weight:600;color:#64748B;border:1px solid #E2E8F0;background:white;text-decoration:none">
                    Batal
                </a>
                <button type="submit"
                        style="padding:10px 24px;border-radius:9px;font-size:.875rem;font-weight:700;color:white;background:linear-gradient(135deg,#0D9488,#0891B2);border:none;cursor:pointer;box-shadow:0 4px 14px rgba(13,148,136,0.25);font-family:'Plus Jakarta Sans',sans-serif;transition:all .2s;display:flex;align-items:center;gap:7px"
                        onmouseover="this.style.boxShadow='0 6px 20px rgba(13,148,136,0.4)';this.style.transform='translateY(-1px)'"
                        onmouseout="this.style.boxShadow='0 4px 14px rgba(13,148,136,0.25)';this.style.transform='none'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div></div>

@push('scripts')
<script>
function toggleFields() {
    var role = document.getElementById('roleSelect').value;
    var guru  = document.getElementById('guruFields');
    var siswa = document.getElementById('siswaFields');
    guru.style.display  = role === 'guru'  ? 'flex' : 'none';
    siswa.style.display = role === 'siswa' ? 'flex' : 'none';
}

// Toggle switch knob
document.getElementById('toggleActive').addEventListener('change', function() {
    document.getElementById('toggleKnob').style.transform = this.checked ? 'translateX(18px)' : 'none';
});
// Init knob position
var cb = document.getElementById('toggleActive');
if (cb.checked) document.getElementById('toggleKnob').style.transform = 'translateX(18px)';

// Init fields on page load (for old() repopulation)
toggleFields();
</script>
@endpush
@endsection
