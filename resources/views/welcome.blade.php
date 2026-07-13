<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Payroll Koperasi — Sistem Informasi Penggajian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f2044;
            --navy-mid: #1a3a6e;
            --gold: #d4a843;
            --gold-light: #f0c96a;
            --cream: #faf7f0;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--cream);
            color: var(--navy);
            margin: 0;
            overflow-x: hidden;
        }

        .serif { font-family: 'DM Serif Display', serif; }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 50;
            padding: 1.25rem 0;
            transition: all 0.3s ease;
            background: transparent;
        }
        .navbar.scrolled {
            background: rgba(15, 32, 68, 0.96);
            backdrop-filter: blur(12px);
            padding: 0.875rem 0;
            box-shadow: 0 4px 24px rgba(0,0,0,0.15);
        }

        /* Hero */
        .hero {
            min-height: 100vh;
            background: linear-gradient(145deg, var(--navy) 0%, #1e3a7a 55%, #243b78 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .hero-pattern {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(212, 168, 67, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,0.04) 0%, transparent 40%),
                radial-gradient(circle at 60% 80%, rgba(212, 168, 67, 0.05) 0%, transparent 40%);
        }

        .hero-grid {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(212, 168, 67, 0.15);
            border: 1px solid rgba(212, 168, 67, 0.35);
            color: var(--gold-light);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.4rem 1rem;
            border-radius: 999px;
            margin-bottom: 1.75rem;
        }

        .hero-badge span.dot {
            width: 6px; height: 6px;
            background: var(--gold);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }

        .hero-title {
            font-size: clamp(2.8rem, 5.5vw, 5rem);
            font-family: 'DM Serif Display', serif;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero-title .accent {
            color: var(--gold-light);
            font-style: italic;
        }

        .hero-description {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.7);
            line-height: 1.7;
            max-width: 520px;
            margin-bottom: 2.5rem;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.875rem 1.875rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 8px 24px rgba(212, 168, 67, 0.35);
        }
        .btn-primary:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(212, 168, 67, 0.45);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.85);
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.875rem 1.875rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-ghost:hover {
            background: rgba(255,255,255,0.14);
            color: #fff;
        }

        /* Stats strip */
        .stats-strip {
            background: rgba(255,255,255,0.06);
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 1.5rem 0;
            margin-top: 4rem;
        }

        /* Visual card on hero */
        .hero-card {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 20px;
            padding: 1.75rem;
            backdrop-filter: blur(8px);
        }

        .mini-card {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 1rem 1.25rem;
        }

        /* Features section */
        .section-tag {
            display: inline-block;
            background: rgba(15, 32, 68, 0.08);
            color: var(--navy-mid);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.35rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(15, 32, 68, 0.12);
            margin-bottom: 1rem;
        }

        .feature-card {
            background: #fff;
            border: 1px solid rgba(15, 32, 68, 0.08);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .feature-card:hover {
            border-color: rgba(212, 168, 67, 0.3);
            transform: translateY(-4px);
            box-shadow: 0 20px 48px rgba(15, 32, 68, 0.1);
        }
        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            font-size: 1.5rem;
        }

        /* Process steps */
        .step-number {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--navy);
            color: var(--gold);
            font-weight: 800;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* CTA section */
        .cta-section {
            background: linear-gradient(135deg, var(--navy) 0%, #1e3a7a 100%);
            border-radius: 28px;
            padding: 4rem;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: -60%; right: -20%;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,168,67,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Footer */
        footer {
            background: var(--navy);
            color: rgba(255,255,255,0.6);
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .float { animation: float 5s ease-in-out infinite; }
        .float-delayed { animation: float 5s ease-in-out 1.5s infinite; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeInUp 0.7s ease forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.25s; opacity: 0; }
        .delay-3 { animation-delay: 0.4s; opacity: 0; }
        .delay-4 { animation-delay: 0.55s; opacity: 0; }

        .divider-wave {
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }
    </style>
</head>
<body>

    {{-- ======================== NAVBAR ======================== --}}
    <nav class="navbar" id="navbar">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: var(--gold);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L2 7l10 5 10-5-10-5z" fill="#0f2044"/>
                        <path d="M2 17l10 5 10-5M2 12l10 5 10-5" stroke="#0f2044" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="text-white font-bold text-lg tracking-tight">E-Payroll <span style="color: var(--gold);">KSP</span></span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a href="#fitur" class="text-white/70 hover:text-white text-sm font-medium transition-colors">Fitur</a>
                <a href="#cara-kerja" class="text-white/70 hover:text-white text-sm font-medium transition-colors">Cara Kerja</a>
                <a href="#tentang" class="text-white/70 hover:text-white text-sm font-medium transition-colors">Tentang</a>
            </div>

            <a href="{{ route('login') }}" class="btn-primary" style="padding: 0.6rem 1.4rem; font-size: 0.875rem;">
                Masuk ke Sistem
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </nav>

    {{-- ======================== HERO ======================== --}}
    <section class="hero">
        <div class="hero-pattern"></div>
        <div class="hero-grid"></div>

        <div class="max-w-6xl mx-auto px-6 w-full py-32 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                {{-- Left: Copy --}}
                <div>
                    <div class="hero-badge animate-in delay-1">
                        <span class="dot"></span>
                        Sistem Penggajian Digital
                    </div>

                    <h1 class="hero-title animate-in delay-2">
                        Kelola Gaji,<br>
                        <span class="accent">Anggota & Prestasi Pegawai</span><br>
                        Lebih Mudah
                    </h1>

                    <p class="hero-description animate-in delay-3">
                        Platform penggajian terpadu untuk Koperasi Simpan Pinjam. Otomasi perhitungan gaji, insentif berbasis target nasabah, dan cetak slip gaji dalam satu sistem.
                    </p>

                    <div class="flex flex-wrap gap-4 animate-in delay-4">
                        <a href="{{ route('login') }}" class="btn-primary">
                            Mulai Sekarang
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="#fitur" class="btn-ghost">
                            Lihat Fitur
                        </a>
                    </div>

                    {{-- Stats strip --}}
                    <div class="flex flex-wrap gap-8 mt-12 pt-8 border-t border-white/10 animate-in delay-4">
                        <div>
                            <div class="text-2xl font-bold text-white">100%</div>
                            <div class="text-xs text-white/50 mt-0.5">Akurasi Perhitungan</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-white">Otomatis</div>
                            <div class="text-xs text-white/50 mt-0.5">Slip Gaji & Laporan</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-white">Real-time</div>
                            <div class="text-xs text-white/50 mt-0.5">Data Nasabah & Target</div>
                        </div>
                    </div>
                </div>

                {{-- Right: Visual card --}}
                <div class="hidden lg:block">
                    <div class="hero-card float">
                        {{-- Card header --}}
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-widest mb-1" style="color: var(--gold-light); opacity: 0.7;">Ringkasan Bulan Ini</div>
                                <div class="text-lg font-bold text-white">Juni 2026</div>
                            </div>
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: rgba(212,168,67,0.2);">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a843" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                        </div>

                        {{-- Total gaji --}}
                        <div class="mb-4 p-4 rounded-2xl" style="background: rgba(212,168,67,0.12); border: 1px solid rgba(212,168,67,0.2);">
                            <div class="text-xs text-white/50 mb-1">Total Penggajian</div>
                            <div class="text-3xl font-bold text-white">Rp 48.750.000</div>
                            <div class="flex items-center gap-1.5 mt-1">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
                                <span class="text-xs" style="color: #4ade80;">+8.2% dari bulan lalu</span>
                            </div>
                        </div>

                        {{-- Employee cards --}}
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="mini-card">
                                <div class="text-xs text-white/50 mb-1">Pegawai Aktif</div>
                                <div class="text-xl font-bold text-white">24</div>
                            </div>
                            <div class="mini-card">
                                <div class="text-xs text-white/50 mb-1">Bonus Dibayar</div>
                                <div class="text-xl font-bold text-white">18</div>
                            </div>
                        </div>

                        {{-- Progress bar --}}
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs text-white/60">Target Nasabah Tercapai</span>
                                <span class="text-xs font-bold" style="color: var(--gold-light);">87%</span>
                            </div>
                            <div class="h-2 rounded-full" style="background: rgba(255,255,255,0.1);">
                                <div class="h-2 rounded-full" style="width: 87%; background: linear-gradient(90deg, var(--gold), var(--gold-light));"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating mini card --}}
                    <div class="mt-4 float-delayed" style="margin-left: 2rem;">
                        <div class="mini-card inline-flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: rgba(74,222,128,0.2);">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                            </div>
                            <div>
                                <div class="text-xs text-white/50">Slip gaji dikirim</div>
                                <div class="text-sm font-semibold text-white">24 / 24 pegawai</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Wave divider --}}
        <div class="divider-wave absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="fill: var(--cream);">
                <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/>
            </svg>
        </div>
    </section>

    {{-- ======================== FEATURES ======================== --}}
    <section id="fitur" class="py-24 px-6" style="background: var(--cream);">
        <div class="max-w-6xl mx-auto">

            <div class="text-center mb-16">
                <span class="section-tag">Fitur Unggulan</span>
                <h2 class="serif text-4xl font-bold mb-4" style="color: var(--navy);">
                    Semua yang Anda Butuhkan
                </h2>
                <p class="text-lg max-w-xl mx-auto" style="color: var(--text-muted);">
                    Dirancang khusus untuk kebutuhan penggajian koperasi simpan pinjam yang efisien dan akurat.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- Feature 1 --}}
                <div class="feature-card">
                    <div class="feature-icon" style="background: rgba(15,32,68,0.08);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f2044" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2" style="color: var(--navy);">Data Pegawai</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-muted);">Kelola profil, jabatan, dan histori kepegawaian seluruh staf koperasi dalam satu database terpusat.</p>
                </div>

                {{-- Feature 2 --}}
                <div class="feature-card">
                    <div class="feature-icon" style="background: rgba(212,168,67,0.12);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#d4a843" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2" style="color: var(--navy);">Penggajian Otomatis</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-muted);">Hitung gaji pokok, tunjangan, dan potongan secara otomatis berdasarkan komponen yang telah dikonfigurasi.</p>
                </div>

                {{-- Feature 3 --}}
                <div class="feature-card">
                    <div class="feature-icon" style="background: rgba(34,197,94,0.1);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="1.8"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2" style="color: var(--navy);">Prestasi Berbasis Target</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-muted);">Hitung bonus otomatis berdasarkan pencapaian target nasabah. Transparan dan adil untuk setiap pegawai.</p>
                </div>

                {{-- Feature 4 --}}
                <div class="feature-card">
                    <div class="feature-icon" style="background: rgba(59,130,246,0.1);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="1.8"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2" style="color: var(--navy);">Slip Gaji Digital</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-muted);">Cetak atau unduh slip gaji dalam format PDF yang rapi dan profesional untuk setiap pegawai.</p>
                </div>

                {{-- Feature 5 --}}
                <div class="feature-card">
                    <div class="feature-icon" style="background: rgba(168,85,247,0.1);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="1.8"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2" style="color: var(--navy);">Laporan & Rekap</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-muted);">Ekspor laporan penggajian bulanan, rekap tahunan, dan analisis biaya SDM untuk keperluan manajemen.</p>
                </div>

                {{-- Feature 6 --}}
                <div class="feature-card">
                    <div class="feature-icon" style="background: rgba(239,68,68,0.08);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg mb-2" style="color: var(--navy);">Aman & Terproteksi</h3>
                    <p class="text-sm leading-relaxed" style="color: var(--text-muted);">Data penggajian dilindungi dengan sistem autentikasi berlapis dan hak akses berbasis peran pengguna.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- ======================== HOW IT WORKS ======================== --}}
    <section id="cara-kerja" class="py-24 px-6" style="background: #fff;">
        <div class="max-w-4xl mx-auto">

            <div class="text-center mb-16">
                <span class="section-tag">Cara Kerja</span>
                <h2 class="serif text-4xl font-bold mb-4" style="color: var(--navy);">Proses Penggajian Mudah</h2>
                <p class="text-lg" style="color: var(--text-muted);">Dari input data hingga slip gaji, selesai dalam beberapa langkah.</p>
            </div>

            <div class="space-y-6">

                @foreach([
                    ['01', 'Input Data Pegawai', 'Masukkan data lengkap pegawai beserta komponen gaji, jabatan, dan target nasabah yang ditetapkan.', 'var(--navy)'],
                    ['02', 'Rekap Data Nasabah', 'Sistem membaca pencapaian target nasabah setiap pegawai sebagai dasar perhitungan bonus bulanan.', 'var(--navy-mid)'],
                    ['03', 'Hitung Gaji & Bonus', 'Engine perhitungan otomatis memproses gaji pokok, tunjangan, potongan, dan bonus secara akurat.', 'var(--navy)'],
                    ['04', 'Cetak & Distribusi', 'Slip gaji siap dicetak atau diunduh PDF. Laporan rekap tersedia untuk kebutuhan administrasi koperasi.', 'var(--navy-mid)'],
                ] as [$num, $title, $desc, $color])
                <div class="flex gap-6 items-start p-6 rounded-2xl transition-all hover:shadow-md" style="border: 1px solid rgba(15,32,68,0.08); background: #fafafa;">
                    <div class="step-number flex-shrink-0">{{ $num }}</div>
                    <div>
                        <h3 class="font-bold text-base mb-1" style="color: var(--navy);">{{ $title }}</h3>
                        <p class="text-sm leading-relaxed" style="color: var(--text-muted);">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach

            </div>

        </div>
    </section>

    {{-- ======================== CTA ======================== --}}
    <section id="tentang" class="py-24 px-6" style="background: var(--cream);">
        <div class="max-w-4xl mx-auto">
            <div class="cta-section text-center">
                <div class="hero-badge inline-flex mb-6">
                    <span class="dot"></span>
                    Siap Digunakan
                </div>
                <h2 class="serif text-4xl font-bold text-white mb-4">
                    Mulai Kelola Penggajian<br>Koperasi Anda Hari Ini
                </h2>
                <p class="text-white/60 text-lg mb-10 max-w-xl mx-auto">
                    Masuk ke sistem dan nikmati kemudahan pengelolaan gaji, bonus, dan laporan keuangan pegawai koperasi.
                </p>
                <a href="{{ route('login') }}" class="btn-primary inline-flex">
                    Masuk ke Sistem
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ======================== FOOTER ======================== --}}
    <footer class="py-10 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: var(--gold);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L2 7l10 5 10-5-10-5z" fill="#0f2044"/>
                            <path d="M2 17l10 5 10-5M2 12l10 5 10-5" stroke="#0f2044" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="text-white font-bold">E-Payroll<span style="color: var(--gold);">KSP</span></span>
                </div>
                <p class="text-sm" style="color: rgba(255,255,255,0.4);">
                    &copy; {{ date('Y') }} Sistem Informasi Penggajian Koperasi. Hak cipta dilindungi.
                </p>
                <a href="{{ route('login') }}" class="text-sm hover:text-white transition-colors" style="color: var(--gold);">
                    Login →
                </a>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>

</body>
</html>