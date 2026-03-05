<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Skoolia — Platform manajemen sekolah berbasis web untuk transformasi digital pendidikan.">
    <title>@yield('title', 'Skoolia — Education Technology')</title>

    {{-- Tailwind CSS CDN (ganti dengan Vite + npm di production) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            DEFAULT: '#1B2F6E',
                            dark: '#111E4A',
                            deeper: '#0A1230',
                        },
                        sky: {
                            skoolia: '#4DB8E8',
                            light: '#7DCFF5',
                        },
                        lime: {
                            skoolia: '#7ED321',
                            light: '#A8E84A',
                            dark: '#5EAA15',
                        },
                    },
                    fontFamily: {
                        sora: ['Sora', 'sans-serif'],
                        dm: ['DM Sans', 'sans-serif'],
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.8s ease both',
                        'fade-left': 'fadeLeft 0.9s 0.2s ease both',
                        'pulse-dot': 'pulseDot 2s infinite',
                        'bar-grow': 'barGrow 1.5s ease both',
                    },
                    keyframes: {
                        fadeUp: {
                            from: { opacity: '0', transform: 'translateY(30px)' },
                            to: { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeLeft: {
                            from: { opacity: '0', transform: 'translateY(-50%) translateX(30px)' },
                            to: { opacity: '1', transform: 'translateY(-50%) translateX(0)' },
                        },
                        pulseDot: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0.3' },
                        },
                        barGrow: {
                            from: { width: '0' },
                        },
                    },
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-sora { font-family: 'Sora', sans-serif; }

        /* Dot grid background */
        .dot-grid {
            background-image: radial-gradient(circle at 2px 2px, rgba(77,184,232,0.13) 1px, transparent 0);
            background-size: 40px 40px;
        }

        /* Noise overlay */
        .noise::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0; opacity: 0.4;
        }

        /* Blob */
        .blob { border-radius: 50%; filter: blur(90px); opacity: 0.2; pointer-events: none; }

        /* Bar fill animation */
        .bar-fill { animation: barGrow 1.8s ease both; }
        @keyframes barGrow { from { width: 0 !important; } }

        /* Gradient top line on card hover */
        .card-hover-line { position: relative; overflow: hidden; }
        .card-hover-line::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, #4DB8E8, #7ED321);
            opacity: 0; transition: opacity 0.25s;
        }
        .card-hover-line:hover::before { opacity: 1; }

        /* Smooth scroll offset for fixed navbar */
        [id] { scroll-margin-top: 80px; }
    </style>

    @stack('styles')
</head>
<body class="bg-navy-dark text-white overflow-x-hidden noise">

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('layouts.footer')

    @stack('scripts')
</body>
</html>
