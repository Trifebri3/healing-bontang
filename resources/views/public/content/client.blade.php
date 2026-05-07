@php
    $clients = \App\Models\Client::where('is_active', true)->orderBy('sort_order', 'asc')->get();
@endphp

@if($clients->count() > 0)
<section class="client-section">
    <div class="container-fluid px-0">
        <div class="client-header" data-aos="fade-up">
            <span class="sub-title">Partnership</span>
            <h2 class="main-title">Client Kami</h2>
            <div class="title-line"></div>
        </div>

        <div class="marquee-wrapper">
            <div class="marquee-content">
                {{-- Track Pertama --}}
                <div class="marquee-track">
                    @foreach($clients as $client)
                        <div class="client-item">
                            <a href="{{ $client->website_link ?? '#' }}" target="_blank" rel="noopener noreferrer" title="{{ $client->name }}">
                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" class="client-logo" loading="lazy">
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Duplicate Track untuk Seamless Loop --}}
                <div class="marquee-track">
                    @foreach($clients as $client)
                        <div class="client-item">
                            <a href="{{ $client->website_link ?? '#' }}" target="_blank" rel="noopener noreferrer" title="{{ $client->name }}">
                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" class="client-logo" loading="lazy">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<style>
    /* Client Section Styles */
    .client-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        overflow: hidden;
        position: relative;
    }

    .client-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .sub-title {
        color: #3b82f6;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 4px;
        font-size: 0.75rem;
        display: block;
        margin-bottom: 8px;
    }

    .main-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #020617;
        letter-spacing: -1px;
        margin-bottom: 0;
    }

    .title-line {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #3b82f6, #60a5fa);
        margin: 16px auto 0;
        border-radius: 3px;
    }

    /* Marquee Container */
    .marquee-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
        padding: 20px 0;
    }

    /* Efek Fade di Pinggir */
    .marquee-wrapper::before,
    .marquee-wrapper::after {
        content: "";
        position: absolute;
        top: 0;
        width: 120px;
        height: 100%;
        z-index: 2;
        pointer-events: none;
    }

    .marquee-wrapper::before {
        left: 0;
        background: linear-gradient(to right, #ffffff, transparent);
    }

    .marquee-wrapper::after {
        right: 0;
        background: linear-gradient(to left, #ffffff, transparent);
    }

    /* Marquee Content - Animasi Berjalan */
    .marquee-content {
        display: flex;
        width: max-content;
        animation: marqueeScroll 30s linear infinite;
        will-change: transform;
    }

    /* Hover Pause */
    .marquee-wrapper:hover .marquee-content {
        animation-play-state: paused;
    }

    .marquee-track {
        display: flex;
        align-items: center;
        gap: 60px;
        padding: 0 30px;
    }

    /* Client Item Styles */
    .client-item {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        filter: grayscale(100%);
        opacity: 0.5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .client-item:hover {
        filter: grayscale(0%);
        opacity: 1;
        transform: scale(1.08);
    }

    .client-logo {
        height: 50px;
        width: auto;
        max-width: 160px;
        object-fit: contain;
        display: block;
    }

    /* Keyframes Animasi */
    @keyframes marqueeScroll {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    /* Responsive Styles */
    @media (max-width: 992px) {
        .client-section {
            padding: 60px 0;
        }
        .main-title {
            font-size: 2rem;
        }
        .marquee-track {
            gap: 45px;
        }
        .client-logo {
            height: 42px;
            max-width: 140px;
        }
    }

    @media (max-width: 768px) {
        .client-section {
            padding: 50px 0;
        }
        .main-title {
            font-size: 1.8rem;
        }
        .sub-title {
            font-size: 0.7rem;
            letter-spacing: 3px;
        }
        .marquee-wrapper::before,
        .marquee-wrapper::after {
            width: 60px;
        }
        .marquee-track {
            gap: 35px;
            padding: 0 20px;
        }
        .client-logo {
            height: 35px;
            max-width: 120px;
        }
    }

    @media (max-width: 576px) {
        .client-section {
            padding: 40px 0;
        }
        .main-title {
            font-size: 1.5rem;
        }
        .marquee-track {
            gap: 25px;
            padding: 0 15px;
        }
        .client-logo {
            height: 30px;
            max-width: 100px;
        }
        .marquee-wrapper::before,
        .marquee-wrapper::after {
            width: 40px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const marqueeContent = document.querySelector('.marquee-content');
    const tracks = document.querySelectorAll('.marquee-track');

    if (!marqueeContent || tracks.length === 0) return;

    // Hitung total lebar konten untuk menentukan durasi animasi
    function calculateSpeed() {
        const firstTrack = tracks[0];
        if (!firstTrack) return 30;

        const trackWidth = firstTrack.offsetWidth;
        const logoCount = firstTrack.querySelectorAll('.client-item').length;

        // Durasi berdasarkan jumlah logo dan lebar track
        // Semakin banyak logo, semakin lambat agar tetap smooth
        let duration = Math.max(20, Math.min(60, logoCount * 1.5));

        // Sesuaikan dengan lebar track (track lebih lebar = durasi lebih lama)
        const viewportWidth = window.innerWidth;
        if (trackWidth > viewportWidth * 1.5) {
            duration = duration * 1.2;
        }

        return duration;
    }

    // Set durasi animasi
    function setAnimationDuration() {
        const duration = calculateSpeed();
        marqueeContent.style.animationDuration = duration + 's';
    }

    // Clone track jika perlu untuk memastikan seamless loop
    function ensureSeamlessLoop() {
        const container = document.querySelector('.marquee-wrapper');
        const firstTrack = tracks[0];

        if (!container || !firstTrack) return;

        const containerWidth = container.offsetWidth;
        let firstTrackWidth = firstTrack.offsetWidth;

        // Jika lebar track kurang dari lebar container, clone lagi
        if (firstTrackWidth < containerWidth) {
            const totalTracks = document.querySelectorAll('.marquee-track').length;
            if (totalTracks < 3) {
                const cloneTrack = firstTrack.cloneNode(true);
                marqueeContent.appendChild(cloneTrack);
            }
        }

        // Pastikan minimal ada 2 track
        const currentTracks = document.querySelectorAll('.marquee-track');
        if (currentTracks.length < 2) {
            const cloneTrack = firstTrack.cloneNode(true);
            marqueeContent.appendChild(cloneTrack);
        }
    }

    // Inisialisasi
    ensureSeamlessLoop();
    setAnimationDuration();

    // Update durasi saat window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            ensureSeamlessLoop();
            setAnimationDuration();
        }, 250);
    });

    // Touch device support
    const wrapper = document.querySelector('.marquee-wrapper');
    if (wrapper) {
        wrapper.addEventListener('touchstart', function() {
            marqueeContent.style.animationPlayState = 'paused';
        }, { passive: true });

        wrapper.addEventListener('touchend', function() {
            marqueeContent.style.animationPlayState = 'running';
        }, { passive: true });
    }

    // Image loading optimization
    const clientLogos = document.querySelectorAll('.client-logo');
    clientLogos.forEach(img => {
        if (img.complete) {
            // Image already loaded
        } else {
            img.addEventListener('load', function() {
                // Recalculate after image load
                setTimeout(setAnimationDuration, 100);
            });
        }
    });

    // Debug: Log jika ada masalah
    console.log('Marquee initialized with', tracks.length, 'tracks');
});
</script>
