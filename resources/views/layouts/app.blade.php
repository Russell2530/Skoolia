<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Skoolia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{--teal:#0D9488;--teal-lt:#2DD4BF;--teal-bg:rgba(13,148,136,0.08);--teal-bd:rgba(13,148,136,0.2);--border:#E8ECF0;--sub:#64748B;--muted:#94A3B8;--text:#1E293B;}
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:#fff;color:var(--text)}
        h1,h2,h3,h4{font-family:'Plus Jakarta Sans',sans-serif}
        .bar-fill{animation:fillBar 1.2s ease-out forwards}
        @keyframes fillBar{from{width:0}}
        @keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
        .animate-fade-up{animation:fadeUp .65s ease-out both}
        @keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}
    </style>
    @stack('styles')
</head>
<body>
    @include('layouts.navbar')
    @yield('content')
    @include('layouts.footer')
    @stack('scripts')
</body>
</html>
