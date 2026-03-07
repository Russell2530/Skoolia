@extends('layouts.auth')
@section('title', 'Masuk — Skoolia')
@section('content')

{{-- Left panel --}}
<div class="hidden lg:flex flex-col justify-between w-5/12 min-h-screen relative overflow-hidden px-14 py-12"
     style="background:linear-gradient(160deg,#0D9488 0%,#0891B2 100%)">
    <div style="position:absolute;inset:0;background-image:radial-gradient(circle at 2px 2px,rgba(255,255,255,0.08) 1px,transparent 0);background-size:36px 36px;pointer-events:none"></div>
    <div style="position:absolute;width:380px;height:380px;background:rgba(255,255,255,0.06);border-radius:50%;filter:blur(80px);top:-80px;right:-80px"></div>

    <a href="{{ url('/') }}" class="relative z-10 flex items-center gap-3 no-underline">
        <div style="width:36px;height:36px;border-radius:9px;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);display:flex;align-items:center;justify-content:center">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.3rem;color:white">Skoolia</span>
    </a>

    <div class="relative z-10">
        <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:white;padding:5px 12px;border-radius:20px;font-size:.72rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;margin-bottom:20px">
            <span style="width:5px;height:5px;border-radius:50%;background:white;animation:pulse 2s infinite"></span>
            Platform Manajemen Sekolah
        </div>
        <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:2rem;line-height:1.2;margin-bottom:14px;color:white">
            Kelola sekolah<br>lebih cerdas dan<br>lebih efisien.
        </h2>
        <p style="color:rgba(255,255,255,0.65);font-size:.9rem;line-height:1.7;max-width:22rem">
            Platform digital terpadu untuk transformasi administrasi dan akademik sekolah Indonesia.
        </p>
    </div>

    <div class="relative z-10" style="display:flex;gap:32px">
        @foreach([['50+','Sekolah'],['3x','Lebih Efisien'],['99%','Uptime']] as $s)
        <div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.4rem;color:white">{{ $s[0] }}</div>
            <div style="font-size:.72rem;color:rgba(255,255,255,0.5);margin-top:2px">{{ $s[1] }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- Right panel --}}
<div style="flex:1;display:flex;align-items:center;justify-content:center;padding:40px 24px;background:#F8FAFB">
    <div style="width:100%;max-width:360px">
        <h1 style="font-size:1.4rem;font-weight:800;margin-bottom:4px;color:#1E293B">Selamat datang</h1>
        <p style="color:#94A3B8;font-size:.855rem;margin-bottom:28px">Masuk ke akun Skoolia Anda untuk melanjutkan</p>

        @if($errors->any())
        <div style="background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.18);color:#EF4444;border-radius:8px;padding:10px 14px;font-size:.84rem;margin-bottom:18px;display:flex;align-items:center;gap:8px">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST" style="display:flex;flex-direction:column;gap:16px">
            @csrf
            <div style="display:flex;flex-direction:column;gap:6px">
                <label style="font-size:.75rem;font-weight:600;color:#64748B">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@sekolah.sch.id" class="input-field">
            </div>
            <div style="display:flex;flex-direction:column;gap:6px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <label style="font-size:.75rem;font-weight:600;color:#64748B">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" style="font-size:.73rem;color:#0D9488;text-decoration:none;font-weight:600">Lupa kata sandi?</a>
                </div>
                <div style="position:relative">
                    <input type="password" name="password" id="pwd" required placeholder="..." class="input-field" style="padding-right:42px">
                    <button type="button" onclick="var i=document.getElementById('pwd');i.type=i.type==='password'?'text':'password'" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);color:#94A3B8;background:none;border:none;cursor:pointer;line-height:0">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="remember" style="width:14px;height:14px;accent-color:#0D9488">
                <span style="font-size:.84rem;color:#64748B">Ingat saya</span>
            </label>
            <button type="submit"
                    style="width:100%;background:linear-gradient(135deg,#0D9488,#0891B2);color:white;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;padding:12px;border-radius:9px;border:none;cursor:pointer;box-shadow:0 4px 16px rgba(13,148,136,0.25);transition:all .2s;margin-top:4px"
                    onmouseover="this.style.boxShadow='0 8px 24px rgba(13,148,136,0.4)';this.style.transform='translateY(-1px)'"
                    onmouseout="this.style.boxShadow='0 4px 16px rgba(13,148,136,0.25)';this.style.transform='none'">
                Masuk ke Skoolia
            </button>
        </form>

        <div style="margin-top:24px;background:white;border:1px solid #E8ECF0;border-radius:9px;padding:14px">
            <p style="font-size:.71rem;color:#94A3B8;text-align:center;margin-bottom:10px;text-transform:uppercase;letter-spacing:.07em">Akses tersedia untuk</p>
            <div style="display:flex;justify-content:center;gap:6px">
                @foreach([['Administrator','rgba(13,148,136,0.08)','rgba(13,148,136,0.2)','#0D9488'],['Pengajar','rgba(8,145,178,0.08)','rgba(8,145,178,0.2)','#0891B2'],['Peserta Didik','#F1F5F9','#E2E8F0','#64748B']] as $r)
                <div style="font-size:.71rem;font-weight:600;padding:5px 10px;border-radius:6px;background:{{ $r[1] }};border:1px solid {{ $r[2] }};color:{{ $r[3] }}">{{ $r[0] }}</div>
                @endforeach
            </div>
        </div>
        <p style="text-align:center;font-size:.72rem;color:#CBD5E1;margin-top:18px">Belum memiliki akun? Hubungi administrator sekolah Anda.</p>
    </div>
</div>
<style>@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}</style>
@endsection
