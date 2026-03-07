@extends('layouts.app')
@section('title', 'Skoolia — Platform Manajemen Sekolah Digital')

@push('styles')
<style>
/* ── RESPONSIVE WELCOME ── */
.hero-wrap   { display:flex; align-items:center; justify-content:space-between; gap:60px; max-width:1200px; margin:0 auto; width:100% }
.hero-mockup { width:380px; flex-shrink:0; position:relative; z-index:1 }
.section-2col{ display:grid; grid-template-columns:1fr 1fr; gap:80px; align-items:center; max-width:1200px; margin:0 auto }
.section-2col-contact{ display:grid; grid-template-columns:1fr 1.4fr; gap:72px; align-items:start; max-width:1000px; margin:0 auto }
.feat-grid   { display:grid; grid-template-columns:repeat(3,1fr); gap:14px }
.price-grid  { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; align-items:start }
.form-2col   { display:grid; grid-template-columns:1fr 1fr; gap:12px }
.benefits-vis{ position:relative }
.stat-nums   { display:flex; flex-wrap:wrap; gap:36px }

/* Tablet 769–1024 */
@media(max-width:1024px){
    .feat-grid  { grid-template-columns:1fr 1fr }
    .price-grid { grid-template-columns:1fr 1fr }
    .section-2col{ grid-template-columns:1fr; gap:40px }
    .section-2col-contact{ grid-template-columns:1fr; gap:36px }
    .hero-mockup{ display:none }
}

