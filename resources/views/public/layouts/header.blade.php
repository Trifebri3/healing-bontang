@php
    // Ambil data promo aktif untuk dropdown
    $activePromos = App\Models\Promo::where('is_active', true)
                                    ->where('end_date', '>', now())
                                    ->orderBy('created_at', 'desc')
                                    ->take(3)
                                    ->get();
@endphp

<header>
    <a href="{{ url('/') }}" class="logo-container">
        <img src="{{ asset('images/logo.png') }}" alt="Healing in Bontang Logo" class="logo-image">
    </a>

    <button class="mobile-toggle" id="menu-btn" aria-label="Menu">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    </button>

    <nav id="nav-menu">
        <ul>
            <li><a href="{{ url('/#home') }}" class="nav-link" data-section="home">Home</a></li>

<li>
    <a href="{{ route('packages.index') }}" class="nav-link">
        Paket Wisata
    </a>
</li>

            <li><a href="{{ url('/#destinasi') }}" class="nav-link" data-section="destinasi">Destinasi</a></li>

            @if($activePromos->count() > 0)
            <li class="dropdown">
                <a href="{{ url('/#promo') }}" class="dropbtn nav-link" data-section="promo">
                    Promo
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </a>
                <ul class="dropdown-content">
                    @foreach($activePromos as $promo)
                        <li><a href="{{ url('/#promo') }}">{{ $promo->title }}</a></li>
                    @endforeach
                </ul>
            </li>
            @else
                <li><a href="{{ url('/#promo') }}" class="nav-link" data-section="promo">Promo</a></li>
            @endif

            <li><a href="{{ url('/#statistik') }}" class="nav-link" data-section="tentang">Tentang Kami</a></li>

            <li><a href="{{ url('/#unit-kapal') }}" class="nav-link" data-section="unit-kapal">Unit Kapal Kami</a></li>

            <li><a href="{{ url('/#testimoni') }}" class="nav-link" data-section="testimoni">Testimoni</a></li>

            <li><a href="{{ route('posts.index') }}" class="nav-link">Blog</a></li>

            <li><a href="{{ url('/#kontak') }}" class="nav-link" data-section="kontak">Kontak</a></li>
        </ul>
    </nav>

    <a href="https://wa.me/628123456789?text=Halo%20saya%20ingin%20memesan%20paket%20wisata"
       class="cta-button"
       target="_blank"
       rel="noopener noreferrer">
       Pesan Sekarang
    </a>
</header>

