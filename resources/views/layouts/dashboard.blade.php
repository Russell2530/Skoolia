<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Skoolia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:#F8FAFB;--surface:#FFFFFF;--surface2:#F1F5F9;--border:#E8ECF0;--border2:#D1D9E0;
            --teal:#0D9488;--teal-lt:#2DD4BF;--teal-bg:rgba(13,148,136,0.08);--teal-bd:rgba(13,148,136,0.2);
            --muted:#94A3B8;--sub:#64748B;--text:#1E293B;
            --red:#EF4444;--red-bg:rgba(239,68,68,0.07);--red-bd:rgba(239,68,68,0.18);
            --sw:244px;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
        h1,h2,h3,h4{font-family:'Plus Jakarta Sans',sans-serif}

        /* SIDEBAR */
        #sidebar{
            position:fixed;left:0;top:0;bottom:0;z-index:50;width:var(--sw);
            display:flex;flex-direction:column;
            background:var(--surface);border-right:1px solid var(--border);
            transition:transform .25s cubic-bezier(.4,0,.2,1);
        }
        #overlay{
            display:none;position:fixed;inset:0;z-index:40;
            background:rgba(0,0,0,.4);backdrop-filter:blur(2px);
        }
        .nav-item{
            display:flex;align-items:center;gap:9px;padding:8px 12px;border-radius:8px;
            font-size:.84rem;font-weight:500;color:var(--sub);text-decoration:none;
            transition:all .15s;border:1px solid transparent;
            cursor:pointer;background:none;width:100%;
        }
        .nav-item:hover{background:var(--surface2);color:var(--text)}
        .nav-item.active{background:var(--teal-bg);color:var(--teal);border-color:var(--teal-bd);font-weight:600}
        .nav-label{font-size:.66rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:var(--muted);padding:10px 12px 4px}
        .card{background:var(--surface);border:1px solid var(--border);border-radius:12px}

        /* MAIN */
        #main{margin-left:var(--sw);display:flex;flex-direction:column;min-height:100vh;transition:margin-left .25s}

        /* RESPONSIVE GRID HELPERS */
        .rg-4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
        .rg-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
        .rg-2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .rg-2-1{display:grid;grid-template-columns:2fr 1fr;gap:20px}

        ::-webkit-scrollbar{width:3px}
        ::-webkit-scrollbar-thumb{background:var(--border2);border-radius:3px}

        /* TABLET 769–1024 */
        @media(max-width:1024px) and (min-width:769px){
            :root{--sw:200px}
            .rg-4{grid-template-columns:repeat(2,1fr)}
            .rg-2-1{grid-template-columns:1fr}
        }
        /* MOBILE ≤768 */
        @media(max-width:768px){
            #sidebar{transform:translateX(-100%)}
            #sidebar.open{transform:translateX(0)}
            #overlay.open{display:block}
            #main{margin-left:0!important}
            #hamburger{display:flex!important}
            #sidebar-close{display:flex!important}
            .rg-4{grid-template-columns:1fr 1fr;gap:10px}
            .rg-3{grid-template-columns:1fr 1fr;gap:10px}
            .rg-2{grid-template-columns:1fr;gap:12px}
            .rg-2-1{grid-template-columns:1fr;gap:12px}
            .hide-mobile{display:none!important}
            #topbar{padding:11px 16px!important}
            #page-content{padding:14px!important}
            .card{border-radius:10px}
        }
        @media(max-width:480px){
            .rg-3{grid-template-columns:1fr}
            .rg-4{grid-template-columns:1fr 1fr}
        }
    </style>
    @stack('styles')
</head>
<body>

<div id="overlay" onclick="closeSidebar()"></div>

