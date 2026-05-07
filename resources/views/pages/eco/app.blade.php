<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Eco-Tourism Bontang | YOTA Ecosystem</title>

    <!-- Font yang lebih dinamis -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,900;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        :root {
            --bg-color: #f8fafc;
            --text-color: #0f172a;
            --primary-eco: #00695c;
            --accent-lime: #c6ff00;
            --glass: rgba(255, 255, 255, 0.8);
            --card-bg: #ffffff;
        }

        body.dark-mode {
            --bg-color: #051412;
            --text-color: #f1f5f9;
            --glass: rgba(10, 31, 28, 0.8);
            --card-bg: #0d2b26;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            overflow-x: hidden;
            transition: background-color 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* --- Custom Cursor Nyentrik --- */
        .cursor-dot {
            width: 8px; height: 8px; background: var(--accent-lime);
            position: fixed; top: 0; left: 0; border-radius: 50%;
            z-index: 9999; pointer-events: none; transition: transform 0.1s;
        }
        .cursor-outline {
            width: 40px; height: 40px; border: 2px solid var(--primary-eco);
            position: fixed; top: 0; left: 0; border-radius: 50%;
            z-index: 9998; pointer-events: none; transition: transform 0.15s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* --- Preloader dengan Animasi Liquid --- */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--primary-eco); display: flex; justify-content: center; align-items: center; z-index: 9999;
        }
        .loader-content { text-align: center; color: white; }
        .loader-logo { width: 120px; filter: brightness(0) invert(1); animation: float 3s ease-in-out infinite; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        /* --- Accessibility Panel (Floating Glass) --- */
        .access-trigger {
            position: fixed; bottom: 30px; left: 30px; z-index: 2000;
            background: var(--accent-lime); color: #000; width: 60px; height: 60px;
            border-radius: 20px; border: none; cursor: pointer;
            display: flex; justify-content: center; align-items: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transform: rotate(-10deg); transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .access-trigger:hover { transform: rotate(0) scale(1.1); }

        .access-panel {
            position: fixed; bottom: 100px; left: 30px; z-index: 2000;
            background: var(--glass); backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 24px; padding: 25px; width: 280px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            display: none; transform: translateY(20px); opacity: 0;
            transition: all 0.4s ease;
        }
        .access-panel.active { display: block; transform: translateY(0); opacity: 1; }

        .access-item {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid rgba(128,128,128,0.2);
        }

        /* Toggle Switch Styling */
        .switch {
            position: relative; inline-block; width: 45px; height: 24px;
        }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
            background-color: #ccc; transition: .4s; border-radius: 34px;
        }
        .slider:before {
            position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px;
            background-color: white; transition: .4s; border-radius: 50%;
        }
        input:checked + .slider { background-color: var(--primary-eco); }
        input:checked + .slider:before { transform: translateX(21px); }

        /* Typography Focus */
        h1, h2, .font-playfair { font-family: 'Playfair Display', serif; }

        @stack('styles')
    </style>
</head>
<body class="light-mode">

    <!-- Custom Cursor Elements -->
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    <!-- Preloader -->
    <div id="preloader">
        <div class="loader-content">
            <img src="{{ asset('images/eco.png') }}" alt="Loading" class="loader-logo">
            <p style="margin-top: 20px; letter-spacing: 5px; font-weight: 800;">MENYELAM...</p>
        </div>
    </div>

    @include('pages.eco.header')

    <main>
        @yield('content')
    </main>

    @include('pages.eco.footer')

    <!-- Accessibility System -->
    <button class="access-trigger" onclick="toggleAccessPanel()" aria-label="Accessibility Menu">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
    </button>

    <div class="access-panel" id="accessPanel">
        <h4 style="margin-bottom: 20px; font-weight: 800; color: var(--primary-eco)">Personalasi Web</h4>

        <div class="access-item">
            <span>Mode Gelap</span>
            <label class="switch">
                <input type="checkbox" id="darkToggle" onclick="toggleDarkMode()">
                <span class="slider"></span>
            </label>
        </div>

        <div class="access-item">
            <span>Teks Besar</span>
            <label class="switch">
                <input type="checkbox" onclick="toggleLargeText()">
                <span class="slider"></span>
            </label>
        </div>

        <p style="font-size: 0.7rem; color: gray; margin-top: 10px;">Dirancang untuk kenyamanan semua mata.</p>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // AOS Animation
        AOS.init({ duration: 1000, once: true, offset: 100 });

        // Custom Cursor Logic
        const dot = document.querySelector('.cursor-dot');
        const outline = document.querySelector('.cursor-outline');
        window.addEventListener('mousemove', (e) => {
            dot.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
            outline.style.transform = `translate(${e.clientX - 16}px, ${e.clientY - 16}px)`;
        });

        // Preloader Logic
        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.transition = 'opacity 0.8s ease';
            preloader.style.opacity = '0';
            setTimeout(() => { preloader.style.display = 'none'; }, 800);
        });

        // Toggle Functions
        function toggleAccessPanel() {
            const panel = document.getElementById('accessPanel');
            panel.classList.toggle('active');
        }

        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('eco-dark-mode', isDark);
        }

        function toggleLargeText() {
            document.documentElement.style.setProperty('--font-size-base',
                document.documentElement.style.getPropertyValue('--font-size-base') === '20px' ? '16px' : '20px'
            );
        }

        // Simpan preferensi dark mode
        if(localStorage.getItem('eco-dark-mode') === 'true') {
            document.body.classList.add('dark-mode');
            document.getElementById('darkToggle').checked = true;
        }
    </script>
</body>
</html>