/* Mobile ≤768 */
@media(max-width:768px){
    .hero-section { padding:90px 5% 60px !important }
    .hero-mockup  { display:none !important }
    .feat-grid    { grid-template-columns:1fr }
    .price-grid   { grid-template-columns:1fr }
    .form-2col    { grid-template-columns:1fr }
    .stat-nums    { gap:24px }
    .section-pad  { padding:56px 5% !important }
    .cta-banner   { padding:40px 24px !important }
    .benefits-vis .abs-badge { display:none }
}
@media(max-width:480px){
    .feat-grid    { grid-template-columns:1fr }
    .price-grid   { grid-template-columns:1fr }
}
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero-section" style="position:relative;min-height:100vh;display:flex;align-items:center;padding:120px 6% 80px;overflow:hidden;background:linear-gradient(160deg,#F0FDFA 0%,#F8FAFB 50%,#EFF6FF 100%)">
    <div style="position:absolute;inset:0;background-image:radial-gradient(circle at 2px 2px,rgba(13,148,136,0.06) 1px,transparent 0);background-size:40px 40px;pointer-events:none"></div>
    <div style="position:absolute;width:500px;height:500px;background:rgba(13,148,136,0.07);border-radius:50%;filter:blur(100px);top:-100px;right:-60px;pointer-events:none"></div>
    <div style="position:absolute;width:300px;height:300px;background:rgba(8,145,178,0.05);border-radius:50%;filter:blur(80px);bottom:60px;left:3%;pointer-events:none"></div>

    <div class="hero-wrap">
        <div style="max-width:560px;position:relative;z-index:1">
            <div style="display:inline-flex;align-items:center;gap:7px;background:rgba(13,148,136,0.08);border:1px solid rgba(13,148,136,0.2);color:#0D9488;padding:5px 14px;border-radius:20px;font-size:.72rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;margin-bottom:22px">
                <span style="width:5px;height:5px;border-radius:50%;background:#0D9488;animation:pulse 2s infinite"></span>
                Education Technology Platform
            </div>
            <h1 style="font-size:clamp(2rem,5vw,3.4rem);font-weight:800;line-height:1.1;letter-spacing:-.02em;margin-bottom:20px;color:#0F172A">
                Manajemen Sekolah<br>
                <span style="color:#0D9488">Lebih Cerdas,</span><br>
                Lebih Efisien.
            </h1>
            <p style="color:#64748B;font-size:clamp(.88rem,2vw,1rem);line-height:1.75;margin-bottom:36px;max-width:480px">
                Platform terpadu untuk mengelola jadwal, tugas akademik, dan administrasi sekolah — semua dalam satu dashboard real-time yang mudah digunakan.
            </p>
            <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:40px">
                <a href="{{ route('login') }}" style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#0D9488,#0891B2);color:white;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;padding:13px 26px;border-radius:10px;text-decoration:none;box-shadow:0 4px 20px rgba(13,148,136,0.3);transition:all .2s"
                   onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 28px rgba(13,148,136,0.45)'"
                   onmouseout="this.style.transform='none';this.style.boxShadow='0 4px 20px rgba(13,148,136,0.3)'">
                    Coba Gratis Sekarang
                </a>
                <a href="#features" style="display:inline-flex;align-items:center;gap:8px;background:white;border:1px solid #E2E8F0;color:#475569;font-weight:600;font-size:.9rem;padding:13px 24px;border-radius:10px;text-decoration:none;transition:all .2s;box-shadow:0 1px 4px rgba(0,0,0,0.06)"
                   onmouseover="this.style.borderColor='rgba(13,148,136,0.3)';this.style.color='#0D9488'"
                   onmouseout="this.style.borderColor='#E2E8F0';this.style.color='#475569'">
                    Lihat Fitur
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </div>
            <div class="stat-nums">
                @foreach([['50+','Sekolah Terdaftar'],['3×','Lebih Efisien'],['99%','Uptime Sistem']] as $s)
                <div>
                    <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.7rem;color:#0F172A">{{ $s[0] }}</div>
                    <div style="font-size:.75rem;color:#94A3B8;margin-top:2px">{{ $s[1] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Mockup — hidden on tablet/mobile via CSS --}}
        <div class="hero-mockup">
            <div style="background:white;border:1px solid #E2E8F0;border-radius:16px;padding:20px;box-shadow:0 20px 60px rgba(0,0,0,0.1),0 4px 16px rgba(13,148,136,0.08)">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px">
                    <div style="display:flex;gap:5px">
                        <span style="width:10px;height:10px;border-radius:50%;background:#FF5F56"></span>
                        <span style="width:10px;height:10px;border-radius:50%;background:#FFBD2E"></span>
                        <span style="width:10px;height:10px;border-radius:50%;background:#27C93F"></span>
                    </div>
                    <div style="flex:1;background:#F1F5F9;border-radius:5px;height:24px;display:flex;align-items:center;padding:0 10px;font-size:.7rem;color:#94A3B8">app.skoolia.id/dashboard</div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px">
                    @foreach([['Tugas Aktif','24','#0D9488'],['Selesai','18','#059669'],['Siswa','312','#1E293B']] as $c)
                    <div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:9px;padding:12px">
                        <div style="font-size:.65rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:5px">{{ $c[0] }}</div>
                        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.35rem;color:{{ $c[2] }}">{{ $c[1] }}</div>
                    </div>
                    @endforeach
                </div>
                <div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:9px;padding:14px;margin-bottom:10px">
                    <div style="font-size:.65rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px">Progress Kelas</div>
                    @foreach([['Kelas 10',82],['Kelas 11',67],['Kelas 12',91]] as $b)
                    <div style="display:flex;align-items:center;gap:8px;font-size:.7rem;color:#64748B;margin-bottom:8px">
                        <span style="width:44px;flex-shrink:0">{{ $b[0] }}</span>
                        <div style="flex:1;height:4px;background:#E2E8F0;border-radius:4px;overflow:hidden">
                            <div style="height:100%;border-radius:4px;background:linear-gradient(90deg,#0D9488,#2DD4BF);width:{{ $b[1] }}%"></div>
                        </div>
                        <span style="width:24px;text-align:right">{{ $b[1] }}%</span>
                    </div>
                    @endforeach
                </div>
                <div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:9px;padding:12px">
                    <div style="font-size:.65rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px">Jadwal Hari Ini</div>
                    @foreach([['07:30','Matematika — X IPA 1','#0D9488'],['09:00','Fisika — XI IPA 2','#059669'],['10:30','Rapat Guru — Aula','#F59E0B']] as $j)
                    <div style="display:flex;align-items:center;gap:8px;padding:7px 0;border-bottom:1px solid #F1F5F9;font-size:.75rem">
                        <span style="width:6px;height:6px;border-radius:50%;background:{{ $j[2] }};flex-shrink:0"></span>
                        <span style="color:#94A3B8;width:36px;flex-shrink:0">{{ $j[0] }}</span>
                        <span style="color:#475569">{{ $j[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ABOUT --}}
<section id="about" class="section-pad" style="padding:80px 6%;background:white;border-top:1px solid #F1F5F9">
    <div class="section-2col">
        <div>
            <span style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#0D9488">Tentang Skoolia</span>
            <h2 style="font-size:clamp(1.4rem,2.8vw,2.2rem);font-weight:800;line-height:1.2;margin:12px 0 16px;color:#0F172A">Platform digital untuk sekolah modern</h2>
            <p style="color:#64748B;font-size:.92rem;line-height:1.8">Skoolia dirancang untuk membantu sekolah bertransformasi secara digital — mengganti proses manual yang lambat dengan sistem terpadu yang cepat, akurat, dan mudah digunakan oleh semua pihak.</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px">
            @foreach([['Visi','Menjadi platform manajemen sekolah terpercaya dan inovatif dalam mendukung transformasi digital pendidikan Indonesia.'],['Misi','Mengembangkan sistem terintegrasi yang mudah digunakan, membantu guru, siswa, dan administrasi bekerja lebih efisien.'],['Solusi','Menggantikan pengelolaan manual dengan satu platform real-time yang dapat diakses dari mana saja, kapan saja.']] as $c)
            <div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:11px;padding:20px 22px;transition:all .2s"
                 onmouseover="this.style.borderColor='rgba(13,148,136,0.25)';this.style.background='#F0FDFA'"
                 onmouseout="this.style.borderColor='#E8ECF0';this.style.background='#F8FAFB'">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.88rem;color:#0D9488;margin-bottom:6px">{{ $c[0] }}</div>
                <p style="font-size:.84rem;color:#64748B;line-height:1.7;margin:0">{{ $c[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- FEATURES --}}
<section id="features" class="section-pad" style="padding:80px 6%;background:#F8FAFB">
    <div style="max-width:1200px;margin:0 auto">
        <div style="text-align:center;margin-bottom:52px">
            <span style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#0D9488">Fitur Unggulan</span>
            <h2 style="font-size:clamp(1.4rem,2.8vw,2.2rem);font-weight:800;line-height:1.2;margin:12px 0 14px;color:#0F172A">Semua yang dibutuhkan sekolah</h2>
            <p style="color:#64748B;font-size:.92rem;max-width:440px;margin:0 auto;line-height:1.7">Dari manajemen jadwal hingga pemantauan tugas akademik — dalam satu platform.</p>
        </div>
        <div class="feat-grid">
            @foreach([
                ['M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z','Manajemen Jadwal','Atur jadwal pelajaran, ujian, dan kegiatan sekolah secara terpusat. Otomatis sinkron untuk semua guru dan kelas.'],
                ['M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5z M14 2v6h6 M16 13H8 M16 17H8','Tugas Akademik','Distribusikan, kumpulkan, dan nilai tugas siswa secara digital. Lacak status pengumpulan secara real-time.'],
                ['M3 3h18v18H3z M8 12h8 M12 8v8','Dashboard Terpusat','Pantau semua aktivitas sekolah dalam satu tampilan. Data real-time yang memudahkan pengambilan keputusan.'],
                ['M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M22 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75','Manajemen Pengguna','Kelola akun guru, siswa, dan admin dengan hak akses yang dapat dikustomisasi sesuai peran.'],
                ['M12 18H2.33A9.97 9.97 0 0 1 2 12 10 10 0 1 1 22 12c0 2-.5 3.9-1.38 5.56','Akses Multi-Perangkat','Dapat diakses dari laptop, tablet, maupun smartphone. Tampilan responsif yang nyaman di semua perangkat.'],
                ['M22 12h-4l-3 9L9 3l-3 9H2','Laporan & Analitik','Laporan akademik otomatis yang komprehensif. Analisis tren dan performa siswa dengan visualisasi data yang jelas.']
            ] as $f)
            <div style="background:white;border:1px solid #E8ECF0;border-radius:12px;padding:24px;transition:all .2s;box-shadow:0 1px 4px rgba(0,0,0,0.04)"
                 onmouseover="this.style.borderColor='rgba(13,148,136,0.25)';this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.borderColor='#E8ECF0';this.style.transform='none';this.style.boxShadow='0 1px 4px rgba(0,0,0,0.04)'">
                <div style="width:40px;height:40px;border-radius:9px;background:rgba(13,148,136,0.08);border:1px solid rgba(13,148,136,0.15);display:flex;align-items:center;justify-content:center;margin-bottom:16px">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $f[0] }}"/></svg>
                </div>
                <h3 style="font-size:.9rem;font-weight:700;margin-bottom:8px;color:#0F172A">{{ $f[1] }}</h3>
                <p style="font-size:.83rem;color:#64748B;line-height:1.7;margin:0">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- BENEFITS --}}