<style>
    /* --- Header Styles --- */
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 8%;
        background-color: rgba(255, 255, 255, 0.98);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    /* Scroll padding for fixed header */
    html {
        scroll-padding-top: 80px;
        scroll-behavior: smooth;
    }

    .logo-container {
        display: flex;
        align-items: center;
        text-decoration: none;
        gap: 12px;
    }

    .logo-image {
        height: 50px;
        width: auto;
        object-fit: contain;
    }

    /* --- Navigation --- */
    nav ul {
        display: flex;
        list-style: none;
        gap: 25px;
        align-items: center;
        margin: 0;
        padding: 0;
    }

    nav ul li a {
        text-decoration: none;
        color: #334155;
        font-size: 14px;
        font-weight: 500;
        transition: 0.3s ease;
        position: relative;
    }

    nav ul li a:hover {
        color: #1a4f8b;
    }

    nav ul li a.active {
        color: #1a4f8b;
        font-weight: 700;
    }

    nav ul li a.active::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 100%;
        height: 2px;
        background: #1a4f8b;
        border-radius: 2px;
    }

    /* --- Dropdown Logic --- */
    .dropdown {
        position: relative;
    }

    .dropbtn {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background-color: white;
        min-width: 200px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-radius: 12px;
        padding: 10px 0;
        margin-top: 10px;
        z-index: 100;
        border: 1px solid #f1f5f9;
    }

    .dropdown-content li {
        width: 100%;
        list-style: none;
    }

    .dropdown-content li a {
        padding: 10px 20px;
        display: block;
        color: #64748b;
    }

    .dropdown-content li a:hover {
        background-color: #f8fafc;
        color: #1a4f8b;
    }

    .dropdown:hover .dropdown-content {
        display: block;
        animation: fadeIn 0.3s ease;
    }

    /* --- CTA Button --- */
    .cta-button {
        background-color: #1a4f8b;
        color: white;
        padding: 12px 28px;
        border-radius: 30px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(26, 79, 139, 0.2);
        display: inline-block;
    }

    .cta-button:hover {
        background-color: #123c6d;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(26, 79, 139, 0.3);
        color: white;
    }

    /* --- Mobile Menu Toggle --- */
    .mobile-toggle {
        display: none;
        cursor: pointer;
        background: none;
        border: none;
        color: #1a4f8b;
    }

    /* --- Responsive Queries --- */
    @media (max-width: 1100px) {
        nav ul { gap: 15px; }
        header { padding: 15px 4%; }
    }

    @media (max-width: 992px) {
        .mobile-toggle { display: block; }

        nav {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: white;
            padding: 20px;
            border-top: 1px solid #eee;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            max-height: calc(100vh - 80px);
            overflow-y: auto;
        }

        nav.active {
            display: block;
            animation: slideDown 0.3s ease;
        }

        nav ul {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        nav ul li {
            width: 100%;
        }

        nav ul li a {
            display: block;
            padding: 10px 0;
        }

        .dropdown-content {
            position: static;
            box-shadow: none;
            padding-left: 20px;
            margin-top: 5px;
            display: none;
        }

        .dropdown.active .dropdown-content {
            display: block;
        }

        .dropdown .dropbtn {
            display: flex;
            justify-content: space-between;
            width: 100%;
        }

        .cta-button {
            display: none;
        }
    }

    @media (max-width: 768px) {
        html {
            scroll-padding-top: 70px;
        }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // 1. MOBILE MENU TOGGLE
    // ============================================
    const menuBtn = document.getElementById('menu-btn');
    const navMenu = document.getElementById('nav-menu');

    if (menuBtn && navMenu) {
        menuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            navMenu.classList.toggle('active');
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!navMenu.contains(event.target) && !menuBtn.contains(event.target)) {
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // ============================================
    // 2. MOBILE DROPDOWN HANDLER
    // ============================================
    const dropdowns = document.querySelectorAll('.dropdown');

    dropdowns.forEach(dropdown => {
        const dropbtn = dropdown.querySelector('.dropbtn');

        if (dropbtn) {
            dropbtn.addEventListener('click', function(e) {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        }
    });

    // ============================================
    // 3. SMOOTH SCROLL FOR ANCHOR LINKS
    // ============================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();

                // Close mobile menu if open
                if (navMenu && navMenu.classList.contains('active')) {
                    navMenu.classList.remove('active');
                    document.body.style.overflow = '';
                }

                // Smooth scroll
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                // Update URL without jumping
                history.pushState(null, null, targetId);

                // Set active class
                setActiveLink(targetId);
            }
        });
    });

    // ============================================
    // 4. ACTIVE LINK HIGHLIGHT ON SCROLL
    // ============================================
    function setActiveLink(targetId) {
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });

        const activeLink = document.querySelector(`.nav-link[href="${targetId}"]`);
        if (activeLink) {
            activeLink.classList.add('active');
        }
    }

    function updateActiveLinkOnScroll() {
        const sections = ['home', 'iklan', 'paket', 'destinasi', 'promo', 'tentang', 'unit-kapal',
                          'testimoni', 'galeri', 'blog', 'layanan', 'mitra',
                          'statistik', 'faq', 'kontak', 'footer-info', 'cta-eco', 'client'];
        let currentSection = '';

        for (let section of sections) {
            const element = document.getElementById(section);
            if (element) {
                const rect = element.getBoundingClientRect();
                const offset = 150;
                if (rect.top <= offset && rect.bottom >= offset) {
                    currentSection = section;
                    break;
                }
            }
        }

        if (currentSection) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                const href = link.getAttribute('href');
                if (href === `#${currentSection}`) {
                    link.classList.add('active');
                }
            });
        }
    }

    // Throttle scroll event
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        if (scrollTimeout) clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(updateActiveLinkOnScroll, 100);
    });

    updateActiveLinkOnScroll();

    // ============================================
    // 5. HEADER SCROLL EFFECT
    // ============================================
    const header = document.querySelector('header');

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 100) {
            header.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
            header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
        } else {
            header.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
            header.style.boxShadow = '0 4px 15px rgba(0,0,0,0.05)';
        }
    });

    // ============================================
    // 6. HANDLE URL HASH ON LOAD
    // ============================================
    if (window.location.hash) {
        const targetElement = document.querySelector(window.location.hash);
        if (targetElement) {
            setTimeout(() => {
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    }

    // ============================================
    // 7. FIX FOR WINDOW RESIZE
    // ============================================
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth > 992) {
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            }
        }, 250);
    });
});
</script>
