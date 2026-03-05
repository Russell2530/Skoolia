@extends('layouts.auth')
@section('title', 'Login — Skoolia')
@section('content')

<div class="hidden lg:flex flex-col justify-between w-5/12 min-h-screen relative overflow-hidden px-14 py-12" style="background:linear-gradient(135deg,#1B2F6E,#0A1230)">
    <div style="position:absolute;width:380px;height:380px;background:#4DB8E8;border-radius:50%;filter:blur(80px);opacity:0.18;top:-80px;left:-80px"></div>
    <div style="position:absolute;width:280px;height:280px;background:#7ED321;border-radius:50%;filter:blur(80px);opacity:0.15;bottom:40px;right:0"></div>
    <div style="position:absolute;inset:0;background-image:radial-gradient(circle at 2px 2px,rgba(77,184,232,0.12) 1px,transparent 0);background-size:36px 36px"></div>
    <a href="{{ url('/') }}" class="relative z-10 flex items-center gap-3 no-underline">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl" style="background:linear-gradient(135deg,#4DB8E8,#1B2F6E)">🦉</div>
        <span style="font-family:Sora,sans-serif;font-weight:800;font-size:1.4rem;color:white">Sko<span style="color:#7ED321">o</span>lia</span>
    </a>
    <div class="relative z-10">
        <div style="font-family:Sora,sans-serif;font-weight:800;font-size:2.2rem;line-height:1.15;margin-bottom:1rem">
            Kelola sekolah<br><span style="color:#4DB8E8">lebih cerdas,</span><br><span style="color:#7ED321">lebih efisien.</span>
        </div>
        <p style="color:rgba(255,255,255,0.55);font-size:1rem;line-height:1.7;max-width:22rem">
            Platform manajemen sekolah berbasis web untuk transformasi digital pendidikan Indonesia.
        </p>
    </div>
    <div class="relative z-10 flex gap-8">
        @foreach([['50+','Sekolah'],['3x','Lebih Efisien'],['99%','Uptime']] as $s)
        <div>
            <div style="font-family:Sora,sans-serif;font-weight:800;font-size:1.5rem;color:white">{{ $s[0] }}</div>
            <div style="color:rgba(255,255,255,0.4);font-size:0.75rem;margin-top:2px">{{ $s[1] }}</div>
        </div>
        @endforeach
    </div>
</div>

<div class="flex-1 flex items-center justify-center px-6 py-12 min-h-screen">
    <div class="w-full z-10" style="max-width:360px">
        <a href="{{ url('/') }}" class="lg:hidden flex items-center gap-2 mb-8 no-underline">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,#4DB8E8,#1B2F6E)">🦉</div>
            <span style="font-family:Sora,sans-serif;font-weight:800;color:white">Sko<span style="color:#7ED321">o</span>lia</span>
        </a>
        <h1 style="font-family:Sora,sans-serif;font-weight:800;font-size:1.5rem;margin-bottom:0.25rem">Selamat datang kembali 👋</h1>
        <p style="color:rgba(255,255,255,0.5);font-size:0.875rem;margin-bottom:2rem">Masuk ke akun Skoolia Anda</p>

        @if($errors->any())
        <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#f87171;border-radius:0.75rem;padding:0.75rem 1rem;font-size:0.875rem;margin-bottom:1.25rem">
            {{ $errors->first() }}
        </div>
        @endif
        @if(session('success'))
        <div style="background:rgba(126,211,33,0.1);border:1px solid rgba(126,211,33,0.3);color:#7ED321;border-radius:0.75rem;padding:0.75rem 1rem;font-size:0.875rem;margin-bottom:1.25rem">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST" style="display:flex;flex-direction:column;gap:1rem">
            @csrf
            <div style="display:flex;flex-direction:column;gap:0.375rem">
                <label style="font-size:0.75rem;font-weight:600;color:rgba(255,255,255,0.7)">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@sekolah.sch.id"
                    style="width:100%;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:0.75rem;padding:0.75rem 1rem;color:white;font-size:0.875rem;outline:none;transition:border-color 0.2s"
                    onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'">
            </div>
            <div style="display:flex;flex-direction:column;gap:0.375rem">
                <div style="display:flex;justify-content:space-between">
                    <label style="font-size:0.75rem;font-weight:600;color:rgba(255,255,255,0.7)">Password</label>
                    <a href="{{ route('password.request') }}" style="font-size:0.75rem;color:#4DB8E8">Lupa password?</a>
                </div>
                <div style="position:relative">
                    <input type="password" name="password" id="pwd" required placeholder="••••••••"
                        style="width:100%;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:0.75rem;padding:0.75rem 2.75rem 0.75rem 1rem;color:white;font-size:0.875rem;outline:none;transition:border-color 0.2s"
                        onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'">
                    <button type="button" onclick="var i=document.getElementById('pwd');i.type=i.type==='password'?'text':'password'"
                        style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.4);background:none;border:none;cursor:pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
                <input type="checkbox" name="remember" style="width:1rem;height:1rem;border-radius:4px;accent-color:#7ED321">
                <span style="font-size:0.875rem;color:rgba(255,255,255,0.6)">Ingat saya</span>
            </label>
            <button type="submit" style="width:100%;background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;font-weight:700;padding:0.875rem;border-radius:0.75rem;border:none;cursor:pointer;margin-top:0.25rem;box-shadow:0 4px 20px rgba(126,211,33,0.25);transition:all 0.2s"
                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 30px rgba(126,211,33,0.4)'"
                onmouseout="this.style.transform='none';this.style.boxShadow='0 4px 20px rgba(126,211,33,0.25)'">
                Masuk ke Skoolia
            </button>
        </form>

        <div style="margin-top:2rem;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:0.75rem;padding:1rem">
            <p style="font-size:0.75rem;color:rgba(255,255,255,0.4);text-align:center;margin-bottom:0.75rem">Login tersedia untuk:</p>
            <div style="display:flex;justify-content:center;gap:0.5rem">
                <div style="display:flex;align-items:center;gap:6px;font-size:0.75rem;font-weight:600;padding:6px 12px;border-radius:8px;background:rgba(77,184,232,0.15);border:1px solid rgba(77,184,232,0.25);color:#4DB8E8">🛡️ Admin</div>
                <div style="display:flex;align-items:center;gap:6px;font-size:0.75rem;font-weight:600;padding:6px 12px;border-radius:8px;background:rgba(126,211,33,0.15);border:1px solid rgba(126,211,33,0.25);color:#7ED321">👨‍🏫 Guru</div>
                <div style="display:flex;align-items:center;gap:6px;font-size:0.75rem;font-weight:600;padding:6px 12px;border-radius:8px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:rgba(255,255,255,0.6)">🎓 Siswa</div>
            </div>
        </div>
        <p style="text-align:center;font-size:0.75rem;color:rgba(255,255,255,0.3);margin-top:1.5rem">Belum punya akun? Hubungi Admin sekolah Anda.</p>
    </div>
</div>
@endsection