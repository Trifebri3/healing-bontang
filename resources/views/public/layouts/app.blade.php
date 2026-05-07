<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- SEO Meta Tags -->
    <meta name="description" content="Jelajahi wisata bahari premium dan edukasi eco-tourism terbaik di Bontang. Konservasi mangrove dan pengalaman tak terlupakan bersama YOTA Ecosystem.">
    <meta name="keywords" content="Eco-tourism Bontang, Wisata Bahari, Konservasi Mangrove, Yota Adiwidya Center, Healing in Bontang, Pariwisata Berkelanjutan">
    <meta name="author" content="Yota Adiwidya Center">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="Healing in Bontang | Wisata Bahari & Eco-Tourism">
    <meta property="og:description" content="Dukung pariwisata berkelanjutan dan edukasi alam di Bontang.">
    <meta property="og:image" content="{{ asset('images/eco.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Google Analytics (GA4) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XXXXXXXXXX');
    </script>

    <title>Healing in Bontang | Wisata Bahari Premium</title>

    <!-- Fonts & Libraries -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        :root {
            --bg-color: #ffffff;
            --text-color: #1e293b;
            --primary-blue: #1a4f8b;
            --font-size-base: 16px;
            --line-height: 1.6;
        }

        /* --- Accessibility Modes --- */
        body.dark-mode {
            --bg-color: #0f172a;
            --text-color: #f8fafc;
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        body.color-blind { filter: grayscale(1) contrast(1.3); }

        body.reading-mode {
            background-color: #f4ecd8 !important; /* Warna kertas lama/sepia agar mata tidak lelah */
            color: #1a1a1a !important;
        }
        body.reading-mode main {
            max-width: 850px;
            margin: 0 auto;
            line-height: 2.2;
            font-size: 1.25rem;
            padding: 40px 20px;
        }

        /* High Contrast untuk Disabilitas Visual */
        body.high-contrast {
            --bg-color: #000000;
            --text-color: #ffff00;
            --primary-blue: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; transition: background 0.3s, color 0.3s, font-size 0.2s; }
        body { background-color: var(--bg-color); color: var(--text-color); font-size: var(--font-size-base); line-height: var(--line-height); overflow-x: hidden; }

        /* Preloader */
        #preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: var(--bg-color); display: flex; justify-content: center; align-items: center; z-index: 9999; }
        .loader-logo { width: 120px; animation: pulse-logo 1.5s infinite ease-in-out; }
        @keyframes pulse-logo { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.7; } }

        /* Floating Accessibility Panel */
        .access-trigger {
            position: fixed; bottom: 20px; left: 20px; z-index: 2000;
            background: var(--primary-blue); color: white; width: 50px; height: 50px;
            border-radius: 50%; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            display: flex; justify-content: center; align-items: center;
        }
        .access-panel {
            position: fixed; bottom: 80px; left: 20px; z-index: 2000;
            background: white; border-radius: 15px; padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: none; width: 260px;
            border: 1px solid #e2e8f0;
        }
        body.dark-mode .access-panel { background: #1e293b; border-color: #334155; color: white; }
        .access-panel.active { display: block; animation: slideUp 0.3s ease forwards; }

        .access-option { display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; font-size: 14px; font-weight: 600; }
        .btn-access { padding: 6px 12px; border-radius: 8px; border: 1px solid #cbd5e1; background: #f1f5f9; cursor: pointer; font-size: 12px; font-weight: 700; color: #1e293b; }
        .btn-access:hover { background: #e2e8f0; }
        .btn-access.active { background: var(--primary-blue); color: white; border-color: var(--primary-blue); }

        /* Floating Eco Button */
        .floating-eco-btn {
            position: fixed; bottom: 20px; right: 20px; z-index: 2000;
            background: #00695c; color: white; padding: 12px 24px; border-radius: 50px;
            text-decoration: none; display: flex; align-items: center; gap: 10px;
            font-weight: 700; font-size: 14px; box-shadow: 0 10px 25px rgba(0, 105, 92, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .floating-eco-btn:hover { transform: translateY(-5px) scale(1.05); background: #004d40; }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 768px) {
            .access-panel { width: 280px; left: 10px; bottom: 80px; }
            .floating-eco-btn { bottom: 20px; right: 15px; padding: 10px 16px; font-size: 12px; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Preloader -->
    <div id="preloader" aria-hidden="true">
        <img src="{{ asset('images/logo1.png') }}" alt="Loading Logo" class="loader-logo">
    </div>

    @include('public.layouts.header')

    <main id="main-content" role="main">
        @yield('content')
    </main>

    @include('public.layouts.footer')

    <!-- Accessibility Panel -->
    <button class="access-trigger" onclick="toggleAccessPanel()" aria-label="Menu Aksesibilitas" title="Fitur Disabilitas">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/><path d="M12 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
        </svg>
    </button>

    <div class="access-panel" id="accessPanel" role="dialog" aria-label="Panel Pengaturan Aksesibilitas">
        <div class="access-option">
            <span>Mode Gelap</span>
            <button class="btn-access" id="dark-toggle" onclick="toggleMode('dark-mode', this)">Aktifkan</button>
        </div>
        <div class="access-option">
            <span>Kontras Tinggi</span>
            <button class="btn-access" id="contrast-toggle" onclick="toggleMode('high-contrast', this)">Aktifkan</button>
        </div>
        <div class="access-option">
            <span>Ramah Buta Warna</span>
            <button class="btn-access" id="cb-toggle" onclick="toggleMode('color-blind', this)">Aktifkan</button>
        </div>
        <div class="access-option">
            <span>Mode Baca (Sepia)</span>
            <button class="btn-access" id="read-toggle" onclick="toggleMode('reading-mode', this)">Aktifkan</button>
        </div>
        <div class="access-option">
            <span>Ukuran Teks</span>
            <div style="display: flex; gap: 8px;">
                <button class="btn-access" onclick="changeFontSize(2)" title="Perbesar">+</button>
                <button class="btn-access" onclick="changeFontSize(-2)" title="Perkecil">-</button>
                <button class="btn-access" onclick="resetFontSize()" title="Reset">R</button>
            </div>
        </div>
    </div>

    <!-- Floating Eco Button -->
    <a href="{{ route('eco.tourism') }}" class="floating-eco-btn" title="Eco Tourism">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
        </svg>
        <span>Eco Tourism</span>
    </a>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true, offset: 100 });

        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => { preloader.style.display = 'none'; }, 500);
        });

        // --- Logic Aksesibilitas ---
        function toggleAccessPanel() {
            document.getElementById('accessPanel').classList.toggle('active');
        }

        function toggleMode(className, btn) {
            const isActive = document.body.classList.toggle(className);
            btn.innerText = isActive ? 'Nonaktif' : 'Aktifkan';
            btn.classList.toggle('active', isActive);

            // Simpan preferensi Dark Mode
            if(className === 'dark-mode') {
                localStorage.setItem('theme', isActive ? 'dark' : 'light');
            }
        }

        let currentFontSize = 16;
        function changeFontSize(action) {
            currentFontSize = Math.max(12, Math.min(24, currentFontSize + action));
            document.documentElement.style.setProperty('--font-size-base', currentFontSize + 'px');
        }

        function resetFontSize() {
            currentFontSize = 16;
            document.documentElement.style.setProperty('--font-size-base', '16px');
        }

        // Load Preferensi
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            const btn = document.getElementById('dark-toggle');
            if(btn) { btn.innerText = 'Nonaktif'; btn.classList.add('active'); }
        }
    </script>

    @stack('scripts')

    {{-- Script pembersih error Blade jika ada tag @if yang tidak sengaja terbuka di child view --}}
    @if(false) @endif
</body>
</html>
