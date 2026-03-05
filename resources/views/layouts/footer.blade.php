<footer class="bg-black/30 border-t border-white/[0.06] py-12 px-[6%]">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-5">

        {{-- Logo --}}
        <div class="font-sora font-extrabold text-xl text-white">
            Sko<span class="text-lime-skoolia">o</span>lia
            <span class="text-white/30 text-xs font-normal ml-2">Education Technology</span>
        </div>

        {{-- Links --}}
        <ul class="flex gap-7 list-none flex-wrap">
            <li><a href="#about"    class="text-[#8A96B0] hover:text-sky-skoolia text-sm transition-colors">Tentang</a></li>
            <li><a href="#features" class="text-[#8A96B0] hover:text-sky-skoolia text-sm transition-colors">Fitur</a></li>
            <li><a href="#pricing"  class="text-[#8A96B0] hover:text-sky-skoolia text-sm transition-colors">Harga</a></li>
            <li><a href="#contact"  class="text-[#8A96B0] hover:text-sky-skoolia text-sm transition-colors">Kontak</a></li>
        </ul>

        {{-- Copyright --}}
        <p class="text-[#8A96B0] text-xs">
            &copy; {{ date('Y') }} Skoolia. All rights reserved.
        </p>
    </div>
</footer>
