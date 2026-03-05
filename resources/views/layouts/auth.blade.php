<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Skoolia')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy:  { DEFAULT: '#1B2F6E', dark: '#111E4A', deeper: '#0A1230' },
                        sky:   { skoolia: '#4DB8E8', light: '#7DCFF5' },
                        lime:  { skoolia: '#7ED321', light: '#A8E84A', dark: '#5EAA15' },
                    },
                    fontFamily: {
                        sora: ['Sora', 'sans-serif'],
                        dm:   ['DM Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-sora { font-family: 'Sora', sans-serif; }
        .dot-grid {
            background-image: radial-gradient(circle at 2px 2px, rgba(77,184,232,0.12) 1px, transparent 0);
            background-size: 36px 36px;
        }
        .blob { border-radius: 50%; filter: blur(80px); opacity: 0.18; pointer-events: none; }
        .input-field {
            @apply w-full bg-white/[0.06] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                   placeholder-white/30 outline-none transition-all;
        }
        .input-field:focus { border-color: #4DB8E8; box-shadow: 0 0 0 3px rgba(77,184,232,0.12); }
    </style>
    @stack('styles')
</head>
<body class="bg-navy-dark text-white min-h-screen flex overflow-x-hidden">

    @yield('content')

    @stack('scripts')
</body>
</html>
