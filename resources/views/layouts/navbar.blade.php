<header id="navbar" style="position:fixed;top:0;left:0;right:0;z-index:50">
    <div style="max-width:1200px;margin:0 auto;padding:0 6%;display:flex;align-items:center;justify-content:space-between;height:64px">
        {{-- Logo --}}
        <a href="{{ url('/') }}" style="display:flex;align-items:center;gap:9px;text-decoration:none;flex-shrink:0">
            <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#0D9488,#0891B2);display:flex;align-items:center;justify-content:center">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.1rem;color:#1E293B">Sko<span style="color:#0D9488">o</span>lia</span>
        </a>

        {{-- Desktop Nav --}}
        <nav id="nav-desktop" style="display:flex;align-items:center;gap:1px">
            @foreach([['#about','Tentang'],['#features','Fitur'],['#benefits','Manfaat'],['#pricing','Harga'],['#contact','Kontak']] as $n)
            <a href="{{ $n[0] }}" style="padding:7px 14px;border-radius:7px;font-size:.855rem;font-weight:500;color:#64748B;text-decoration:none;transition:all .18s"
               onmouseover="this.style.color='#1E293B';this.style.background='#F1F5F9'"
               onmouseout="this.style.color='#64748B';this.style.background='transparent'">{{ $n[1] }}</a>
            @endforeach
        </nav>

        {{-- Desktop CTA --}}
        <div id="nav-cta" style="display:flex;align-items:center;gap:10px">
            <a href="{{ route('login') }}" style="font-size:.84rem;font-weight:600;padding:8px 18px;border-radius:8px;text-decoration:none;color:#64748B;border:1px solid #E8ECF0;background:white;transition:all .18s;white-space:nowrap"
               onmouseover="this.style.borderColor='rgba(13,148,136,0.3)';this.style.color='#0D9488'"
               onmouseout="this.style.borderColor='#E8ECF0';this.style.color='#64748B'">Masuk</a>
            <a href="#contact" style="font-size:.84rem;font-weight:700;padding:8px 18px;border-radius:8px;text-decoration:none;color:white;background:linear-gradient(135deg,#0D9488,#0891B2);box-shadow:0 4px 14px rgba(13,148,136,0.25);transition:all .18s;white-space:nowrap"
               onmouseover="this.style.boxShadow='0 6px 20px rgba(13,148,136,0.4)';this.style.transform='translateY(-1px)'"
               onmouseout="this.style.boxShadow='0 4px 14px rgba(13,148,136,0.25)';this.style.transform='none'">Mulai Gratis</a>
        </div>

        {{-- Hamburger (mobile) --}}
        <button id="nav-hamburger" onclick="toggleMobileNav()" style="display:none;background:none;border:none;cursor:pointer;padding:6px;border-radius:8px;color:#1E293B;align-items:center;justify-content:center"
                onmouseover="this.style.background='#F1F5F9'" onmouseout="this.style.background='none'">
            <svg id="ham-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            <svg id="ham-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
        </button>
    </div>

    {{-- Mobile Menu Drawer --}}
    <div id="nav-mobile" style="display:none;position:absolute;top:64px;left:0;right:0;background:white;border-bottom:1px solid #E8ECF0;box-shadow:0 12px 40px rgba(0,0,0,0.1);padding:12px 6% 20px">
        <nav style="display:flex;flex-direction:column;gap:2px;margin-bottom:16px">
            @foreach([['#about','Tentang'],['#features','Fitur'],['#benefits','Manfaat'],['#pricing','Harga'],['#contact','Kontak']] as $n)
            <a href="{{ $n[0] }}" onclick="closeMobileNav()" style="padding:11px 14px;border-radius:8px;font-size:.9rem;font-weight:500;color:#64748B;text-decoration:none;transition:background .15s"
               onmouseover="this.style.background='#F1F5F9';this.style.color='#1E293B'"
               onmouseout="this.style.background='transparent';this.style.color='#64748B'">{{ $n[1] }}</a>
            @endforeach
        </nav>
        <div style="display:flex;flex-direction:column;gap:10px;padding-top:12px;border-top:1px solid #F1F5F9">
            <a href="{{ route('login') }}" style="display:block;text-align:center;padding:11px;border-radius:9px;font-size:.88rem;font-weight:600;text-decoration:none;color:#0D9488;border:1px solid rgba(13,148,136,0.3);background:rgba(13,148,136,0.04)">Masuk</a>
            <a href="#contact" onclick="closeMobileNav()" style="display:block;text-align:center;padding:11px;border-radius:9px;font-size:.88rem;font-weight:700;text-decoration:none;color:white;background:linear-gradient(135deg,#0D9488,#0891B2)">Mulai Gratis</a>
        </div>
    </div>

    <div id="navbar-bg" style="position:absolute;inset:0;background:rgba(255,255,255,0);backdrop-filter:blur(0px);border-bottom:1px solid rgba(232,236,240,0);transition:all .3s;z-index:-1"></div>
</header>

<style>
@media(max-width:768px){
    #nav-desktop { display:none !important }
    #nav-cta     { display:none !important }
    #nav-hamburger{ display:flex !important }
}
</style>

<script>
var mobileNavOpen = false;
function toggleMobileNav(){
    mobileNavOpen = !mobileNavOpen;
    document.getElementById('nav-mobile').style.display = mobileNavOpen ? 'block' : 'none';
    document.getElementById('ham-open').style.display   = mobileNavOpen ? 'none'  : 'block';
    document.getElementById('ham-close').style.display  = mobileNavOpen ? 'block' : 'none';
}
function closeMobileNav(){
    mobileNavOpen = false;
    document.getElementById('nav-mobile').style.display = 'none';
    document.getElementById('ham-open').style.display   = 'block';
    document.getElementById('ham-close').style.display  = 'none';
}
window.addEventListener('scroll',function(){
    var bg=document.getElementById('navbar-bg');
    if(window.scrollY>40){bg.style.background='rgba(255,255,255,0.96)';bg.style.backdropFilter='blur(16px)';bg.style.borderBottomColor='#E8ECF0';}
    else{bg.style.background='rgba(255,255,255,0)';bg.style.backdropFilter='blur(0px)';bg.style.borderBottomColor='rgba(232,236,240,0)';}
});
window.addEventListener('resize',function(){ if(window.innerWidth>768) closeMobileNav(); });
</script>
