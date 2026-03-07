<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Skoolia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --teal:#0D9488;--teal-lt:#2DD4BF;--teal-bg:rgba(13,148,136,0.08);--teal-bd:rgba(13,148,136,0.2);
            --border:#E8ECF0;--sub:#64748B;--muted:#94A3B8;--text:#1E293B;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:#F8FAFB;color:var(--text);min-height:100vh;display:flex;overflow-x:hidden}
        h1,h2,h3{font-family:'Plus Jakarta Sans',sans-serif}
        .input-field{width:100%;background:#fff;border:1px solid var(--border);border-radius:9px;padding:11px 14px;color:var(--text);font-size:.875rem;outline:none;transition:all .18s;font-family:'DM Sans',sans-serif}
        .input-field:focus{border-color:var(--teal);box-shadow:0 0 0 3px rgba(13,148,136,0.1)}
        .input-field::placeholder{color:var(--muted)}
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')
    @stack('scripts')
</body>
</html>
