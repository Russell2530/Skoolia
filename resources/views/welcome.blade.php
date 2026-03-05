@extends('layouts.app')

@section('title', 'Skoolia — Platform Manajemen Sekolah Digital')

@section('content')

{{-- ===== HERO ===== --}}
<section class="relative min-h-screen flex items-center px-[6%] pt-[120px] pb-20 overflow-hidden">

    {{-- Blobs --}}
    <div class="blob absolute w-[500px] h-[500px] bg-sky-skoolia top-[-100px] right-[-100px]"></div>
    <div class="blob absolute w-[350px] h-[350px] bg-lime-skoolia bottom-0 left-[5%]"></div>
    <div class="blob absolute w-[250px] h-[250px] bg-navy top-[40%] right-[20%]"></div>

    {{-- Dot grid --}}
    <div class="dot-grid absolute inset-0 pointer-events-none"></div>

    {{-- Content --}}
    <div class="relative z-10 max-w-[620px] animate-fade-up">

        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 bg-lime-skoolia/10 border border-lime-skoolia/30
                    text-lime-skoolia px-4 py-1.5 rounded-full text-xs font-semibold mb-7 tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-lime-skoolia animate-pulse-dot"></span>
            Education Technology Platform
        </div>

        {{-- Headline --}}
        <h1 class="font-sora font-extrabold text-[clamp(2.6rem,5vw,4rem)] leading-[1.1] tracking-tight mb-6">
            Manajemen Sekolah<br>
            <span class="text-sky-skoolia">Lebih Cerdas,</span><br>
            <span class="text-lime-skoolia">Lebih Efisien.</span>
        </h1>

        <p class="text-white/60 text-lg leading-relaxed mb-10 max-w-[520px]">
            Skoolia menghadirkan platform manajemen sekolah berbasis web yang terpadu —
            dari jadwal, tugas akademik, hingga administrasi sekolah dalam satu dashboard terpusat dan real-time.
        </p>

        {{-- CTA Buttons --}}
        <div class="flex flex-wrap gap-4">
            <a href="#contact"
               class="inline-flex items-center gap-2 bg-gradient-to-br from-lime-skoolia to-lime-dark
                      text-navy-dark font-bold px-8 py-3.5 rounded-xl
                      shadow-[0_4px_20px_rgba(126,211,33,0.3)]
                      hover:shadow-[0_8px_30px_rgba(126,211,33,0.4)] hover:-translate-y-0.5
                      transition-all">
                🚀 Coba Gratis Sekarang
            </a>
            <a href="#features"
               class="inline-flex items-center gap-2 bg-white/7 border border-white/15
                      text-white font-semibold px-8 py-3.5 rounded-xl
                      hover:bg-sky-skoolia/10 hover:border-sky-skoolia transition-all">
                Lihat Fitur →
            </a>
        </div>

        {{-- Stats --}}
        <div class="flex flex-wrap gap-10 mt-14">
            @foreach([
                ['num' => '50+',  'label' => 'Sekolah Terdaftar'],
                ['num' => '3x',   'label' => 'Lebih Efisien'],
                ['num' => '99%',  'label' => 'Uptime Sistem'],
            ] as $stat)
            <div>
                <div class="font-sora font-extrabold text-3xl text-white">
                    {{ $stat['num'] }}
                </div>
                <div class="text-[#8A96B0] text-xs mt-0.5">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Dashboard Mockup --}}
    <div class="hidden xl:block absolute right-[5%] top-1/2 -translate-y-1/2 w-[400px] z-10 animate-fade-left">
        <div class="bg-white/[0.04] border border-sky-skoolia/20 rounded-2xl p-5
                    backdrop-blur-xl shadow-[0_30px_80px_rgba(0,0,0,0.4)]">

            {{-- Mockup header --}}
            <div class="flex items-center gap-3 mb-4">
                <div class="flex gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#FF5F56]"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-[#FFBD2E]"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-[#27C93F]"></span>
                </div>
                <div class="flex-1 bg-white/[0.06] rounded h-6 flex items-center px-3 text-[11px] text-[#8A96B0]">
                    app.skoolia.id/dashboard
                </div>
            </div>

            {{-- Stats cards --}}
            <div class="grid grid-cols-3 gap-2 mb-3">
                @foreach([
                    ['label' => 'Tugas Aktif', 'val' => '24',  'color' => 'text-sky-skoolia'],
                    ['label' => 'Selesai',     'val' => '18',  'color' => 'text-lime-skoolia'],
                    ['label' => 'Siswa',       'val' => '312', 'color' => 'text-white'],
                ] as $card)
                <div class="bg-white/[0.05] border border-white/[0.08] rounded-xl p-3">
                    <div class="text-[10px] text-[#8A96B0] uppercase tracking-wider mb-1">{{ $card['label'] }}</div>
                    <div class="font-sora font-extrabold text-xl {{ $card['color'] }}">{{ $card['val'] }}</div>
                </div>
                @endforeach
            </div>

            {{-- Progress bars --}}
            <div class="bg-white/[0.05] border border-white/[0.08] rounded-xl p-3 mb-3">
                <div class="text-[10px] text-[#8A96B0] uppercase tracking-wider mb-2">Progress Kelas</div>
                @foreach([
                    ['label' => 'Kelas 10', 'pct' => 82],
                    ['label' => 'Kelas 11', 'pct' => 67],
                    ['label' => 'Kelas 12', 'pct' => 91],
                ] as $bar)
                <div class="flex items-center gap-2 text-[10px] text-white/60 mb-1.5">
                    <span class="w-12 shrink-0">{{ $bar['label'] }}</span>
                    <div class="flex-1 h-1.5 bg-white/[0.08] rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-skoolia to-lime-skoolia bar-fill"
                             style="width: {{ $bar['pct'] }}%"></div>
                    </div>
                    <span>{{ $bar['pct'] }}%</span>
                </div>
                @endforeach
            </div>

            {{-- Schedule --}}
            <div class="bg-white/[0.03] rounded-xl p-3">
                <div class="text-[10px] text-[#8A96B0] uppercase tracking-wider font-semibold mb-2">Jadwal Hari Ini</div>
                @foreach([
                    ['time' => '07:30', 'name' => 'Matematika — X IPA 1', 'color' => 'bg-sky-skoolia'],
                    ['time' => '09:00', 'name' => 'Fisika — XI IPA 2',    'color' => 'bg-lime-skoolia'],
                    ['time' => '10:30', 'name' => 'Rapat Guru — Aula',    'color' => 'bg-orange-400'],
                ] as $item)
                <div class="flex items-center gap-2 py-2 border-b border-white/[0.05] last:border-0 text-[11px]">
                    <span class="w-2 h-2 rounded-full {{ $item['color'] }} shrink-0"></span>
                    <span class="text-[#8A96B0] w-10 shrink-0">{{ $item['time'] }}</span>
                    <span class="text-white font-medium">{{ $item['name'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


{{-- ===== ABOUT ===== --}}
<section id="about" class="py-24 px-[6%] bg-white/[0.02] border-t border-white/[0.06]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">

        <div>
            <span class="inline-block text-lime-skoolia text-xs font-bold tracking-[0.12em] uppercase mb-3">
                Tentang Skoolia
            </span>
            <h2 class="font-sora font-extrabold text-[clamp(1.8rem,3.5vw,2.8rem)] leading-tight tracking-tight mb-4">
                Platform digital untuk sekolah modern
            </h2>
            <p class="text-white/55 text-base leading-relaxed max-w-lg">
                Skoolia dirancang untuk membantu sekolah dan institusi pendidikan bertransformasi secara digital —
                mengganti proses manual yang lambat dengan sistem terpadu yang cepat, akurat, dan mudah digunakan
                oleh semua pihak.
            </p>
        </div>

        <div class="flex flex-col gap-4">
            @foreach([
                ['icon' => '🎯', 'title' => 'Visi',
                 'text'  => 'Menjadi platform manajemen sekolah berbasis web yang terpercaya dan inovatif dalam mendukung transformasi digital di bidang pendidikan.'],
                ['icon' => '🚀', 'title' => 'Misi',
                 'text'  => 'Mengembangkan sistem manajemen sekolah yang terintegrasi, mudah digunakan, dan membantu guru, siswa, serta administrasi bekerja lebih efisien.'],
                ['icon' => '💡', 'title' => 'Solusi Kami',
                 'text'  => 'Menggantikan pengelolaan manual dengan satu platform terpadu yang dapat diakses secara real-time dari mana saja, kapan saja.'],
            ] as $card)
            <div class="bg-white/[0.04] border border-white/[0.08] rounded-2xl p-6
                        hover:border-sky-skoolia/30 hover:bg-sky-skoolia/[0.06] transition-all">
                <div class="text-2xl mb-2">{{ $card['icon'] }}</div>
                <div class="font-sora font-bold text-sky-skoolia mb-2">{{ $card['title'] }}</div>
                <p class="text-white/60 text-sm leading-relaxed">{{ $card['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ===== FEATURES ===== --}}
<section id="features" class="py-24 px-[6%]">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-14">
            <span class="inline-block text-lime-skoolia text-xs font-bold tracking-[0.12em] uppercase mb-3">
                Fitur Unggulan
            </span>
            <h2 class="font-sora font-extrabold text-[clamp(1.8rem,3.5vw,2.8rem)] leading-tight tracking-tight mb-4">
                Semua yang dibutuhkan sekolah,<br>dalam satu platform
            </h2>
            <p class="text-white/55 text-base leading-relaxed max-w-lg mx-auto">
                Dari manajemen jadwal hingga pemantauan tugas akademik —
                Skoolia menyediakan semua tools yang dibutuhkan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach([
                ['icon' => '📅', 'bg' => 'bg-sky-skoolia/15 border-sky-skoolia/20',
                 'title' => 'Manajemen Jadwal',
                 'desc'  => 'Atur jadwal pelajaran, ujian, dan kegiatan sekolah secara terpusat. Otomatis sinkron untuk semua guru dan kelas.'],
                ['icon' => '📚', 'bg' => 'bg-lime-skoolia/15 border-lime-skoolia/20',
                 'title' => 'Tugas Akademik',
                 'desc'  => 'Distribusikan, kumpulkan, dan nilai tugas siswa secara digital. Notifikasi otomatis untuk deadline yang mendekati.'],
                ['icon' => '📊', 'bg' => 'bg-navy/40 border-sky-skoolia/15',
                 'title' => 'Dashboard Terpusat',
                 'desc'  => 'Pantau semua aktivitas sekolah dalam satu tampilan. Data real-time yang memudahkan pengambilan keputusan.'],
                ['icon' => '👥', 'bg' => 'bg-sky-skoolia/15 border-sky-skoolia/20',
                 'title' => 'Manajemen Pengguna',
                 'desc'  => 'Kelola akun guru, siswa, dan admin dengan hak akses yang dapat dikustomisasi sesuai peran masing-masing.'],
                ['icon' => '📱', 'bg' => 'bg-lime-skoolia/15 border-lime-skoolia/20',
                 'title' => 'Akses Multi-Device',
                 'desc'  => 'Dapat diakses dari laptop, tablet, maupun smartphone. Tampilan responsif yang nyaman di semua perangkat.'],
                ['icon' => '📈', 'bg' => 'bg-navy/40 border-sky-skoolia/15',
                 'title' => 'Laporan & Analitik',
                 'desc'  => 'Laporan akademik otomatis yang komprehensif. Analisis tren dan performa siswa dengan visualisasi data yang mudah dipahami.'],
            ] as $feat)
            <div class="card-hover-line bg-white/[0.04] border border-white/[0.07] rounded-2xl p-8
                        hover:-translate-y-1.5 hover:border-sky-skoolia/25 hover:shadow-[0_20px_50px_rgba(0,0,0,0.3)]
                        transition-all">
                <div class="w-13 h-13 rounded-2xl border flex items-center justify-center text-2xl mb-5 {{ $feat['bg'] }}"
                     style="width:52px;height:52px">
                    {{ $feat['icon'] }}
                </div>
                <h3 class="font-sora font-bold text-base mb-2">{{ $feat['title'] }}</h3>
                <p class="text-white/55 text-sm leading-relaxed">{{ $feat['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ===== BENEFITS ===== --}}
<section id="benefits" class="py-24 px-[6%] bg-white/[0.02] border-t border-white/[0.06]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">

        {{-- Left --}}
        <div>
            <span class="inline-block text-lime-skoolia text-xs font-bold tracking-[0.12em] uppercase mb-3">
                Mengapa Skoolia?
            </span>
            <h2 class="font-sora font-extrabold text-[clamp(1.8rem,3.5vw,2.8rem)] leading-tight tracking-tight mb-8">
                Manfaat nyata untuk seluruh ekosistem sekolah
            </h2>

            <div class="flex flex-col gap-5">
                @foreach([
                    ['title' => 'Hemat Waktu Administrasi',
                     'desc'  => 'Kurangi pekerjaan manual hingga 70% dengan otomatisasi jadwal dan distribusi tugas.'],
                    ['title' => 'Koordinasi yang Lebih Baik',
                     'desc'  => 'Guru, admin, dan siswa terhubung dalam satu platform sehingga informasi selalu up-to-date.'],
                    ['title' => 'Minim Kesalahan',
                     'desc'  => 'Sistem digital mengurangi human error yang sering terjadi pada pengelolaan manual.'],
                    ['title' => 'Mudah Digunakan',
                     'desc'  => 'Antarmuka yang intuitif — tidak perlu pelatihan teknis panjang untuk mulai menggunakan Skoolia.'],
                    ['title' => 'Dukung Transformasi Digital',
                     'desc'  => 'Bawa sekolah Anda ke era digital dengan platform yang terus diperbarui sesuai kebutuhan.'],
                ] as $b)
                <div class="flex gap-4 items-start">
                    <div class="w-7 h-7 shrink-0 mt-0.5 rounded-lg flex items-center justify-center text-xs
                                text-lime-skoolia bg-lime-skoolia/15 border border-lime-skoolia/30">✓</div>
                    <div>
                        <strong class="block text-sm font-semibold mb-1">{{ $b['title'] }}</strong>
                        <span class="text-white/55 text-sm leading-relaxed">{{ $b['desc'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Right: Progress visual --}}
        <div class="relative px-6 py-6">
            <div class="absolute -top-6 -right-6 bg-navy-dark/90 border border-sky-skoolia/25
                        rounded-2xl px-5 py-3 backdrop-blur-xl z-10">
                <div class="font-sora font-extrabold text-2xl text-lime-skoolia">3x</div>
                <div class="text-[#8A96B0] text-xs mt-0.5">Lebih Cepat</div>
            </div>

            <div class="bg-white/[0.05] border border-white/10 rounded-2xl p-7 backdrop-blur-xl">
                <div class="font-sora font-bold text-xs text-[#8A96B0] uppercase tracking-widest mb-6">
                    Efisiensi Sekolah
                </div>
                <div class="flex flex-col gap-5">
                    @foreach([
                        ['label' => 'Pengelolaan Jadwal',  'pct' => 95],
                        ['label' => 'Distribusi Tugas',    'pct' => 88],
                        ['label' => 'Administrasi Digital','pct' => 92],
                        ['label' => 'Kepuasan Guru',       'pct' => 97],
                    ] as $p)
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-white/70 font-medium">{{ $p['label'] }}</span>
                            <span class="font-sora font-bold text-lime-skoolia">{{ $p['pct'] }}%</span>
                        </div>
                        <div class="h-2 bg-white/[0.07] rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-sky-skoolia to-lime-skoolia bar-fill"
                                 style="width: {{ $p['pct'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="absolute -bottom-6 -left-6 bg-navy-dark/90 border border-sky-skoolia/25
                        rounded-2xl px-5 py-3 backdrop-blur-xl z-10">
                <div class="font-sora font-extrabold text-2xl text-lime-skoolia">97%</div>
                <div class="text-[#8A96B0] text-xs mt-0.5">Kepuasan Pengguna</div>
            </div>
        </div>
    </div>
</section>


{{-- ===== PRICING ===== --}}
<section id="pricing" class="py-24 px-[6%]">
    <div class="max-w-5xl mx-auto">

        <div class="text-center mb-14">
            <span class="inline-block text-lime-skoolia text-xs font-bold tracking-[0.12em] uppercase mb-3">
                Paket & Harga
            </span>
            <h2 class="font-sora font-extrabold text-[clamp(1.8rem,3.5vw,2.8rem)] leading-tight tracking-tight mb-4">
                Harga yang transparan,<br>sesuai skala sekolah Anda
            </h2>
            <p class="text-white/55 text-base leading-relaxed max-w-md mx-auto">
                Pilih paket yang paling sesuai dengan kebutuhan dan ukuran sekolah Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-start">

            {{-- Starter --}}
            <div class="bg-white/[0.04] border border-white/[0.08] rounded-2xl p-9
                        hover:-translate-y-1 hover:shadow-[0_16px_50px_rgba(0,0,0,0.3)] transition-all">
                <div class="font-sora font-bold text-sky-skoolia mb-1">Starter</div>
                <p class="text-[#8A96B0] text-xs leading-relaxed mb-6">Untuk sekolah kecil yang baru memulai digitalisasi.</p>
                <div class="mb-7">
                    <span class="text-sm text-[#8A96B0] align-super">Rp</span>
                    <span class="font-sora font-extrabold text-4xl text-white">299K</span>
                    <span class="text-sm text-[#8A96B0]"> / bulan</span>
                </div>
                <ul class="flex flex-col gap-3 mb-8 text-sm">
                    @foreach(['Hingga 5 guru','Hingga 150 siswa','Manajemen jadwal dasar','Tugas & pengumpulan'] as $f)
                        <li class="flex items-center gap-2 text-white/70"><span class="text-lime-skoolia font-bold">✓</span>{{ $f }}</li>
                    @endforeach
                    @foreach(['Laporan analitik lanjutan','Dukungan prioritas'] as $f)
                        <li class="flex items-center gap-2 text-white/30"><span class="text-white/20 font-bold">✕</span>{{ $f }}</li>
                    @endforeach
                </ul>
                <a href="#contact" class="block text-center border border-white/15 text-white font-bold text-sm
                                          py-3 rounded-xl hover:border-sky-skoolia hover:text-sky-skoolia transition-all">
                    Mulai Sekarang
                </a>
            </div>

            {{-- Professional (Popular) --}}
            <div class="relative bg-gradient-to-br from-navy/80 to-navy-dark border border-sky-skoolia/40
                        rounded-2xl p-9 shadow-[0_0_0_1px_rgba(77,184,232,0.2),0_20px_60px_rgba(0,0,0,0.4)]
                        scale-[1.03] hover:shadow-[0_30px_70px_rgba(0,0,0,0.5)] transition-all">
                <div class="absolute -top-3.5 left-1/2 -translate-x-1/2
                            bg-gradient-to-r from-sky-skoolia to-lime-skoolia
                            text-navy-dark text-[11px] font-extrabold px-4 py-1 rounded-full uppercase tracking-wider whitespace-nowrap">
                    ⭐ Paling Populer
                </div>
                <div class="font-sora font-bold text-sky-skoolia mb-1">Professional</div>
                <p class="text-[#8A96B0] text-xs leading-relaxed mb-6">Solusi lengkap untuk sekolah menengah yang berkembang.</p>
                <div class="mb-7">
                    <span class="text-sm text-[#8A96B0] align-super">Rp</span>
                    <span class="font-sora font-extrabold text-4xl text-white">699K</span>
                    <span class="text-sm text-[#8A96B0]"> / bulan</span>
                </div>
                <ul class="flex flex-col gap-3 mb-8 text-sm">
                    @foreach(['Hingga 30 guru','Hingga 800 siswa','Manajemen jadwal lengkap','Tugas & penilaian otomatis','Laporan analitik lanjutan'] as $f)
                        <li class="flex items-center gap-2 text-white/70"><span class="text-lime-skoolia font-bold">✓</span>{{ $f }}</li>
                    @endforeach
                    @foreach(['Dukungan prioritas 24/7'] as $f)
                        <li class="flex items-center gap-2 text-white/30"><span class="text-white/20 font-bold">✕</span>{{ $f }}</li>
                    @endforeach
                </ul>
                <a href="#contact" class="block text-center bg-gradient-to-r from-sky-skoolia to-[#3A9DC8]
                                          text-white font-bold text-sm py-3 rounded-xl
                                          shadow-[0_4px_20px_rgba(77,184,232,0.3)]
                                          hover:shadow-[0_8px_30px_rgba(77,184,232,0.5)] hover:-translate-y-0.5 transition-all">
                    Pilih Paket Ini
                </a>
            </div>

            {{-- Enterprise --}}
            <div class="bg-white/[0.04] border border-white/[0.08] rounded-2xl p-9
                        hover:-translate-y-1 hover:shadow-[0_16px_50px_rgba(0,0,0,0.3)] transition-all">
                <div class="font-sora font-bold text-sky-skoolia mb-1">Enterprise</div>
                <p class="text-[#8A96B0] text-xs leading-relaxed mb-6">Untuk sekolah besar atau yayasan dengan kebutuhan khusus.</p>
                <div class="mb-7">
                    <span class="font-sora font-extrabold text-3xl text-white">Custom</span>
                </div>
                <ul class="flex flex-col gap-3 mb-8 text-sm">
                    @foreach(['Guru & siswa tak terbatas','Semua fitur Professional','Integrasi sistem khusus','Branding & kustomisasi','Dukungan prioritas 24/7','Dedicated account manager'] as $f)
                        <li class="flex items-center gap-2 text-white/70"><span class="text-lime-skoolia font-bold">✓</span>{{ $f }}</li>
                    @endforeach
                </ul>
                <a href="#contact" class="block text-center border border-white/15 text-white font-bold text-sm
                                          py-3 rounded-xl hover:border-sky-skoolia hover:text-sky-skoolia transition-all">
                    Hubungi Kami
                </a>
            </div>

        </div>
    </div>
</section>


{{-- ===== CONTACT ===== --}}
<section id="contact" class="py-24 px-[6%] bg-white/[0.02] border-t border-white/[0.06]">
    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-20">

        {{-- Info --}}
        <div>
            <span class="inline-block text-lime-skoolia text-xs font-bold tracking-[0.12em] uppercase mb-3">
                Hubungi Kami
            </span>
            <h2 class="font-sora font-extrabold text-[clamp(1.8rem,3.5vw,2.8rem)] leading-tight tracking-tight mb-4">
                Siap memulai transformasi digital sekolah Anda?
            </h2>
            <p class="text-white/55 text-base leading-relaxed mb-8">
                Tim kami siap membantu Anda menemukan solusi terbaik untuk sekolah Anda.
            </p>

            <div class="flex flex-col gap-5">
                @foreach([
                    ['icon' => '📧', 'title' => 'Email',     'val' => 'hello@skoolia.id'],
                    ['icon' => '📱', 'title' => 'WhatsApp',  'val' => '+62 812-3456-7890'],
                    ['icon' => '📍', 'title' => 'Lokasi',    'val' => 'Jakarta, Indonesia'],
                ] as $c)
                <div class="flex gap-4 items-start">
                    <div class="w-11 h-11 shrink-0 rounded-xl flex items-center justify-center text-xl
                                bg-sky-skoolia/10 border border-sky-skoolia/20">{{ $c['icon'] }}</div>
                    <div>
                        <div class="font-semibold text-sm mb-0.5">{{ $c['title'] }}</div>
                        <div class="text-[#8A96B0] text-sm">{{ $c['val'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('contact.send') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-white/70">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Budi Santoso" required
                           class="bg-white/[0.05] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                                  placeholder-white/30 outline-none focus:border-sky-skoolia transition-colors">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-white/70">Jabatan</label>
                    <input type="text" name="position" placeholder="Kepala Sekolah"
                           class="bg-white/[0.05] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                                  placeholder-white/30 outline-none focus:border-sky-skoolia transition-colors">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-white/70">Nama Sekolah / Institusi</label>
                <input type="text" name="school" placeholder="SMA Negeri 1 Jakarta" required
                       class="bg-white/[0.05] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                              placeholder-white/30 outline-none focus:border-sky-skoolia transition-colors">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-white/70">Email</label>
                    <input type="email" name="email" placeholder="budi@sekolah.sch.id" required
                           class="bg-white/[0.05] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                                  placeholder-white/30 outline-none focus:border-sky-skoolia transition-colors">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-white/70">No. WhatsApp</label>
                    <input type="text" name="phone" placeholder="+62 8xx-xxxx-xxxx"
                           class="bg-white/[0.05] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                                  placeholder-white/30 outline-none focus:border-sky-skoolia transition-colors">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-white/70">Paket yang Diminati</label>
                <select name="package"
                        class="bg-white/[0.05] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                               outline-none focus:border-sky-skoolia transition-colors appearance-none">
                    <option value="" class="bg-navy-dark">-- Pilih Paket --</option>
                    <option value="starter"      class="bg-navy-dark">Starter</option>
                    <option value="professional" class="bg-navy-dark">Professional</option>
                    <option value="enterprise"   class="bg-navy-dark">Enterprise</option>
                    <option value="konsultasi"   class="bg-navy-dark">Belum yakin, ingin konsultasi dulu</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-white/70">Pesan / Pertanyaan</label>
                <textarea name="message" rows="4" placeholder="Ceritakan kebutuhan sekolah Anda..."
                          class="bg-white/[0.05] border border-white/10 rounded-xl px-4 py-3 text-white text-sm
                                 placeholder-white/30 outline-none focus:border-sky-skoolia transition-colors resize-y"></textarea>
            </div>

            @if(session('success'))
                <div class="bg-lime-skoolia/10 border border-lime-skoolia/30 text-lime-skoolia rounded-xl px-4 py-3 text-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <button type="submit"
                    class="bg-gradient-to-br from-lime-skoolia to-lime-dark text-navy-dark font-bold
                           py-3.5 rounded-xl flex items-center justify-center gap-2
                           shadow-[0_4px_20px_rgba(126,211,33,0.25)]
                           hover:shadow-[0_8px_30px_rgba(126,211,33,0.4)] hover:-translate-y-0.5 transition-all">
                Kirim Pesan 🚀
            </button>
        </form>
    </div>
</section>


{{-- ===== CTA BANNER ===== --}}
<section class="py-20 px-[6%]">
    <div class="max-w-5xl mx-auto relative bg-gradient-to-br from-navy/90 to-navy-dark
                border border-sky-skoolia/25 rounded-3xl px-16 py-16 text-center overflow-hidden">
        <div class="absolute w-96 h-96 bg-lime-skoolia/10 rounded-full blur-[90px] -top-24 -right-24 pointer-events-none"></div>
        <div class="absolute w-72 h-72 bg-sky-skoolia/10 rounded-full blur-[90px] -bottom-20 -left-20 pointer-events-none"></div>

        <h2 class="relative font-sora font-extrabold text-[clamp(1.8rem,3vw,2.6rem)] leading-tight mb-4 z-10">
            Mulai perjalanan digital sekolah Anda hari ini 🦉
        </h2>
        <p class="relative text-white/60 text-base leading-relaxed max-w-md mx-auto mb-9 z-10">
            Bergabunglah dengan ratusan sekolah yang telah merasakan manfaat Skoolia.
            Coba gratis selama 30 hari, tanpa kartu kredit.
        </p>
        <div class="relative flex flex-wrap gap-4 justify-center z-10">
            <a href="#contact"
               class="inline-flex items-center gap-2 bg-gradient-to-br from-lime-skoolia to-lime-dark
                      text-navy-dark font-bold px-8 py-3.5 rounded-xl
                      shadow-[0_4px_20px_rgba(126,211,33,0.3)]
                      hover:shadow-[0_8px_30px_rgba(126,211,33,0.4)] hover:-translate-y-0.5 transition-all">
                🚀 Coba Gratis 30 Hari
            </a>
            <a href="#features"
               class="inline-flex items-center gap-2 bg-white/7 border border-white/15
                      text-white font-semibold px-8 py-3.5 rounded-xl
                      hover:bg-sky-skoolia/10 hover:border-sky-skoolia transition-all">
                Pelajari Lebih Lanjut →
            </a>
        </div>
    </div>
</section>

@endsection