<section id="benefits" class="section-pad" style="padding:80px 6%;background:white;border-top:1px solid #F1F5F9">
    <div class="section-2col">
        <div>
            <span style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#0D9488">Mengapa Skoolia?</span>
            <h2 style="font-size:clamp(1.4rem,2.8vw,2.2rem);font-weight:800;line-height:1.2;margin:12px 0 32px;color:#0F172A">Manfaat nyata untuk seluruh ekosistem sekolah</h2>
            <div style="display:flex;flex-direction:column;gap:18px">
                @foreach([
                    ['Hemat Waktu Administrasi','Kurangi pekerjaan manual hingga 70% dengan otomatisasi jadwal dan distribusi tugas.'],
                    ['Koordinasi Lebih Baik','Guru, admin, dan siswa terhubung dalam satu platform sehingga informasi selalu terkini.'],
                    ['Minim Kesalahan','Sistem digital mengurangi human error yang sering terjadi pada pengelolaan manual.'],
                    ['Mudah Digunakan','Antarmuka intuitif — tidak perlu pelatihan teknis panjang untuk mulai menggunakan Skoolia.'],
                    ['Dukung Transformasi Digital','Bawa sekolah Anda ke era digital dengan platform yang terus diperbarui.']
                ] as $b)
                <div style="display:flex;gap:14px;align-items:flex-start">
                    <div style="width:22px;height:22px;flex-shrink:0;margin-top:2px;border-radius:6px;background:rgba(13,148,136,0.08);border:1px solid rgba(13,148,136,0.18);display:flex;align-items:center;justify-content:center">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div>
                        <strong style="display:block;font-size:.86rem;font-weight:600;margin-bottom:3px;color:#1E293B">{{ $b[0] }}</strong>
                        <span style="font-size:.82rem;color:#64748B;line-height:1.65">{{ $b[1] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="benefits-vis" style="position:relative">
            <div class="abs-badge" style="position:absolute;top:-18px;right:-18px;background:white;border:1px solid #E2E8F0;border-radius:11px;padding:14px 18px;z-index:2;box-shadow:0 4px 16px rgba(0,0,0,0.08)">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.5rem;color:#0D9488">3×</div>
                <div style="font-size:.7rem;color:#94A3B8;margin-top:2px">Lebih Cepat</div>
            </div>
            <div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:14px;padding:28px">
                <div style="font-size:.68rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#94A3B8;margin-bottom:22px">Efisiensi Sekolah</div>
                @foreach([['Pengelolaan Jadwal',95],['Distribusi Tugas',88],['Administrasi Digital',92],['Kepuasan Guru',97]] as $p)
                <div style="margin-bottom:18px">
                    <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-bottom:7px">
                        <span style="color:#475569">{{ $p[0] }}</span>
                        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#0D9488">{{ $p[1] }}%</span>
                    </div>
                    <div style="height:5px;background:#E2E8F0;border-radius:5px;overflow:hidden">
                        <div style="height:100%;border-radius:5px;background:linear-gradient(90deg,#0D9488,#2DD4BF);width:{{ $p[1] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="abs-badge" style="position:absolute;bottom:-18px;left:-18px;background:white;border:1px solid #E2E8F0;border-radius:11px;padding:14px 18px;z-index:2;box-shadow:0 4px 16px rgba(0,0,0,0.08)">
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.5rem;color:#0D9488">97%</div>
                <div style="font-size:.7rem;color:#94A3B8;margin-top:2px">Kepuasan Pengguna</div>
            </div>
        </div>
    </div>
</section>


{{-- PRICING --}}
<section id="pricing" class="section-pad" style="padding:80px 6%;background:#F8FAFB">
    <div style="max-width:960px;margin:0 auto">
        <div style="text-align:center;margin-bottom:52px">
            <span style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#0D9488">Paket & Harga</span>
            <h2 style="font-size:clamp(1.4rem,2.8vw,2.2rem);font-weight:800;line-height:1.2;margin:12px 0 14px;color:#0F172A">Harga yang transparan</h2>
            <p style="color:#64748B;font-size:.92rem;max-width:380px;margin:0 auto;line-height:1.7">Pilih paket yang paling sesuai dengan ukuran sekolah Anda.</p>
        </div>
        <div class="price-grid">
            @foreach([
                ['Starter','Untuk sekolah kecil yang baru memulai digitalisasi.','299K','normal',['Hingga 5 guru','Hingga 150 siswa','Manajemen jadwal dasar','Tugas & pengumpulan'],['Laporan analitik','Dukungan prioritas'],'Mulai Sekarang'],
                ['Professional','Solusi lengkap untuk sekolah menengah yang berkembang.','699K','featured',['Hingga 30 guru','Hingga 800 siswa','Manajemen jadwal lengkap','Tugas & penilaian otomatis','Laporan analitik lanjutan'],['Dukungan prioritas 24/7'],'Pilih Paket Ini'],
                ['Enterprise','Untuk sekolah besar atau yayasan dengan kebutuhan khusus.','Custom','normal',['Guru & siswa tak terbatas','Semua fitur Professional','Integrasi sistem khusus','Branding & kustomisasi','Dukungan prioritas 24/7'],[],'Hubungi Kami']
            ] as $pkg)
            @php $feat = $pkg[3]==='featured'; @endphp
            <div style="background:{{ $feat ? 'linear-gradient(160deg,#0D9488,#0891B2)' : 'white' }};border:1px solid {{ $feat ? 'transparent' : '#E8ECF0' }};border-radius:13px;padding:28px;position:relative;{{ $feat ? 'box-shadow:0 20px 50px rgba(13,148,136,0.25)' : 'box-shadow:0 1px 4px rgba(0,0,0,0.04)' }}">
                @if($feat)
                <div style="position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:white;color:#0D9488;font-size:.68rem;font-weight:700;padding:4px 14px;border-radius:20px;white-space:nowrap;letter-spacing:.06em;text-transform:uppercase;box-shadow:0 2px 8px rgba(0,0,0,0.12)">Paling Populer</div>
                @endif
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:{{ $feat ? 'rgba(255,255,255,0.9)' : '#0D9488' }};margin-bottom:4px">{{ $pkg[0] }}</div>
                <p style="font-size:.78rem;color:{{ $feat ? 'rgba(255,255,255,0.6)' : '#94A3B8' }};line-height:1.6;margin-bottom:20px">{{ $pkg[1] }}</p>
                <div style="margin-bottom:24px">
                    @if($pkg[2]==='Custom')
                        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.8rem;color:{{ $feat ? 'white' : '#0F172A' }}">Custom</span>
                    @else
                        <span style="font-size:.78rem;color:{{ $feat ? 'rgba(255,255,255,0.6)' : '#94A3B8' }};vertical-align:super">Rp</span>
                        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:2rem;color:{{ $feat ? 'white' : '#0F172A' }}">{{ $pkg[2] }}</span>
                        <span style="font-size:.78rem;color:{{ $feat ? 'rgba(255,255,255,0.6)' : '#94A3B8' }}"> / bulan</span>
                    @endif
                </div>
                <ul style="list-style:none;display:flex;flex-direction:column;gap:9px;margin-bottom:24px">
                    @foreach($pkg[4] as $fi)
                    <li style="display:flex;align-items:center;gap:8px;font-size:.83rem;color:{{ $feat ? 'rgba(255,255,255,0.85)' : '#475569' }}">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="{{ $feat ? 'rgba(255,255,255,0.9)' : '#0D9488' }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        {{ $fi }}
                    </li>
                    @endforeach
                    @foreach($pkg[5] as $fi)
                    <li style="display:flex;align-items:center;gap:8px;font-size:.83rem;color:{{ $feat ? 'rgba(255,255,255,0.3)' : '#CBD5E1' }}">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="{{ $feat ? 'rgba(255,255,255,0.3)' : '#CBD5E1' }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                        {{ $fi }}
                    </li>
                    @endforeach
                </ul>
                <a href="#contact" style="display:block;text-align:center;padding:11px;border-radius:9px;font-size:.84rem;font-weight:700;text-decoration:none;transition:all .2s;{{ $feat ? 'background:white;color:#0D9488' : 'border:1px solid #E2E8F0;color:#475569;background:transparent' }}"
                   onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">{{ $pkg[6] }}</a>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- CONTACT --}}
<section id="contact" class="section-pad" style="padding:80px 6%;background:white;border-top:1px solid #F1F5F9">
    <div class="section-2col-contact">
        <div>
            <span style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#0D9488">Hubungi Kami</span>
            <h2 style="font-size:clamp(1.3rem,2.5vw,2rem);font-weight:800;line-height:1.2;margin:12px 0 14px;color:#0F172A">Siap memulai transformasi digital?</h2>
            <p style="color:#64748B;font-size:.9rem;line-height:1.75;margin-bottom:32px">Tim kami siap membantu Anda menemukan solusi terbaik untuk sekolah Anda.</p>
            <div style="display:flex;flex-direction:column;gap:16px">
                @foreach([
                    ['M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z M22 6l-10 7L2 6','hello@skoolia.id'],
                    ['M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.34 12a19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 3.27 1h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6.18 6.18l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z','+62 812-3456-7890'],
                    ['M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z M12 10m-3 0a3 3 0 1 0 6 0 3 3 0 0 0-6 0','Jakarta, Indonesia']
                ] as $c)
                <div style="display:flex;gap:14px;align-items:center">
                    <div style="width:38px;height:38px;flex-shrink:0;border-radius:9px;background:rgba(13,148,136,0.07);border:1px solid rgba(13,148,136,0.15);display:flex;align-items:center;justify-content:center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $c[0] }}"/></svg>
                    </div>
                    <span style="font-size:.86rem;color:#475569">{{ $c[1] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        <form action="{{ route('contact.send') }}" method="POST" style="display:flex;flex-direction:column;gap:14px">
            @csrf
            <div class="form-2col">
                <div>
                    <label style="display:block;font-size:.74rem;font-weight:600;color:#64748B;margin-bottom:6px">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Budi Santoso" required style="width:100%;background:white;border:1px solid #E2E8F0;border-radius:8px;padding:10px 13px;color:#1E293B;font-size:.85rem;outline:none;transition:border-color .18s;font-family:'DM Sans',sans-serif" onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
                <div>
                    <label style="display:block;font-size:.74rem;font-weight:600;color:#64748B;margin-bottom:6px">Jabatan</label>
                    <input type="text" name="position" placeholder="Kepala Sekolah" style="width:100%;background:white;border:1px solid #E2E8F0;border-radius:8px;padding:10px 13px;color:#1E293B;font-size:.85rem;outline:none;transition:border-color .18s;font-family:'DM Sans',sans-serif" onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:.74rem;font-weight:600;color:#64748B;margin-bottom:6px">Nama Sekolah</label>
                <input type="text" name="school" placeholder="SMA Negeri 1 Jakarta" required style="width:100%;background:white;border:1px solid #E2E8F0;border-radius:8px;padding:10px 13px;color:#1E293B;font-size:.85rem;outline:none;transition:border-color .18s;font-family:'DM Sans',sans-serif" onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
            <div class="form-2col">
                <div>
                    <label style="display:block;font-size:.74rem;font-weight:600;color:#64748B;margin-bottom:6px">Email</label>
                    <input type="email" name="email" placeholder="nama@sekolah.sch.id" required style="width:100%;background:white;border:1px solid #E2E8F0;border-radius:8px;padding:10px 13px;color:#1E293B;font-size:.85rem;outline:none;transition:border-color .18s;font-family:'DM Sans',sans-serif" onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
                <div>
                    <label style="display:block;font-size:.74rem;font-weight:600;color:#64748B;margin-bottom:6px">No. WhatsApp</label>
                    <input type="text" name="phone" placeholder="+62 8xx-xxxx-xxxx" style="width:100%;background:white;border:1px solid #E2E8F0;border-radius:8px;padding:10px 13px;color:#1E293B;font-size:.85rem;outline:none;transition:border-color .18s;font-family:'DM Sans',sans-serif" onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:.74rem;font-weight:600;color:#64748B;margin-bottom:6px">Pesan</label>
                <textarea name="message" rows="4" placeholder="Ceritakan kebutuhan sekolah Anda..." style="width:100%;background:white;border:1px solid #E2E8F0;border-radius:8px;padding:10px 13px;color:#1E293B;font-size:.85rem;outline:none;resize:vertical;transition:border-color .18s;font-family:'DM Sans',sans-serif" onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'"></textarea>
            </div>
            @if(session('success'))
            <div style="background:rgba(13,148,136,0.07);border:1px solid rgba(13,148,136,0.18);color:#0D9488;border-radius:8px;padding:10px 14px;font-size:.84rem;display:flex;align-items:center;gap:8px">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
            @endif
            <button type="submit" style="background:linear-gradient(135deg,#0D9488,#0891B2);color:white;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;padding:13px;border-radius:9px;border:none;cursor:pointer;box-shadow:0 4px 16px rgba(13,148,136,0.25);transition:all .2s"
                    onmouseover="this.style.boxShadow='0 8px 24px rgba(13,148,136,0.4)';this.style.transform='translateY(-1px)'"
                    onmouseout="this.style.boxShadow='0 4px 16px rgba(13,148,136,0.25)';this.style.transform='none'">Kirim Pesan</button>
        </form>
    </div>
</section>


{{-- CTA BANNER --}}
<section style="padding:64px 6%;background:#F8FAFB">
    <div style="max-width:860px;margin:0 auto;position:relative;background:linear-gradient(135deg,#0D9488,#0891B2);border-radius:18px;overflow:hidden">
        <div class="cta-banner" style="padding:56px;text-align:center;position:relative;z-index:1">
            <div style="position:absolute;width:300px;height:300px;background:rgba(255,255,255,0.06);border-radius:50%;filter:blur(60px);top:-60px;right:-60px;pointer-events:none"></div>
            <div style="position:absolute;width:220px;height:220px;background:rgba(255,255,255,0.06);border-radius:50%;filter:blur(50px);bottom:-40px;left:-40px;pointer-events:none"></div>
            <h2 style="font-size:clamp(1.3rem,2.5vw,2rem);font-weight:800;margin-bottom:12px;color:white;position:relative;z-index:1">Mulai perjalanan digital sekolah Anda hari ini</h2>
            <p style="color:rgba(255,255,255,0.65);font-size:.92rem;max-width:400px;margin:0 auto 32px;line-height:1.7;position:relative;z-index:1">Bergabunglah dengan ratusan sekolah yang telah merasakan manfaat Skoolia. Coba gratis 30 hari tanpa kartu kredit.</p>
            <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;position:relative;z-index:1">
                <a href="#contact" style="display:inline-flex;align-items:center;gap:8px;background:white;color:#0D9488;font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;padding:13px 26px;border-radius:10px;text-decoration:none;transition:all .2s"
                   onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.15)'"
                   onmouseout="this.style.transform='none';this.style.boxShadow='none'">Coba Gratis 30 Hari</a>
                <a href="#features" style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);color:white;font-weight:600;font-size:.9rem;padding:13px 24px;border-radius:10px;text-decoration:none;transition:all .2s"
                   onmouseover="this.style.background='rgba(255,255,255,0.22)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </div>
</section>

@endsection
