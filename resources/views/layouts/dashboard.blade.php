<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Skoolia Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    navy:  { DEFAULT: '#1B2F6E', dark: '#111E4A', deeper: '#0A1230' },
                    sky:   { skoolia: '#4DB8E8' },
                    lime:  { skoolia: '#7ED321', dark: '#5EAA15' },
                },
                fontFamily: { sora: ['Sora','sans-serif'] }
            }}
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body{font-family:'DM Sans',sans-serif}
        .sl{display:flex;align-items:center;gap:10px;padding:10px 16px;border-radius:10px;font-size:.875rem;font-weight:500;color:rgba(255,255,255,.6);transition:all .2s;text-decoration:none}
        .sl:hover{background:rgba(255,255,255,.07);color:white}
        .sl.active{background:rgba(77,184,232,.15);color:#4DB8E8;border:1px solid rgba(77,184,232,.2)}
        .card{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px}
        ::-webkit-scrollbar{width:4px}
        ::-webkit-scrollbar-thumb{background:rgba(255,255,255,.1);border-radius:4px}
    </style>
    @stack('styles')
</head>
<body style="background:#0A1230;color:white;min-height:100vh;display:flex">

<aside style="width:256px;min-height:100vh;display:flex;flex-direction:column;position:fixed;left:0;top:0;bottom:0;z-index:40;background:rgba(17,30,74,.97);border-right:1px solid rgba(255,255,255,.06)">

    {{-- Logo --}}
    <div style="display:flex;align-items:center;gap:12px;padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.06)">
        <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#4DB8E8,#1B2F6E);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0">S</div>
        <span style="font-family:Sora,sans-serif;font-weight:800;font-size:1.2rem">Sko<span style="color:#7ED321">o</span>lia</span>
    </div>

    {{-- User info --}}
    <div style="padding:12px 16px;border-bottom:1px solid rgba(255,255,255,.06)">
        <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:rgba(255,255,255,.04)">
            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#7ED321,#4DB8E8);display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;flex-shrink:0">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
            <div style="min-width:0">
                <div style="font-size:.875rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ auth()->user()->name }}</div>
                <div style="font-size:.72rem;color:#4DB8E8">
                    @if(auth()->user()->isAdmin())
                        Admin
                    @elseif(auth()->user()->isGuru())
                        Guru
                    @else
                        Siswa
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav style="flex:1;padding:12px;display:flex;flex-direction:column;gap:2px;overflow-y:auto">
        <div style="font-size:.7rem;font-weight:700;padding:8px 12px;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.1em">Menu Utama</div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="sl {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9783;</span> Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" class="sl {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9786;</span> Manajemen User
            </a>
            <a href="{{ route('admin.jadwal.index') }}" class="sl {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9635;</span> Jadwal
            </a>
            <a href="{{ route('admin.tugas.index') }}" class="sl {{ request()->routeIs('admin.tugas.*') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9997;</span> Tugas
            </a>
        @elseif(auth()->user()->isGuru())
            <a href="{{ route('guru.dashboard') }}" class="sl {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9783;</span> Dashboard
            </a>
            <a href="{{ route('guru.jadwal.index') }}" class="sl {{ request()->routeIs('guru.jadwal.*') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9635;</span> Jadwal Saya
            </a>
            <a href="{{ route('guru.tugas.index') }}" class="sl {{ request()->routeIs('guru.tugas.*') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9997;</span> Tugas
            </a>
        @else
            <a href="{{ route('siswa.dashboard') }}" class="sl {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9783;</span> Dashboard
            </a>
            <a href="{{ route('siswa.jadwal.index') }}" class="sl {{ request()->routeIs('siswa.jadwal.*') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9635;</span> Jadwal
            </a>
            <a href="{{ route('siswa.tugas.index') }}" class="sl {{ request()->routeIs('siswa.tugas.*') ? 'active' : '' }}">
                <span style="width:18px;text-align:center">&#9997;</span> Tugas Saya
            </a>
        @endif

        <div style="font-size:.7rem;font-weight:700;padding:8px 12px;margin-top:8px;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.1em">Akun</div>
        <a href="#" class="sl">
            <span style="width:18px;text-align:center">&#9881;</span> Pengaturan
        </a>
    </nav>

    {{-- Logout --}}
    <div style="padding:12px;border-top:1px solid rgba(255,255,255,.06)">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sl" style="width:100%;background:rgba(239,68,68,.08);color:rgba(239,68,68,.8);border:1px solid rgba(239,68,68,.15);cursor:pointer">
                <span style="width:18px;text-align:center">&#10148;</span> Keluar
            </button>
        </form>
    </div>
</aside>

{{-- Main --}}
<div style="flex:1;display:flex;flex-direction:column;margin-left:256px">

    {{-- Topbar --}}
    <header style="position:sticky;top:0;z-index:30;display:flex;align-items:center;justify-content:space-between;padding:16px 32px;background:rgba(10,18,48,.92);border-bottom:1px solid rgba(255,255,255,.06);backdrop-filter:blur(12px)">
        <div>
            <h1 style="font-family:Sora,sans-serif;font-weight:700;font-size:1.1rem">@yield('page-title','Dashboard')</h1>
            <p style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px">@yield('page-subtitle','')</p>
        </div>
        <div style="font-size:.75rem;padding:6px 12px;border-radius:8px;background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.2);color:#7ED321">
            {{ now()->isoFormat('dddd, D MMMM Y') }}
        </div>
    </header>

    {{-- Content --}}
    <main style="flex:1;padding:32px">
        @if(session('success'))
        <div style="margin-bottom:20px;padding:12px 16px;border-radius:10px;background:rgba(126,211,33,.1);border:1px solid rgba(126,211,33,.3);color:#7ED321;font-size:.875rem">
            Berhasil: {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div style="margin-bottom:20px;padding:12px 16px;border-radius:10px;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;font-size:.875rem">
            Error: {{ session('error') }}
        </div>
        @endif
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>