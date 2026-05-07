@php
    $hero = \App\Models\HeroSetting::first();

    // Pastikan URL video dalam format EMBED
    // Jika user input link biasa, kita konversi otomatis
    $rawUrl = $hero->video_url ?? 'https://www.youtube.com/watch?v=fJA1kar8ihE';
    if (strpos($rawUrl, 'watch?v=') !== false) {
        $videoId = explode('v=', $rawUrl)[1];
        $videoId = explode('&', $videoId)[0];
    } elseif (strpos($rawUrl, 'youtu.be/') !== false) {
        $videoId = explode('youtu.be/', $rawUrl)[1];
    } else {
        $videoId = last(explode('/', rtrim($rawUrl, '/')));
    }

    $videoEmbedUrl = "https://www.youtube.com/embed/{$videoId}";
    $waNumber = '628123456789'; // Ganti dengan nomor Admin Anda
@endphp

<style>
    /* --- Base & Reset --- */
    .hero-section {
        position: relative;
        height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #000; /* Fallback jika video gagal */
    }

    /* --- Video Background (Anti-YouTube Branding) --- */
    .video-wrapper {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none; /* User tidak bisa klik video */
    }

    .video-wrapper iframe {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100vw;
        height: 56.25vw; /* Ratio 16:9 */
        min-height: 100vh;
        min-width: 177.77vh;
        transform: translate(-50%, -50%);
        opacity: 0.7; /* Membuat video lebih dramatis */
    }

    /* Overlay untuk keterbacaan teks */
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.8) 100%);
        z-index: 1;
    }

    /* --- Hero Content --- */
    .hero-inner {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 1100px;
        padding: 0 2rem;
        text-align: center;
        color: #fff;
    }

    .hero-inner h1 {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        letter-spacing: -1px;
    }

    .hero-inner p {
        font-size: clamp(1rem, 1.5vw, 1.25rem);
        margin-bottom: 3rem;
        opacity: 0.9;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    /* --- Floating Search Bar (WhatsApp Logic) --- */
    .search-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 1.5rem;
        border-radius: 20px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .search-field {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .search-field label {
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        color: #60a5fa;
        margin-bottom: 0.5rem;
    }

    .search-field input, .search-field select {
        background: transparent;
        border: none;
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        outline: none;
    }

    .search-field select option { background: #1e293b; color: #fff; }

    .btn-search-wa {
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-search-wa:hover {
        background: #2563eb;
        transform: scale(1.05);
    }

    /* --- Responsive --- */
    @media (max-width: 992px) {
        .search-box { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 640px) {
        .hero-section { height: auto; padding: 120px 0 60px 0; }
        .search-box { grid-template-columns: 1fr; gap: 1rem; margin: 0 10px; }
        .video-wrapper iframe { width: 300vw; left: -100vw; } /* Biar video tetap full di HP */
    }
</style>

<section class="hero-section">
    <!-- Background Video -->
    <div class="video-wrapper">
        <iframe
            src="{{ $videoEmbedUrl }}?autoplay=1&mute=1&loop=1&playlist={{ $videoId }}&controls=0&rel=0&modestbranding=1&iv_load_policy=3&enablejsapi=1&playsinline=1"
            frameborder="0"
            allow="autoplay; fullscreen">
        </iframe>
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-inner">
        <h1 data-aos="fade-up">Explore the Untamed <br><span style="color: #3b82f6;">East Borneo</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Experience the magic of Bontang's hidden gems, from crystal clear islands to the heart of the tropical jungle.</p>

        <!-- Search Bar Form -->
        <div class="search-box" data-aos="fade-up" data-aos-delay="200">
            <div class="search-field">
                <label>Destinasi</label>
                <select id="wa-destinasi">
                    <option value="Pulau Beras Basah">Pulau Beras Basah</option>
                    <option value="Taman Nasional Kutai">TN Kutai (Prevab)</option>
                    <option value="Bontang Kuala">Bontang Kuala</option>
                    <option value="Lembah Permai">Lembah Permai</option>
                </select>
            </div>

            <div class="search-field">
                <label>Tanggal</label>
                <input type="date" id="wa-tanggal" value="{{ date('Y-m-d') }}">
            </div>

            <div class="search-field">
                <label>Jumlah Orang</label>
                <input type="number" id="wa-pax" placeholder="Contoh: 2">
            </div>

            <button onclick="sendToWhatsApp()" class="btn-search-wa">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.171c1.567.93 3.107 1.403 4.803 1.405 5.311 0 9.634-4.323 9.637-9.635.001-2.574-1.003-4.993-2.827-6.816-1.824-1.824-4.242-2.827-6.814-2.828-5.313 0-9.637 4.324-9.639 9.636-.001 1.77.475 3.493 1.378 5.027l-.992 3.621 3.714-.974zm11.235-7.147c-.302-.151-1.787-.882-2.063-.982-.277-.1-.478-.151-.68.151-.202.302-.782.982-.958 1.183-.176.201-.352.226-.654.076-.302-.151-1.274-.469-2.426-1.496-.897-.8-1.502-1.788-1.678-2.089-.176-.302-.019-.465.132-.615.136-.135.302-.352.453-.529.151-.176.201-.302.302-.503.101-.201.05-.377-.026-.528-.075-.151-.68-1.634-.932-2.237-.245-.588-.495-.508-.68-.517-.175-.008-.377-.01-.578-.01-.201 0-.528.075-.805.377-.277.301-1.057 1.031-1.057 2.515 0 1.485 1.082 2.918 1.232 3.119.151.201 2.13 3.253 5.16 4.561.721.311 1.282.497 1.719.637.724.232 1.384.2 1.905.122.58-.087 1.787-.73 2.039-1.433.252-.704.252-1.308.176-1.433-.075-.126-.277-.201-.579-.352z"/></svg>
                Cari Sekarang
            </button>
        </div>
    </div>
</section>

<script>
    function sendToWhatsApp() {
        const destinasi = document.getElementById('wa-destinasi').value;
        const tanggal = document.getElementById('wa-tanggal').value;
        const pax = document.getElementById('wa-pax').value || '1';
        const nomorAdmin = "{{ $waNumber }}";

        // Template Pesan
        const text = `Halo Admin, saya ingin memesan paket wisata:%0A%0A` +
                     `📍 *Destinasi:* ${destinasi}%0A` +
                     `📅 *Tanggal:* ${tanggal}%0A` +
                     `👥 *Jumlah Orang:* ${pax} Orang%0A%0A` +
                     `Mohon informasi ketersediaan dan harganya. Terima kasih!`;

        const waUrl = `https://wa.me/6281252118668?text=${text}`;

        // Buka di tab baru
        window.open(waUrl, '_blank');
    }
</script>
