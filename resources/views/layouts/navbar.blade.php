<nav class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-[6%] py-5
            bg-navy-dark/85 backdrop-blur-xl border-b border-sky-skoolia/10">

    {{-- Logo --}}
    <a href="{{ url('/') }}" class="flex items-center gap-2 font-sora font-extrabold text-2xl text-white no-underline">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xl
                    bg-gradient-to-br from-sky-skoolia to-navy">
            🦉
        </div>
        Sko<span class="text-lime-skoolia">o</span>lia
    </a>

    {{-- Desktop Links --}}
    <ul class="hidden lg:flex items-center gap-9 list-none">
        <li><a href="#about"    class="text-white/70 hover:text-sky-skoolia text-sm font-medium transition-colors">Tentang</a></li>
        <li><a href="#features" class="text-white/70 hover:text-sky-skoolia text-sm font-medium transition-colors">Fitur</a></li>
        <li><a href="#benefits" class="text-white/70 hover:text-sky-skoolia text-sm font-medium transition-colors">Manfaat</a></li>
        <li><a href="#pricing"  class="text-white/70 hover:text-sky-skoolia text-sm font-medium transition-colors">Harga</a></li>
        <li><a href="#contact"  class="text-white/70 hover:text-sky-skoolia text-sm font-medium transition-colors">Kontak</a></li>
        <li>
            <a href="#contact"
               class="bg-lime-skoolia hover:bg-lime-light text-navy-dark font-bold text-sm
                      px-5 py-2.5 rounded-lg transition-colors">
                Mulai Gratis →
            </a>
        </li>
    </ul>

    {{-- Mobile Hamburger --}}
    <button id="menu-toggle" class="lg:hidden flex flex-col gap-1.5 p-2" aria-label="Toggle menu">
        <span class="w-6 h-0.5 bg-white transition-all" id="bar1"></span>
        <span class="w-6 h-0.5 bg-white transition-all" id="bar2"></span>
        <span class="w-6 h-0.5 bg-white transition-all" id="bar3"></span>
    </button>
</nav>

{{-- Mobile Menu --}}
<div id="mobile-menu"
     class="hidden fixed top-[73px] left-0 right-0 z-40
            bg-navy-dark/95 backdrop-blur-xl border-b border-white/10
            flex-col px-[6%] py-6 gap-4">
    <a href="#about"    class="text-white/80 hover:text-sky-skoolia py-2 transition-colors">Tentang</a>
    <a href="#features" class="text-white/80 hover:text-sky-skoolia py-2 transition-colors">Fitur</a>
    <a href="#benefits" class="text-white/80 hover:text-sky-skoolia py-2 transition-colors">Manfaat</a>
    <a href="#pricing"  class="text-white/80 hover:text-sky-skoolia py-2 transition-colors">Harga</a>
    <a href="#contact"  class="text-white/80 hover:text-sky-skoolia py-2 transition-colors">Kontak</a>
    <a href="#contact"
       class="bg-lime-skoolia text-navy-dark font-bold text-sm text-center
              px-5 py-3 rounded-lg mt-2">
        Mulai Gratis →
    </a>
</div>

<script>
    const toggle = document.getElementById('menu-toggle');
    const menu   = document.getElementById('mobile-menu');
    toggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        menu.classList.toggle('flex');
    });
    // Close on link click
    menu.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
        });
    });
</script>