<aside id="sidebar">
    <div style="padding:16px;border-bottom:1px solid var(--border);flex-shrink:0;display:flex;align-items:center;justify-content:space-between">
        <a href="{{ url('/') }}" style="display:flex;align-items:center;gap:9px;text-decoration:none">
            <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#0D9488,#0891B2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.05rem;color:var(--text)">Sko<span style="color:var(--teal)">o</span>lia</span>
        </a>
        <button id="sidebar-close" onclick="closeSidebar()" style="display:none;background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;align-items:center;justify-content:center;border-radius:6px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
        </button>
    </div>

    <div style="padding:10px 12px;border-bottom:1px solid var(--border);flex-shrink:0">
        <div style="display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:8px;background:var(--surface2)">
            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#0D9488,#0891B2);display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;color:white;flex-shrink:0">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
            <div style="min-width:0;flex:1">
                <div style="font-size:.82rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--text)">{{ auth()->user()->name }}</div>
                <div style="font-size:.68rem;color:var(--teal);margin-top:1px;font-weight:600">
                    @if(auth()->user()->isAdmin())Administrator
                    @elseif(auth()->user()->isGuru())Pengajar
                    @else Peserta Didik
                    @endif
                </div>
            </div>
        </div>
    </div>

    <nav style="flex:1;padding:8px;overflow-y:auto;display:flex;flex-direction:column">
        <div class="nav-label">Menu</div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>Manajemen User
            </a>
            <a href="{{ route('admin.jadwal.index') }}" class="nav-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>Jadwal
            </a>
            <a href="{{ route('admin.tugas.index') }}" class="nav-item {{ request()->routeIs('admin.tugas.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>Tugas
            </a>
        @elseif(auth()->user()->isGuru())
            <a href="{{ route('guru.dashboard') }}" class="nav-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>Dashboard
            </a>
            <a href="{{ route('guru.jadwal.index') }}" class="nav-item {{ request()->routeIs('guru.jadwal.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>Jadwal Saya
            </a>
            <a href="{{ route('guru.tugas.index') }}" class="nav-item {{ request()->routeIs('guru.tugas.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>Tugas
            </a>
            <a href="{{ route('guru.pengumuman.index') }}" class="nav-item {{ request()->routeIs('guru.pengumuman.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>Pengumuman
            </a>
        @else
            <a href="{{ route('siswa.dashboard') }}" class="nav-item {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>Dashboard
            </a>
            <a href="{{ route('siswa.jadwal.index') }}" class="nav-item {{ request()->routeIs('siswa.jadwal.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>Jadwal
            </a>
            <a href="{{ route('siswa.tugas.index') }}" class="nav-item {{ request()->routeIs('siswa.tugas.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>Tugas Saya
            </a>
            <a href="{{ route('siswa.pengumuman.index') }}" class="nav-item {{ request()->routeIs('siswa.pengumuman.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>Pengumuman
            </a>
        @endif

        <div class="nav-label" style="margin-top:4px">Akun</div>
        <a href="#" class="nav-item">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Profil
        </a>
    </nav>

    <div style="padding:8px;border-top:1px solid var(--border);flex-shrink:0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item" style="color:#EF4444">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>Keluar
            </button>
        </form>
    </div>
</aside>

<div id="main">
    <header id="topbar" style="position:sticky;top:0;z-index:30;display:flex;align-items:center;justify-content:space-between;padding:13px 24px;background:rgba(255,255,255,0.95);border-bottom:1px solid var(--border);backdrop-filter:blur(12px)">
        <div style="display:flex;align-items:center;gap:10px">
            <button id="hamburger" onclick="openSidebar()" style="display:none;background:none;border:none;cursor:pointer;color:var(--text);padding:5px;border-radius:7px;align-items:center;justify-content:center"
                    onmouseover="this.style.background='var(--surface2)'" onmouseout="this.style.background='none'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            </button>
            <div>
                <h1 style="font-size:.95rem;font-weight:700;color:var(--text)">@yield('page-title','Dashboard')</h1>
                <p style="font-size:.71rem;color:var(--muted);margin-top:1px" class="hide-mobile">@yield('page-subtitle','')</p>
            </div>
        </div>
        <div style="font-size:.73rem;padding:5px 11px;border-radius:6px;display:flex;align-items:center;gap:6px;background:var(--teal-bg);border:1px solid var(--teal-bd);color:var(--teal);font-weight:600;white-space:nowrap">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            <span class="hide-mobile">{{ now()->locale('id')->isoFormat('dddd, ') }}</span>{{ now()->locale('id')->isoFormat('D MMM Y') }}
        </div>
    </header>

    <main id="page-content" style="flex:1;padding:24px">
        @if(session('success'))
        <div style="margin-bottom:16px;padding:10px 14px;border-radius:8px;font-size:.84rem;display:flex;align-items:center;gap:8px;background:rgba(13,148,136,0.08);border:1px solid rgba(13,148,136,0.2);color:#0D9488;font-weight:500">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div style="margin-bottom:16px;padding:10px 14px;border-radius:8px;font-size:.84rem;display:flex;align-items:center;gap:8px;background:var(--red-bg);border:1px solid var(--red-bd);color:var(--red);font-weight:500">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" x2="9" y1="9" y2="15"/><line x1="9" x2="15" y1="9" y2="15"/></svg>
            {{ session('error') }}
        </div>
        @endif
        @yield('content')
    </main>
</div>

<script>
function openSidebar(){
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('overlay').classList.add('open');
    document.body.style.overflow='hidden';
}
function closeSidebar(){
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('overlay').classList.remove('open');
    document.body.style.overflow='';
}
window.addEventListener('resize',function(){if(window.innerWidth>768)closeSidebar()});
</script>
@stack('scripts')
</body>
</html>