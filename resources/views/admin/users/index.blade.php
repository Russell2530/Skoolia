@extends('layouts.dashboard')
@section('title','Manajemen User — Skoolia')
@section('page-title','Manajemen User')
@section('page-subtitle','Kelola akun Admin, Guru, dan Siswa')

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


<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px">
    <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email..."
            style="background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:8px 14px;color:#1E293B;font-size:.875rem;outline:none;min-width:200px"
            onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
        <select name="role" style="background:#0F766E;border:1px solid #E2E8F0;border-radius:10px;padding:8px 14px;color:#ffffff;font-size:.875rem;outline:none">
            <option value="">Semua Role</option>
            <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Admin</option>
            <option value="guru"  {{ request('role')==='guru' ?'selected':'' }}>Guru</option>
            <option value="siswa" {{ request('role')==='siswa'?'selected':'' }}>Siswa</option>
        </select>
        <button type="submit" style="background:rgba(13,148,136,.15);border:1px solid rgba(13,148,136,.25);color:#0D9488;border-radius:10px;padding:8px 16px;font-size:.875rem;font-weight:600;cursor:pointer">Cari</button>
        @if(request('search')||request('role'))
        <a href="{{ route('admin.users.index') }}" style="background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;border-radius:10px;padding:8px 16px;font-size:.875rem;text-decoration:none">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.users.create') }}" style="background:linear-gradient(135deg,#059669,#047857);color:#ffffff;font-weight:700;font-size:.875rem;padding:9px 20px;border-radius:10px;text-decoration:none">
        + Tambah User
    </a>
</div>

<div class="card" style="overflow:hidden">
    <div class="table-scroll"><table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,.08)">
                @foreach(['Nama','Email','Role','Status','Bergabung','Aksi'] as $h)
                <th style="padding:14px 20px;text-align:left;font-size:.72rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.08em;white-space:nowrap">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr style="border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s"
                onmouseover="this.style.background='#F8FAFB'" onmouseout="this.style.background='transparent'">
                <td style="padding:14px 20px">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#059669,#0D9488);display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;flex-shrink:0">
                            {{ strtoupper(substr($user->name,0,1)) }}
                        </div>
                        <div>
                            <div style="font-size:.875rem;font-weight:600">{{ $user->name }}</div>
                            @if($user->nip)<div style="font-size:.7rem;color:#64748B">NIP: {{ $user->nip }}</div>@endif
                            @if($user->nis)<div style="font-size:.7rem;color:#64748B">NIS: {{ $user->nis }}</div>@endif
                        </div>
                    </div>
                </td>
                <td style="padding:14px 20px;font-size:.875rem;color:#475569">{{ $user->email }}</td>
                <td style="padding:14px 20px">
                    <span style="font-size:.72rem;font-weight:600;padding:4px 10px;border-radius:6px;
                        {{ $user->role==='admin' ? 'background:rgba(13,148,136,.15);color:#0D9488;border:1px solid rgba(13,148,136,.25)' :
                           ($user->role==='guru'  ? 'background:rgba(5,150,105,.15);color:#059669;border:1px solid rgba(5,150,105,.25)' :
                                                    'background:#F1F5F9;color:#475569;border:1px solid #CBD5E1') }}">
                        {{ $user->role_label }}
                    </span>
                </td>
                <td style="padding:14px 20px">
                    <form action="{{ route('admin.users.toggle-active',$user) }}" method="POST" style="display:inline">
                        @csrf @method('PATCH')
                        <button type="submit" style="font-size:.72rem;font-weight:600;padding:4px 10px;border-radius:6px;cursor:pointer;{{ $user->is_active ? 'background:rgba(5,150,105,.15);color:#059669;border:1px solid rgba(5,150,105,.25)' : 'background:rgba(239,68,68,.15);color:#EF4444;border:1px solid rgba(239,68,68,.25)' }}">
                            @if($user->is_active)
                                <svg style="margin-left: 7px" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Aktif
                            @else
                                <svg style="margin-left: 17px" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg> Nonaktif
                            @endif
                        </button>
                    </form>
                </td>
                <td style="padding:14px 20px;font-size:.8rem;color:#64748B">{{ $user->created_at->format('d M Y') }}</td>
                <td style="padding:14px 20px">
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('admin.users.edit',$user) }}" style="font-size:.78rem;padding:5px 12px;border-radius:7px;background:rgba(13,148,136,.12);color:#0D9488;border:1px solid rgba(13,148,136,.2);text-decoration:none">Edit</a>
                        @if($user->id!==auth()->id())
                        <form action="{{ route('admin.users.destroy',$user) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="font-size:.78rem;padding:5px 12px;border-radius:7px;background:rgba(239,68,68,.1);color:#EF4444;border:1px solid rgba(239,68,68,.2);cursor:pointer">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="padding:48px;text-align:center;color:#94A3B8">
                <div style="font-size:2rem;margin-bottom:8px"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>"/></svg></div>
                <div>Tidak ada user ditemukan</div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #E8ECF0">{{ $users->withQueryString()->links() }}</div>
    @endif
</div>
@endsection