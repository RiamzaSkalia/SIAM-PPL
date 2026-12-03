<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAM — Peta Halaman, Role &amp; Simulasi Interaktif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        siamCream: '#fbf3e8',
                        siamCreamSoft: '#fffaf2',
                        siamBlue: '#2b3990',
                        siamBlueHover: '#1f2a6b',
                        siamIndigo: '#1e1b4b',
                        siamGold: '#fbbf51',
                        siamGoldHover: '#e7ab3b',
                    }
                }
            }
        };
    </script>
    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 4.75rem;
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #fbf3e8;
            color: #1e1b4b;
            overflow-x: hidden;
        }
        .siam-card {
            box-shadow: 0 12px 30px -12px rgba(30, 27, 75, 0.14);
        }
        .transition-smooth {
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="antialiased selection:bg-siamGold selection:text-siamIndigo">

@auth
    @php
        $authUser = auth()->user();
        $authRole = strtolower($authUser->role ?? '');
        $authName = $authUser->name ?? 'Pengguna';
        $dashboardRoute = match ($authRole) {
            'admin' => 'admin.dashboard',
            'dosen' => 'dosen.dashboard',
            'mahasiswa' => 'mahasiswa.dashboard',
            'gupam' => 'pamong.dashboard',
            default => null,
        };
        $dashboardUrl = ($dashboardRoute && \Illuminate\Support\Facades\Route::has($dashboardRoute))
            ? route($dashboardRoute)
            : url('/');
        $roleLabel = match ($authRole) {
            'admin' => 'Admin',
            'dosen' => 'Dosen Pembimbing',
            'mahasiswa' => 'Mahasiswa',
            'gupam' => 'Guru Pamong',
            default => strtoupper($authRole ?: 'Akun'),
        };
    @endphp
@endauth

    <!-- ======================== 1. NAVIGASI ATAS RESPONSIF ======================== -->
    <header class="sticky top-0 z-40 bg-siamBlue/95 backdrop-blur-md text-white border-b border-white/15 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <!-- Brand SIAM -->
            <a href="#beranda" class="flex items-center gap-2.5 min-w-0 shrink-0">
                <span class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3L1 8.4l11 5.4 8.6-4.2V16h2V8.4L12 3z" />
                        <path d="M5.2 12.2v4.3c0 1.9 3 3.5 6.8 3.5s6.8-1.6 6.8-3.5v-4.3L12 15.5l-6.8-3.3z" />
                        <path d="M20.4 15v3.3l-1.2 1.2v2.2h2.8v-2.2l-1.2-1.2V15h-0.4z" />
                    </svg>
                </span>
                <div class="truncate leading-tight">
                    <span class="block text-sm sm:text-base font-extrabold tracking-tight text-white">SIAM</span>
                    <span class="block text-[11px] text-amber-200/90 truncate">Asistensi Mengajar</span>
                </div>
            </a>

            <!-- Navigasi Desktop -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2 text-sm font-semibold" aria-label="Navigasi utama">
                <a href="#beranda" class="px-3.5 py-2 rounded-full text-white/90 hover:text-white hover:bg-white/15 transition-smooth">Beranda</a>
                <a href="#tentang" class="px-3.5 py-2 rounded-full text-white/90 hover:text-white hover:bg-white/15 transition-smooth">Tentang</a>
                <a href="#fitur" class="px-3.5 py-2 rounded-full text-white/90 hover:text-white hover:bg-white/15 transition-smooth">Fitur</a>
                <a href="#panduan" class="px-3.5 py-2 rounded-full text-white/90 hover:text-white hover:bg-white/15 transition-smooth">Panduan</a>

                @auth
                    <a
                        href="{{ $dashboardUrl }}"
                        class="ml-1 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 text-white transition-smooth"
                        title="Buka Dashboard {{ $roleLabel }}"
                    >
                        <span class="w-6 h-6 rounded-full bg-siamGold text-siamIndigo font-extrabold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(mb_substr($authName, 0, 1)) }}
                        </span>
                        <span class="leading-tight text-left max-w-[150px] truncate">
                            <span class="block text-xs font-extrabold text-white truncate">{{ $authName }}</span>
                            <span class="block text-[10px] text-amber-200 leading-none">{{ $roleLabel }}</span>
                        </span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="px-3.5 py-2 rounded-full bg-siamGold hover:bg-siamGoldHover text-siamIndigo font-extrabold text-xs shadow-xs transition-smooth cursor-pointer"
                        >
                            Keluar
                        </button>
                    </form>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="ml-1 px-4 py-2 rounded-full bg-siamGold hover:bg-siamGoldHover text-siamIndigo font-extrabold text-sm shadow-xs transition-smooth"
                    >
                        Masuk / Login
                    </a>
                @endauth
            </nav>

            <!-- Aksi Mobile: Akun / Login + Hamburger -->
            <div class="flex md:hidden items-center gap-2 shrink-0">
                @auth
                    <a
                        href="{{ $dashboardUrl }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-siamGold hover:bg-siamGoldHover text-siamIndigo font-extrabold text-xs shadow-xs transition-smooth max-w-[140px]"
                    >
                        <span class="truncate">{{ $authName }}</span>
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="px-3.5 py-2 rounded-full bg-siamGold hover:bg-siamGoldHover text-siamIndigo font-extrabold text-xs shadow-xs transition-smooth"
                    >
                        Masuk / Login
                    </a>
                @endauth
                <button
                    type="button"
                    id="mobile-menu-btn"
                    aria-expanded="false"
                    aria-controls="mobile-menu-drawer"
                    aria-label="Buka menu navigasi"
                    class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 flex items-center justify-center text-white transition-smooth cursor-pointer"
                >
                    <svg id="mobile-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="mobile-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Drawer Navigasi HP -->
        <div id="mobile-menu-drawer" class="hidden md:hidden bg-siamIndigo border-t border-white/15 px-4 py-3 space-y-1.5">
            <a href="#beranda" class="mobile-nav-item block px-4 py-2.5 rounded-2xl text-sm font-semibold text-white hover:bg-white/10 transition-smooth">Beranda</a>
            <a href="#tentang" class="mobile-nav-item block px-4 py-2.5 rounded-2xl text-sm font-semibold text-white hover:bg-white/10 transition-smooth">Tentang</a>
            <a href="#fitur" class="mobile-nav-item block px-4 py-2.5 rounded-2xl text-sm font-semibold text-white hover:bg-white/10 transition-smooth">Fitur</a>
            <a href="#panduan" class="mobile-nav-item block px-4 py-2.5 rounded-2xl text-sm font-semibold text-white hover:bg-white/10 transition-smooth">Panduan</a>

            @auth
                <div class="pt-2 mt-1 border-t border-white/15 px-2 space-y-2">
                    <div class="text-xs text-slate-200">
                        Login sebagai <strong class="text-white">{{ $authName }}</strong>
                        <span class="text-amber-200">({{ $roleLabel }})</span>
                    </div>
                    <a
                        href="{{ $dashboardUrl }}"
                        class="mobile-nav-item block w-full text-center px-4 py-2.5 rounded-2xl text-sm font-extrabold bg-siamGold text-siamIndigo"
                    >
                        Buka Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full text-center px-4 py-2.5 rounded-2xl text-sm font-bold bg-white/10 hover:bg-white/20 text-white cursor-pointer"
                        >
                            Keluar / Log Out
                        </button>
                    </form>
                </div>
            @else
                <a
                    href="{{ route('login') }}"
                    class="mobile-nav-item block w-full text-left px-4 py-2.5 rounded-2xl text-sm font-extrabold bg-siamGold text-siamIndigo mt-1"
                >
                    Masuk / Login
                </a>
            @endauth
        </div>
    </header>

    <main>
        <!-- ======================== 2. BERANDA (#beranda) ======================== -->
        <section id="beranda" class="bg-gradient-to-br from-siamIndigo via-siamBlue to-[#3949ab] text-white pt-9 pb-14 sm:pt-14 sm:pb-18">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <!-- Kolom Kiri -->
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 text-amber-200 text-xs sm:text-sm font-semibold">
                            <span class="w-2 h-2 rounded-full bg-siamGold"></span>
                            Monitoring Konsultasi, Kartu Konsultasi &amp; Rekognisi MK
                        </div>

                        <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold leading-tight tracking-tight">
                            Sistem Informasi Monitoring dan Kartu Konsultasi <span class="text-siamGold">Asistensi Mengajar</span>
                        </h1>

                        <p class="text-sm sm:text-base text-slate-100/90 leading-relaxed max-w-2xl">
                            Eksplorasi seluruh halaman dan role pengguna (Mahasiswa, Dosen Pembimbing, Admin), uji simulasi kelayakan cetak kartu konsultasi (&ge; 5 sesi disetujui vs &lt; 5 sesi) dan batas SKS rekognisi secara interaktif.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-3 pt-1">
                            <a href="#fitur" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-siamGold hover:bg-siamGoldHover text-siamIndigo font-extrabold text-sm shadow-md transition-smooth">
                                Lihat Peta Halaman &amp; Simulasi
                            </a>
                            @auth
                                <a
                                    href="{{ $dashboardUrl }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-sm transition-smooth"
                                >
                                    Dashboard ({{ $roleLabel }})
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-bold text-sm transition-smooth"
                                >
                                    Masuk / Login
                                </a>
                            @endauth
                            <a href="#panduan" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3.5 rounded-2xl bg-transparent hover:bg-white/10 border border-white/20 text-amber-100 font-semibold text-sm transition-smooth">
                                Panduan
                            </a>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Ringkasan Cepat -->
                    <div class="lg:col-span-5 grid grid-cols-1 gap-3.5">
                        <div class="rounded-3xl bg-white/10 backdrop-blur border border-white/15 p-4 sm:p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-2xl bg-siamGold text-siamIndigo font-extrabold flex items-center justify-center shrink-0 text-sm">
                                &ge;5
                            </span>
                            <div>
                                <h2 class="font-bold text-base text-white">Kelayakan Cetak Kartu Konsultasi</h2>
                                <p class="text-xs sm:text-sm text-slate-200 mt-1 leading-relaxed">
                                    Cetak/unduh PDF kartu konsultasi terbuka saat minimal <strong class="text-amber-200">5 sesi bimbingan</strong> berstatus <em>Disetujui</em> (&lt; 5 sesi belum layak).
                                </p>
                            </div>
                        </div>

                        <div class="rounded-3xl bg-white/10 backdrop-blur border border-white/15 p-4 sm:p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-2xl bg-emerald-400 text-siamIndigo font-extrabold flex items-center justify-center shrink-0 text-sm">
                                SKS
                            </span>
                            <div>
                                <h2 class="font-bold text-base text-white">Rekognisi MK &amp; Pengaturan Batas SKS</h2>
                                <p class="text-xs sm:text-sm text-slate-200 mt-1 leading-relaxed">
                                    Dosen mengatur batas maksimal SKS per mahasiswa dan memverifikasi MK rekognisi; MK yang disetujui terkunci di sisi mahasiswa.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-3xl bg-white/10 backdrop-blur border border-white/15 p-4 sm:p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-2xl bg-sky-300 text-siamIndigo font-extrabold flex items-center justify-center shrink-0 text-sm">
                                3R
                            </span>
                            <div>
                                <h2 class="font-bold text-base text-white">Sinkronisasi Mahasiswa, Dosen &amp; Admin</h2>
                                <p class="text-xs sm:text-sm text-slate-200 mt-1 leading-relaxed">
                                    Perubahan status verifikasi, akumulasi SKS, dan kelayakan cetak saling terhubung antarhalaman dan antar-role.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======================== 3. TENTANG: APA ITU SIAM & MENGAPA SIAM (#tentang) ======================== -->
        <section id="tentang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-10">
            <!-- Apa itu SIAM? -->
            <div class="rounded-3xl bg-white border border-amber-200/90 siam-card p-6 sm:p-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <div class="lg:col-span-7 space-y-3">
                        <span class="inline-block px-3 py-1 rounded-full bg-siamBlue/10 text-siamBlue font-bold text-xs uppercase tracking-wider">
                            Tentang Aplikasi
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-siamIndigo tracking-tight">
                            Apa itu SIAM?
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                            <strong>SIAM</strong> (<em>Sistem Informasi Monitoring dan Kartu Konsultasi Asistensi Mengajar Berbasis Web</em>) adalah aplikasi web untuk mengelola proses konsultasi bimbingan asistensi mengajar antara mahasiswa dan dosen pembimbing secara terstruktur dan terdokumentasi.
                        </p>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Sistem ini mencakup pencatatan log konsultasi, umpan balik dan persetujuan dosen, pemeriksaan kelayakan cetak kartu konsultasi (&ge; 5 sesi disetujui), unggah dokumen pendukung, serta pengajuan mata kuliah rekognisi beserta pengaturan batas maksimal SKS.
                        </p>
                    </div>

                    <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-4 rounded-2xl bg-siamCream border border-amber-200/80">
                            <p class="text-xs font-extrabold uppercase text-siamBlue mb-1">01 &bull; Log Konsultasi</p>
                            <p class="text-xs sm:text-sm font-semibold text-siamIndigo">Catat topik, tanggal, metode &amp; saran dosen pembimbing.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-siamCream border border-amber-200/80">
                            <p class="text-xs font-extrabold uppercase text-siamBlue mb-1">02 &bull; Kartu Konsultasi</p>
                            <p class="text-xs sm:text-sm font-semibold text-siamIndigo">Cetak / unduh PDF otomatis saat &ge; 5 sesi disetujui.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-siamCream border border-amber-200/80">
                            <p class="text-xs font-extrabold uppercase text-siamBlue mb-1">03 &bull; Dokumen Pendukung</p>
                            <p class="text-xs sm:text-sm font-semibold text-siamIndigo">Unggah berkas pendukung.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-siamCream border border-amber-200/80">
                            <p class="text-xs font-extrabold uppercase text-siamBlue mb-1">04 &bull; Rekognisi &amp; SKS</p>
                            <p class="text-xs sm:text-sm font-semibold text-siamIndigo">Kelola pengajuan MK, batas maksimal SKS &amp; status terkunci.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mengapa SIAM? -->
            <div class="space-y-5">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-siamGold/35 text-siamIndigo font-bold text-xs uppercase tracking-wider mb-2">
                        Keunggulan Utama
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-siamIndigo tracking-tight">
                        Mengapa SIAM?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 mt-1 max-w-3xl">
                        Membantu mahasiswa dan dosen menghindari pencatatan terpisah, memastikan syarat bimbingan dan batas SKS dihitung konsisten, serta menjaga kejelasan status di tiap tahap.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5">
                        <span class="w-10 h-10 rounded-2xl bg-siamBlue text-white font-extrabold flex items-center justify-center text-sm mb-3.5">1</span>
                        <h3 class="font-extrabold text-base text-siamIndigo mb-1.5">Verifikasi Bimbingan Jelas</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Setiap sesi konsultasi memiliki status persetujuan dan catatan dosen yang mudah ditinjau kembali.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5">
                        <span class="w-10 h-10 rounded-2xl bg-siamGold text-siamIndigo font-extrabold flex items-center justify-center text-sm mb-3.5">2</span>
                        <h3 class="font-extrabold text-base text-siamIndigo mb-1.5">Ambang Cetak Terukur</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Kelayakan cetak dan unduh PDF kartu konsultasi terikat jelas pada syarat minimal 5 sesi disetujui.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5">
                        <span class="w-10 h-10 rounded-2xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-sm mb-3.5">3</span>
                        <h3 class="font-extrabold text-base text-siamIndigo mb-1.5">Batas SKS Terkendali</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Batas maksimal SKS per mahasiswa dan akumulasi SKS disetujui tampil selaras di detail maupun monitoring.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5">
                        <span class="w-10 h-10 rounded-2xl bg-siamIndigo text-white font-extrabold flex items-center justify-center text-sm mb-3.5">4</span>
                        <h3 class="font-extrabold text-base text-siamIndigo mb-1.5">Sinkron &amp; Terkunci</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Persetujuan dosen langsung memperbarui status antar-role dan mengunci aksi hapus pada MK yang disetujui.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======================== 4. FITUR: PETA HALAMAN, SIMULASI & SINKRONISASI (#fitur) ======================== -->
        <section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-14">
            <!-- A. Peta Seluruh Halaman per Role -->
            <div class="space-y-6">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-siamBlue/10 text-siamBlue font-bold text-xs uppercase tracking-wider mb-2">
                            Fitur &amp; Pemetaan Role
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-siamIndigo tracking-tight">
                            Peta Seluruh Halaman per Role
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 mt-1">
                            Pilih filter role (Mahasiswa, Dosen Pembimbing, atau Admin) lalu klik kartu halaman untuk melihat detail rute, fitur, dan aturannya.
                        </p>
                    </div>

                    <div class="px-4 py-2.5 rounded-2xl bg-white border border-amber-200/80 text-xs sm:text-sm font-bold text-siamBlue shadow-2xs self-start md:self-auto">
                        <span id="page-count-label">Menampilkan 10 Halaman</span>
                    </div>
                </div>

                <!-- Tombol Filter Role -->
                <div class="flex flex-wrap gap-2.5" role="group" aria-label="Filter role pengguna">
                    <button type="button" data-role-filter="ALL" class="role-filter-btn px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-siamBlue text-white shadow-xs transition-smooth cursor-pointer">
                        Semua Role
                    </button>
                    <button type="button" data-role-filter="MAHASISWA" class="role-filter-btn px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-white text-siamIndigo border border-slate-200 hover:border-siamBlue transition-smooth cursor-pointer">
                        Mahasiswa
                    </button>
                    <button type="button" data-role-filter="DOSEN" class="role-filter-btn px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-white text-siamIndigo border border-slate-200 hover:border-siamBlue transition-smooth cursor-pointer">
                        Dosen Pembimbing
                    </button>
                    <button type="button" data-role-filter="ADMIN" class="role-filter-btn px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-white text-siamIndigo border border-slate-200 hover:border-siamBlue transition-smooth cursor-pointer">
                        Admin
                    </button>
                </div>

                <!-- Grid Kartu Halaman + Panel Detail -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <div id="pages-grid" class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Diisi oleh JS -->
                    </div>
                    <aside id="page-detail-card" class="lg:col-span-5 lg:sticky lg:top-20 rounded-3xl bg-white border border-amber-200/90 siam-card p-5 sm:p-6">
                        <!-- Diisi oleh JS -->
                    </aside>
                </div>
            </div>

            <!-- B. Simulasi Interaktif: Kelayakan Cetak Kartu (>= 5 vs < 5 Sesi) & Rekognisi / Batas SKS -->
            <div class="rounded-3xl bg-white/80 border border-amber-200/90 siam-card p-6 sm:p-8 space-y-6">
                <div class="max-w-3xl">
                    <span class="inline-block px-3 py-1 rounded-full bg-siamGold/35 text-siamIndigo font-bold text-xs uppercase tracking-wider mb-2">
                        Simulasi Interaktif
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-siamIndigo tracking-tight">
                        Simulasi Kelayakan Cetak Kartu (&ge; 5 vs &lt; 5 Sesi) &amp; Batas SKS Rekognisi
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 mt-1">
                        Uji perubahan status cetak/unduh PDF kartu konsultasi saat jumlah sesi disetujui di bawah 5 atau minimal 5 sesi, serta ubah batas maksimal SKS dan setujui mata kuliah rekognisi.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Simulator 1: Kelayakan Cetak Kartu Konsultasi -->
                    <div class="rounded-3xl bg-white border border-slate-200/90 p-5 sm:p-6 flex flex-col justify-between space-y-5">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-siamBlue/10 text-siamBlue">
                                    Simulasi Kartu Konsultasi
                                </span>
                                <span id="sim-card-badge" class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                                    &lt; 5 Sesi (Belum Layak)
                                </span>
                            </div>

                            <div>
                                <h3 class="text-lg font-extrabold text-siamIndigo">Syarat Cetak / Unduh PDF (&ge; 5 Sesi Disetujui)</h3>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                    Sesuaikan jumlah sesi konsultasi berstatus <strong>Disetujui</strong> untuk melihat perbedaan kondisi di bawah 5 sesi dan minimal 5 sesi.
                                </p>
                            </div>

                            <div class="p-4 rounded-2xl bg-siamCream border border-amber-200/80 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase text-slate-600">Sesi Disetujui</span>
                                    <span id="sim-session-text" class="text-xl font-extrabold text-siamBlue">2 / 5 Sesi</span>
                                </div>
                                <div class="flex items-center justify-between text-xs font-semibold text-slate-600 pt-0.5">
                                    <span>Target Minimal: 5 Sesi Disetujui</span>
                                    <span id="sim-session-pct" class="font-extrabold text-siamIndigo">40%</span>
                                </div>
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <button type="button" id="btn-dec-sesi" class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-xs sm:text-sm font-extrabold text-siamIndigo transition-smooth cursor-pointer">
                                        -1 Sesi
                                    </button>
                                    <button type="button" id="btn-inc-sesi" class="px-3.5 py-2 rounded-xl bg-siamBlue hover:bg-siamBlueHover text-xs sm:text-sm font-extrabold text-white transition-smooth cursor-pointer">
                                        +1 Sesi Disetujui
                                    </button>
                                    <button type="button" id="btn-preset-kurang" class="px-3 py-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-xs font-bold text-amber-950 transition-smooth cursor-pointer">
                                        Set &lt; 5 (2 Sesi)
                                    </button>
                                    <button type="button" id="btn-preset-layak" class="px-3 py-2 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-xs font-bold text-emerald-950 transition-smooth cursor-pointer">
                                        Set &ge; 5 (5 Sesi)
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="sim-card-result" class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-950 leading-relaxed">
                            Saat ini sesi disetujui <strong>2/5 (&lt; 5 sesi)</strong>. Kartu konsultasi belum memenuhi syarat minimal 5 sesi disetujui untuk dicetak atau diunduh sebagai PDF.
                        </div>
                    </div>

                    <!-- Simulator 2: Rekognisi Mata Kuliah & Batas Maksimal SKS -->
                    <div class="rounded-3xl bg-white border border-slate-200/90 p-5 sm:p-6 flex flex-col justify-between space-y-5">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-siamIndigo/10 text-siamIndigo">
                                    Simulasi Rekognisi &amp; Batas SKS
                                </span>
                                <span id="sim-sks-badge" class="px-3 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-900">
                                    5 / 20 SKS
                                </span>
                            </div>

                            <div>
                                <h3 class="text-lg font-extrabold text-siamIndigo">Pengaturan Batas Maksimal SKS &amp; Status MK</h3>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                    Ubah batas maksimal SKS mahasiswa (misalnya dari 20 ke 15 atau 24) dan setujui mata kuliah yang masih pending.
                                </p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-siamCream border border-amber-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                <label for="sim-sks-limit" class="text-xs sm:text-sm font-bold text-siamIndigo">
                                    Batas Maksimal SKS (1–24)
                                </label>
                                <div class="flex items-center gap-2">
                                    <input
                                        id="sim-sks-limit"
                                        type="number"
                                        min="1"
                                        max="24"
                                        value="20"
                                        class="w-20 px-3 py-1.5 rounded-xl border border-slate-300 bg-white font-bold text-sm text-siamIndigo text-center"
                                    >
                                    <button type="button" id="btn-sim-sks-reset" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-xs font-bold text-slate-700 transition-smooth cursor-pointer">
                                        Reset (20)
                                    </button>
                                </div>
                            </div>

                            <div id="sim-mk-items" class="space-y-2">
                                <!-- Diisi oleh JS -->
                            </div>
                        </div>

                        <div id="sim-sks-result" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-950 leading-relaxed">
                            Akumulasi SKS disetujui (<strong>5 / 20 SKS</strong>) masih dalam batas maksimal. Mata kuliah berstatus <strong>Disetujui</strong> otomatis menampilkan aksi <strong>Terkunci</strong>.
                        </div>
                    </div>
                </div>
            </div>

            <!-- C. Alur Sinkronisasi Antar-Role -->
            <div class="space-y-5">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-siamBlue/10 text-siamBlue font-bold text-xs uppercase tracking-wider mb-2">
                        Sinkronisasi Lintas Role
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-siamIndigo tracking-tight">
                        Alur Sinkronisasi Antar-Role
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 mt-1">
                        Hubungan data dan status antara Mahasiswa, Dosen Pembimbing, dan Admin saat terjadi perubahan aksi.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5 space-y-2.5">
                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-siamBlue/10 text-siamBlue">
                            Konsultasi &rarr; Cetak Kartu
                        </span>
                        <h3 class="font-extrabold text-base text-siamIndigo">Mahasiswa &harr; Dosen</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Mahasiswa mengajukan log bimbingan &rarr; Dosen menyetujui/menolak di verifikasi &rarr; Jumlah sesi disetujui naik di dashboard &amp; detail bimbingan &rarr; Kartu konsultasi layak cetak/PDF saat &ge; 5 sesi.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5 space-y-2.5">
                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-900">
                            Rekognisi &amp; Batas SKS
                        </span>
                        <h3 class="font-extrabold text-base text-siamIndigo">Mahasiswa &harr; Dosen</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Mahasiswa menambah/menghapus MK rekognisi &rarr; Dosen mengatur batas maksimal SKS &amp; memverifikasi MK &rarr; SKS disetujui terakumulasi &amp; MK berstatus Disetujui terkunci di sisi mahasiswa.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5 space-y-2.5">
                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-950">
                            Pemetaan &amp; Dokumen
                        </span>
                        <h3 class="font-extrabold text-base text-siamIndigo">Admin &harr; Mahasiswa &amp; Dosen</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Admin mengatur data master, pemetaan bimbingan, dan rekap rekognisi/PDF &rarr; Mahasiswa &amp; Dosen mengakses data bimbingan serta dokumen pendukung yang terhubung.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======================== 5. PANDUAN & CHECKLIST PRA-HOSTING (#panduan) ======================== -->
        <section id="panduan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-10">
            <div class="space-y-5">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-siamBlue/10 text-siamBlue font-bold text-xs uppercase tracking-wider mb-2">
                        Panduan
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-siamIndigo tracking-tight">
                        Panduan Penggunaan
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 mt-1">
                        Langkah singkat penggunaan tiap role pada SIAM.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5 space-y-2">
                        <p class="text-xs font-extrabold uppercase text-siamBlue">Panduan 01 &bull; Mahasiswa</p>
                        <h3 class="font-extrabold text-base text-siamIndigo">Catat Log, Upload Dokumen &amp; Cetak Kartu</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Isi log konsultasi, unggah dokumen pendukung, ajukan mata kuliah rekognisi, dan cek kelayakan cetak kartu konsultasi (&ge; 5 sesi disetujui).
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5 space-y-2">
                        <p class="text-xs font-extrabold uppercase text-siamBlue">Panduan 02 &bull; Dosen Pembimbing</p>
                        <h3 class="font-extrabold text-base text-siamIndigo">Verifikasi Sesi, Atur Batas SKS &amp; Rekognisi</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Setujui atau tolak sesi konsultasi, atur batas maksimal SKS mahasiswa, dan verifikasi mata kuliah rekognisi pada detail maupun monitoring.
                        </p>
                    </div>

                    <div class="rounded-3xl bg-white border border-amber-200/80 siam-card p-5 space-y-2">
                        <p class="text-xs font-extrabold uppercase text-siamBlue">Panduan 03 &bull; Admin</p>
                        <h3 class="font-extrabold text-base text-siamIndigo">Kelola Data Master &amp; Pemetaan Bimbingan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Atur periode aktif, data master dosen, mahasiswa, sekolah mitra, pemetaan dosen pembimbing, dan rekap rekognisi mata kuliah.
                        </p>
                    </div>
                </div>
            </div>

        </section>
    </main>

    <!-- ======================== 6. FOOTER SEDERHANA ======================== -->
    <footer class="bg-siamIndigo text-slate-200 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm">
            <div class="font-bold text-white">
                &copy; 2026 SIAM
            </div>
            <div class="text-slate-300 text-center sm:text-right">
                Sistem Informasi Monitoring dan Kartu Konsultasi Asistensi Mengajar
            </div>
        </div>
    </footer>

    <!-- ======================== JAVASCRIPT INTERAKTIF ======================== -->
    <script>
        (function () {
            const isLoggedIn = @json(auth()->check());
            const primaryActionUrl = @json(auth()->check() ? $dashboardUrl : route('login'));
            const primaryActionLabel = @json(auth()->check() ? 'Buka Dashboard (' . $roleLabel . ')' : 'Masuk / Login ke SIAM');

            // 1. Navigasi HP (Drawer)
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
            const iconOpen = document.getElementById('mobile-icon-open');
            const iconClose = document.getElementById('mobile-icon-close');

            function setMobileMenu(open) {
                mobileMenuDrawer.classList.toggle('hidden', !open);
                iconOpen.classList.toggle('hidden', open);
                iconClose.classList.toggle('hidden', !open);
                mobileMenuBtn.setAttribute('aria-expanded', String(open));
            }

            mobileMenuBtn.addEventListener('click', function () {
                const isOpen = mobileMenuDrawer.classList.contains('hidden');
                setMobileMenu(isOpen);
            });

            document.querySelectorAll('.mobile-nav-item').forEach(function (item) {
                item.addEventListener('click', function () {
                    setMobileMenu(false);
                });
            });

            // 2. Data Peta Seluruh Halaman per Role
            const siamPages = [
                {
                    id: 'mhs-dashboard',
                    role: 'MAHASISWA',
                    roleLabel: 'Mahasiswa',
                    badgeClass: 'bg-siamBlue/10 text-siamBlue',
                    title: 'Dashboard Mahasiswa',
                    route: '/mahasiswa/dashboard',
                    summary: 'Ringkasan status bimbingan, jumlah sesi disetujui, progres kelayakan cetak kartu, dan ringkasan rekognisi/dokumen.',
                    features: [
                        'Menampilkan progres sesi konsultasi disetujui menuju ambang minimal 5 sesi.',
                        'Pintasan menuju pencatatan konsultasi, kartu konsultasi, dokumen, dan rekognisi MK.'
                    ],
                    rules: [
                        'Status kelayakan cetak kartu konsultasi muncul saat sesi disetujui >= 5.'
                    ]
                },
                {
                    id: 'mhs-konsultasi',
                    role: 'MAHASISWA',
                    roleLabel: 'Mahasiswa',
                    badgeClass: 'bg-siamBlue/10 text-siamBlue',
                    title: 'Konsultasi & Catat Log Bimbingan',
                    route: '/mahasiswa/konsultasi',
                    summary: 'Daftar riwayat sesi konsultasi mahasiswa beserta form pencatatan log bimbingan baru dan status verifikasi dosen.',
                    features: [
                        'Mencatat tanggal, topik/materi bimbingan, serta catatan sesi.',
                        'Memantau status tiap sesi (Menunggu / Disetujui / Ditolak) dan umpan balik dosen.'
                    ],
                    rules: [
                        'Input kosong atau tidak valid ditolak oleh validasi form.',
                        'Hanya sesi yang disetujui dosen yang dihitung ke syarat cetak kartu.'
                    ]
                },
                {
                    id: 'mhs-kartu',
                    role: 'MAHASISWA',
                    roleLabel: 'Mahasiswa',
                    badgeClass: 'bg-siamBlue/10 text-siamBlue',
                    title: 'Kartu Konsultasi & Cetak / PDF',
                    route: '/mahasiswa/kartu-konsultasi',
                    summary: 'Halaman kartu konsultasi bimbingan yang mengatur akses cetak dan unduh PDF berdasarkan kelayakan sesi disetujui.',
                    features: [
                        'Menampilkan rekap sesi bimbingan yang telah disetujui dosen pembimbing.',
                        'Menyediakan aksi cetak / unduh PDF kartu konsultasi saat memenuhi syarat.'
                    ],
                    rules: [
                        'Kurang dari 5 sesi disetujui (< 5): belum layak cetak/unduh PDF.',
                        'Minimal 5 sesi disetujui (>= 5): layak cetak dan unduh PDF kartu konsultasi.'
                    ]
                },
                {
                    id: 'mhs-dokumen',
                    role: 'MAHASISWA',
                    roleLabel: 'Mahasiswa',
                    badgeClass: 'bg-siamBlue/10 text-siamBlue',
                    title: 'Dokumen Pendukung Mahasiswa',
                    route: '/mahasiswa/dokumen',
                    summary: 'Halaman unggah dan daftar dokumen pendukung asistensi mengajar milik mahasiswa.',
                    features: [
                        'Mengunggah berkas dokumen sesuai format dan ukuran yang diizinkan.',
                        'Melihat daftar dokumen yang sudah terunggah dan mengakses berkas tersimpan.'
                    ],
                    rules: [
                        'Pastikan storage link aktif dan path file dapat diakses saat pengujian.'
                    ]
                },
                {
                    id: 'mhs-rekognisi',
                    role: 'MAHASISWA',
                    roleLabel: 'Mahasiswa',
                    badgeClass: 'bg-siamBlue/10 text-siamBlue',
                    title: 'Rekognisi Mata Kuliah (Mahasiswa)',
                    route: '/mahasiswa/rekognisi',
                    summary: 'Halaman pengajuan, daftar, dan pengelolaan mata kuliah rekognisi beserta informasi batas SKS dan status verifikasi.',
                    features: [
                        'Menambah mata kuliah rekognisi dan memantau akumulasi SKS serta batas maksimal SKS.',
                        'Menghapus pengajuan mata kuliah yang belum terkunci.'
                    ],
                    rules: [
                        'Mata kuliah berstatus Disetujui terkunci dan tidak dapat dihapus oleh mahasiswa.'
                    ]
                },
                {
                    id: 'dsn-dashboard',
                    role: 'DOSEN',
                    roleLabel: 'Dosen Pembimbing',
                    badgeClass: 'bg-emerald-100 text-emerald-900',
                    title: 'Dashboard Dosen Pembimbing',
                    route: '/dosen/dashboard',
                    summary: 'Ringkasan antrean verifikasi bimbingan, jumlah mahasiswa bimbingan, dan pemantauan rekognisi.',
                    features: [
                        'Akses cepat ke sesi konsultasi yang menunggu verifikasi.',
                        'Ringkasan aktivitas bimbingan mahasiswa yang diampu.'
                    ],
                    rules: [
                        'Hanya dapat diakses oleh akun dengan role Dosen Pembimbing.'
                    ]
                },
                {
                    id: 'dsn-bimbingan',
                    role: 'DOSEN',
                    roleLabel: 'Dosen Pembimbing',
                    badgeClass: 'bg-emerald-100 text-emerald-900',
                    title: 'Mahasiswa Bimbingan & Verifikasi Sesi',
                    route: '/dosen/mahasiswa-bimbingan',
                    summary: 'Daftar mahasiswa bimbingan, halaman detail bimbingan per mahasiswa, serta aksi setujui/tolak sesi konsultasi.',
                    features: [
                        'Meninjau log konsultasi tiap mahasiswa dan memberikan keputusan Setujui atau Tolak.',
                        'Melihat rekap sesi disetujui dan kelayakan cetak kartu konsultasi mahasiswa.'
                    ],
                    rules: [
                        'Persetujuan atau penolakan sesi langsung memperbarui jumlah sesi disetujui mahasiswa.'
                    ]
                },
                {
                    id: 'dsn-rekognisi',
                    role: 'DOSEN',
                    roleLabel: 'Dosen Pembimbing',
                    badgeClass: 'bg-emerald-100 text-emerald-900',
                    title: 'Rekognisi & Batas Maksimal SKS (Dosen)',
                    route: '/dosen/rekognisi',
                    summary: 'Halaman monitoring rekognisi, detail rekognisi per mahasiswa, pengaturan batas maksimal SKS, dan verifikasi MK.',
                    features: [
                        'Mengatur batas maksimal SKS per mahasiswa dan memantau total SKS disetujui.',
                        'Menyetujui atau menolak mata kuliah rekognisi yang diajukan mahasiswa.'
                    ],
                    rules: [
                        'Batas maksimal SKS dan akumulasi SKS disetujui harus konsisten antara detail dan monitoring.'
                    ]
                },
                {
                    id: 'adm-dashboard',
                    role: 'ADMIN',
                    roleLabel: 'Admin',
                    badgeClass: 'bg-amber-100 text-amber-950',
                    title: 'Dashboard & Master Data Admin',
                    route: '/admin/dashboard',
                    summary: 'Pusat pengelolaan data master (akun/pengguna, dosen, mahasiswa, sekolah) dan pemetaan bimbingan asistensi mengajar.',
                    features: [
                        'Mengelola data master dan relasi pemetaan mahasiswa dengan dosen pembimbing.',
                        'Menjaga konsistensi data rujukan yang dipakai modul konsultasi dan rekognisi.'
                    ],
                    rules: [
                        'Akses khusus role Admin; akses lintas role dari akun non-admin harus ditolak.'
                    ]
                },
                {
                    id: 'adm-rekognisi',
                    role: 'ADMIN',
                    roleLabel: 'Admin',
                    badgeClass: 'bg-amber-100 text-amber-950',
                    title: 'Rekap & Monitoring Rekognisi Admin',
                    route: '/admin/rekognisi',
                    summary: 'Halaman rekapitulasi dan pemantauan data rekognisi mata kuliah di tingkat program/admin.',
                    features: [
                        'Melihat rekap pengajuan dan status rekognisi mahasiswa.',
                        'Memeriksa kelengkapan data sebelum rekap akhir atau ekspor.'
                    ],
                    rules: [
                        'Menampilkan data rekap sesuai hak akses Admin.'
                    ]
                }
            ];

            let activeRoleFilter = 'ALL';
            let selectedPageId = siamPages[0].id;

            const pagesGrid = document.getElementById('pages-grid');
            const pageDetailCard = document.getElementById('page-detail-card');
            const pageCountLabel = document.getElementById('page-count-label');

            function getFilteredPages() {
                if (activeRoleFilter === 'ALL') return siamPages;
                return siamPages.filter(function (p) { return p.role === activeRoleFilter; });
            }

            function renderPageDetail(page) {
                if (!page || !pageDetailCard) return;
                const featuresHtml = page.features.map(function (f) {
                    return '<li class="flex items-start gap-2 text-xs sm:text-sm text-slate-700"><span class="w-1.5 h-1.5 rounded-full bg-siamBlue mt-2 shrink-0"></span><span>' + f + '</span></li>';
                }).join('');

                const rulesHtml = page.rules.map(function (r) {
                    return '<li class="flex items-start gap-2 text-xs sm:text-sm text-amber-950"><span class="font-bold shrink-0">&bull;</span><span>' + r + '</span></li>';
                }).join('');

                pageDetailCard.innerHTML =
                    '<div class="space-y-4">' +
                        '<div class="flex items-center justify-between gap-2 flex-wrap">' +
                            '<span class="px-3 py-1 rounded-full text-xs font-extrabold ' + page.badgeClass + '">' + page.roleLabel + '</span>' +
                        '</div>' +
                        '<div>' +
                            '<h3 class="text-xl font-extrabold text-siamIndigo">' + page.title + '</h3>' +
                            '<p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">' + page.summary + '</p>' +
                        '</div>' +
                        '<div class="pt-1">' +
                            '<p class="text-xs font-extrabold uppercase tracking-wider text-siamBlue mb-2">Fungsi Utama</p>' +
                            '<ul class="space-y-2">' + featuresHtml + '</ul>' +
                        '</div>' +
                        '<div class="p-4 rounded-2xl bg-amber-50 border border-amber-200/90">' +
                            '<p class="text-xs font-extrabold uppercase tracking-wider text-amber-900 mb-1.5">Aturan &amp; Catatan Uji</p>' +
                            '<ul class="space-y-1.5">' + rulesHtml + '</ul>' +
                        '</div>' +
                        '</div>' +
                    '</div>';
            }

            function renderPagesGrid() {
                const filtered = getFilteredPages();
                if (!filtered.some(function (p) { return p.id === selectedPageId; })) {
                    selectedPageId = filtered[0] ? filtered[0].id : null;
                }

                pageCountLabel.textContent = 'Menampilkan ' + filtered.length + ' Halaman';

                pagesGrid.innerHTML = filtered.map(function (page) {
                    const isSelected = page.id === selectedPageId;
                    const activeBorder = isSelected
                        ? 'border-siamBlue ring-2 ring-siamBlue/20 bg-siamCreamSoft'
                        : 'border-amber-200/80 bg-white hover:border-siamBlue/60';
                    return (
                        '<button type="button" data-page-id="' + page.id + '" class="page-card-item text-left rounded-3xl border ' + activeBorder + ' siam-card p-4 sm:p-5 transition-smooth flex flex-col justify-between gap-3 cursor-pointer">' +
                            '<div class="space-y-2">' +
                                '<div class="flex items-center justify-between gap-2">' +
                                    '<span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold ' + page.badgeClass + '">' + page.roleLabel + '</span>' +
                                '</div>' +
                                '<h3 class="font-extrabold text-sm sm:text-base text-siamIndigo leading-snug">' + page.title + '</h3>' +
                                '<p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">' + page.summary + '</p>' +
                            '</div>' +
                        '</button>'
                    );
                }).join('');

                document.querySelectorAll('.page-card-item').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        selectedPageId = btn.getAttribute('data-page-id');
                        renderPagesGrid();
                    });
                });

                const currentPage = siamPages.find(function (p) { return p.id === selectedPageId; });
                renderPageDetail(currentPage);
            }

            document.querySelectorAll('.role-filter-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeRoleFilter = btn.getAttribute('data-role-filter');
                    document.querySelectorAll('.role-filter-btn').forEach(function (b) {
                        const active = b.getAttribute('data-role-filter') === activeRoleFilter;
                        b.className = active
                            ? 'role-filter-btn px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-siamBlue text-white shadow-xs transition-smooth cursor-pointer'
                            : 'role-filter-btn px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold bg-white text-siamIndigo border border-slate-200 hover:border-siamBlue transition-smooth cursor-pointer';
                    });
                    renderPagesGrid();
                });
            });

            renderPagesGrid();

            // 3. Simulasi 1: Kelayakan Cetak Kartu Konsultasi (>= 5 vs < 5 sesi)
            let approvedSessions = 2;
            const simSessionText = document.getElementById('sim-session-text');
            const simSessionPct = document.getElementById('sim-session-pct');
            const simCardBadge = document.getElementById('sim-card-badge');
            const simCardResult = document.getElementById('sim-card-result');

            function renderCardSimulation() {
                const eligible = approvedSessions >= 5;
                const pct = Math.min(100, Math.round((approvedSessions / 5) * 100));

                simSessionText.textContent = approvedSessions + ' / 5 Sesi';
                if (simSessionPct) {
                    simSessionPct.textContent = pct + '%';
                    simSessionPct.className = 'font-extrabold ' + (eligible ? 'text-emerald-700' : 'text-siamIndigo');
                }

                if (eligible) {
                    simCardBadge.textContent = '>= 5 Sesi (Layak Cetak)';
                    simCardBadge.className = 'px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-900';
                    simCardResult.className = 'p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-950 leading-relaxed';
                    simCardResult.innerHTML =
                        'Sesi disetujui sudah <strong>' + approvedSessions + '/5 (&ge; 5 sesi)</strong>. Mahasiswa <strong>layak</strong> mencetak dan mengunduh kartu konsultasi dalam format PDF.';
                } else {
                    const kurang = 5 - approvedSessions;
                    simCardBadge.textContent = '< 5 Sesi (Belum Layak)';
                    simCardBadge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900';
                    simCardResult.className = 'p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-950 leading-relaxed';
                    simCardResult.innerHTML =
                        'Saat ini sesi disetujui <strong>' + approvedSessions + '/5 (&lt; 5 sesi)</strong>. Masih kurang <strong>' + kurang + ' sesi disetujui</strong> agar kartu konsultasi layak dicetak atau diunduh sebagai PDF.';
                }
            }

            document.getElementById('btn-dec-sesi').addEventListener('click', function () {
                approvedSessions = Math.max(0, approvedSessions - 1);
                renderCardSimulation();
            });
            document.getElementById('btn-inc-sesi').addEventListener('click', function () {
                approvedSessions = Math.min(10, approvedSessions + 1);
                renderCardSimulation();
            });
            document.getElementById('btn-preset-kurang').addEventListener('click', function () {
                approvedSessions = 2;
                renderCardSimulation();
            });
            document.getElementById('btn-preset-layak').addEventListener('click', function () {
                approvedSessions = 5;
                renderCardSimulation();
            });
            renderCardSimulation();

            // 4. Simulasi 2: Rekognisi MK & Pengaturan Batas Maksimal SKS
            let maxSksLimit = 20;
            let mkList = [
                { id: 'mk1', code: 'PK-401', name: 'Perencanaan Pembelajaran', sks: 3, status: 'APPROVED' },
                { id: 'mk2', code: 'PK-405', name: 'Evaluasi Pembelajaran', sks: 2, status: 'APPROVED' },
                { id: 'mk3', code: 'PK-412', name: 'Microteaching Lanjut', sks: 4, status: 'PENDING' },
                { id: 'mk4', code: 'PK-418', name: 'Pengembangan Media Ajar', sks: 3, status: 'PENDING' }
            ];

            const sksLimitInput = document.getElementById('sim-sks-limit');
            const simMkItems = document.getElementById('sim-mk-items');
            const simSksBadge = document.getElementById('sim-sks-badge');
            const simSksResult = document.getElementById('sim-sks-result');

            function renderSksSimulation() {
                const approvedSks = mkList
                    .filter(function (m) { return m.status === 'APPROVED'; })
                    .reduce(function (acc, m) { return acc + m.sks; }, 0);

                const overLimit = approvedSks > maxSksLimit;
                simSksBadge.textContent = approvedSks + ' / ' + maxSksLimit + ' SKS';
                simSksBadge.className = 'px-3 py-1 rounded-full text-xs font-extrabold ' +
                    (overLimit ? 'bg-rose-100 text-rose-900' : 'bg-sky-100 text-sky-900');

                simMkItems.innerHTML = mkList.map(function (mk) {
                    const isApproved = mk.status === 'APPROVED';
                    const statusBadge = isApproved
                        ? '<span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-900">Disetujui</span>'
                        : '<span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-950">Menunggu</span>';

                    const actionControl = isApproved
                        ? '<span class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Terkunci</span>'
                        : '<button type="button" data-approve-mk="' + mk.id + '" class="px-3 py-1 rounded-xl text-[11px] font-extrabold bg-siamBlue hover:bg-siamBlueHover text-white transition-smooth cursor-pointer">Setujui MK</button>';

                    return (
                        '<div class="p-3 rounded-2xl border border-slate-200/80 bg-siamCreamSoft flex items-center justify-between gap-2">' +
                            '<div class="min-w-0">' +
                                '<p class="text-xs sm:text-sm font-bold text-siamIndigo truncate">' + mk.code + ' &bull; ' + mk.name + '</p>' +
                                '<div class="flex items-center gap-2 mt-1">' +
                                    '<span class="text-xs font-semibold text-slate-600">' + mk.sks + ' SKS</span>' +
                                    statusBadge +
                                '</div>' +
                            '</div>' +
                            '<div class="shrink-0">' + actionControl + '</div>' +
                        '</div>'
                    );
                }).join('');

                document.querySelectorAll('[data-approve-mk]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const targetId = btn.getAttribute('data-approve-mk');
                        mkList = mkList.map(function (item) {
                            if (item.id === targetId) {
                                return Object.assign({}, item, { status: 'APPROVED' });
                            }
                            return item;
                        });
                        renderSksSimulation();
                    });
                });

                if (overLimit) {
                    simSksResult.className = 'p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-950 leading-relaxed';
                    simSksResult.innerHTML =
                        'Perhatian: akumulasi SKS disetujui (<strong>' + approvedSks + ' SKS</strong>) melebihi batas maksimal <strong>' + maxSksLimit + ' SKS</strong>. Mata kuliah berstatus <strong>Disetujui</strong> tetap tampil <strong>Terkunci</strong>.';
                } else {
                    simSksResult.className = 'p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-950 leading-relaxed';
                    simSksResult.innerHTML =
                        'Akumulasi SKS disetujui (<strong>' + approvedSks + ' / ' + maxSksLimit + ' SKS</strong>) masih dalam batas maksimal. Mata kuliah berstatus <strong>Disetujui</strong> otomatis menampilkan aksi <strong>Terkunci</strong>.';
                }
            }

            sksLimitInput.addEventListener('input', function () {
                const parsed = parseInt(sksLimitInput.value, 10);
                if (!Number.isNaN(parsed) && parsed >= 1 && parsed <= 24) {
                    maxSksLimit = parsed;
                } else if (!Number.isNaN(parsed) && parsed > 24) {
                    maxSksLimit = 24;
                    sksLimitInput.value = '24';
                } else if (!Number.isNaN(parsed) && parsed < 1) {
                    maxSksLimit = 1;
                    sksLimitInput.value = '1';
                }
                renderSksSimulation();
            });

            document.getElementById('btn-sim-sks-reset').addEventListener('click', function () {
                maxSksLimit = 20;
                sksLimitInput.value = '20';
                mkList = [
                    { id: 'mk1', code: 'PK-401', name: 'Perencanaan Pembelajaran', sks: 3, status: 'APPROVED' },
                    { id: 'mk2', code: 'PK-405', name: 'Evaluasi Pembelajaran', sks: 2, status: 'APPROVED' },
                    { id: 'mk3', code: 'PK-412', name: 'Microteaching Lanjut', sks: 4, status: 'PENDING' },
                    { id: 'mk4', code: 'PK-418', name: 'Pengembangan Media Ajar', sks: 3, status: 'PENDING' }
                ];
                renderSksSimulation();
            });

            renderSksSimulation();

            // 5. Checklist Pra-Hosting Interaktif
            const checklistItems = [
                { id: 'chk-env', title: 'Cek .env, Database & storage:link', desc: 'Pastikan konfigurasi environment sesuai server tujuan dan folder storage terhubung.' },
                { id: 'chk-card', title: 'Uji Kartu Konsultasi (< 5 vs >= 5 Sesi)', desc: 'Periksa tampilan kartu dan cetak/unduh PDF saat sesi disetujui di bawah 5 maupun >= 5 sesi.' },
                { id: 'chk-sks', title: 'Uji Batas Maksimal SKS & Status Terkunci', desc: 'Ubah batas SKS dosen, cek konsistensi detail & monitoring, serta pastikan MK disetujui terkunci.' },
                { id: 'chk-edge', title: 'Uji Kasus Batas & Akses Lintas Role', desc: 'Pastikan input kosong/tidak valid ditolak dan akses lintas role dibatasi sesuai hak akses.' },
                { id: 'chk-sync', title: 'Verifikasi Sinkronisasi Antar-Role', desc: 'Cek pembaruan status konsultasi, dokumen, rekognisi MK, dan sinkronisasi data.' },
                { id: 'chk-seed', title: 'Siapkan Data Demo Bersih & Backup DB', desc: 'Pastikan data uji rapi, akun uji siap, dan salinan database tersimpan sebelum rilis.' }
            ];

            const storageKey = 'siam_prehosting_checklist_v1';
            let checkedIds = [];
            try {
                const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
                if (Array.isArray(saved)) checkedIds = saved;
            } catch (e) {
                checkedIds = [];
            }

            const checklistContainer = document.getElementById('checklist-container');
            const checklistCounter = document.getElementById('checklist-counter');

            function saveChecklist() {
                try {
                    localStorage.setItem(storageKey, JSON.stringify(checkedIds));
                } catch (e) {
                    // Abaikan jika storage tidak tersedia
                }
            }

            function renderChecklist() {
                if (checklistCounter) {
                    checklistCounter.textContent = checkedIds.length + ' / ' + checklistItems.length + ' Selesai';
                }

                checklistContainer.innerHTML = checklistItems.map(function (item) {
                    const done = checkedIds.includes(item.id);
                    return (
                        '<button type="button" data-chk-id="' + item.id + '" class="chk-item-btn text-left p-4 rounded-2xl border transition-smooth flex items-start gap-3.5 cursor-pointer ' +
                            (done ? 'bg-emerald-50/90 border-emerald-300' : 'bg-siamCreamSoft hover:bg-siamCream border-amber-200/80') +
                        '">' +
                            '<span class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0 mt-0.5 font-extrabold text-xs ' +
                                (done ? 'bg-emerald-600 text-white' : 'bg-white border-2 border-slate-300 text-transparent') +
                            '">&#10003;</span>' +
                            '<div>' +
                                '<p class="text-sm font-extrabold ' + (done ? 'line-through text-emerald-950/80' : 'text-siamIndigo') + '">' + item.title + '</p>' +
                                '<p class="text-xs text-slate-600 mt-0.5 leading-relaxed">' + item.desc + '</p>' +
                            '</div>' +
                        '</button>'
                    );
                }).join('');

                document.querySelectorAll('.chk-item-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const id = btn.getAttribute('data-chk-id');
                        if (checkedIds.includes(id)) {
                            checkedIds = checkedIds.filter(function (x) { return x !== id; });
                        } else {
                            checkedIds.push(id);
                        }
                        saveChecklist();
                        renderChecklist();
                    });
                });
            }

            const resetChecklistBtn = document.getElementById('btn-reset-checklist');
            if (resetChecklistBtn) {
                resetChecklistBtn.addEventListener('click', function () {
                    checkedIds = [];
                    saveChecklist();
                    renderChecklist();
                });
            }

            renderChecklist();
        })();
    </script>
</body>
</html>