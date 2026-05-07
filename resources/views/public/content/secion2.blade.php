@php
    // Mengambil data client dari database
    // Pastikan model Client memiliki kolom: name, logo, website_link (opsional)
    $clients = \App\Models\Client::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->get();
@endphp

<style>
    /* --- Client Section Styling --- */
    .client-section {
        padding: 120px 8%;
        background: radial-gradient(circle at top right, #f8fafc, #ffffff);
        overflow: hidden;
    }

    .container-custom {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* --- Header Modern --- */
    .client-intro {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 80px;
    }

    .client-badge {
        display: inline-block;
        padding: 8px 20px;
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border-radius: 100px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .client-intro h2 {
        font-family: 'Inter', sans-serif;
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -2px;
        line-height: 1;
    }

    /* --- Interactive Client Grid --- */
    .client-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 100px;
    }

    .client-card {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        padding: 30px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        text-decoration: none;
    }

    .client-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #3b82f6;
    }

    .client-icon-wrapper {
        width: 60px;
        height: 60px;
        background: #f8fafc;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.3s ease;
    }

    .client-card:hover .client-icon-wrapper {
        background: rgba(59, 130, 246, 0.1);
    }

    .client-card img {
        width: 40px;
        height: 40px;
        object-fit: contain;
        filter: grayscale(100%);
        transition: all 0.3s ease;
    }

    .client-card:hover img {
        filter: grayscale(0%);
        transform: scale(1.1);
    }

    .client-info h4 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
    }

    .client-info p {
        margin: 4px 0 0;
        font-size: 0.85rem;
        color: #64748b;
    }

    /* --- Seamless Logo Marquee --- */
    .marquee-container {
        padding: 60px 0;
        border-top: 1px solid #f1f5f9;
        position: relative;
    }

    .marquee-container::before, .marquee-container::after {
        content: "";
        position: absolute;
        top: 0; width: 150px; height: 100%; z-index: 2;
    }
    .marquee-container::before { left: 0; background: linear-gradient(to right, white, transparent); }
    .marquee-container::after { right: 0; background: linear-gradient(to left, white, transparent); }

    .marquee-content {
        display: flex;
        width: max-content;
        animation: marquee 30s linear infinite;
    }

    .marquee-track {
        display: flex;
        gap: 100px;
        padding: 0 50px;
        align-items: center;
    }

    .marquee-logo {
        height: 45px;
        width: auto;
        opacity: 0.5;
        filter: grayscale(100%);
        transition: all 0.3s ease;
    }

    .marquee-logo:hover {
        opacity: 1;
        filter: grayscale(0%);
    }

    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* --- Responsive --- */
    @media (max-width: 768px) {
        .client-section { padding: 80px 5%; }
        .client-grid { grid-template-columns: 1fr; }
        .marquee-track { gap: 50px; }
    }
</style>

<section class="client-section" id="clients">
    <div class="container-custom">
        <!-- Header -->
        <div class="client-intro" data-aos="fade-up">
            <span class="client-badge">Proven Track Record</span>
            <h2>Our Trusted <span style="color: #3b82f6;">Clients</span></h2>
        </div>

        <!-- Client Cards dari Database -->
        <div class="client-grid">
            @foreach($clients as $index => $client)
            <a href="{{ $client->website_link ?? 'javascript:void(0)' }}"
               class="client-card"
               data-aos="fade-up"
               data-aos-delay="{{ $index * 50 }}"
               target="{{ $client->website_link ? '_blank' : '_self' }}">
                <div class="client-icon-wrapper">
                    <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}">
                </div>
                <div class="client-info">
                    <h4>{{ $client->name }}</h4>
                    <p>Official Partner</p>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Logo Marquee untuk Efek Visual Dinamis -->
        <div class="marquee-container" data-aos="fade-in">
            <div class="marquee-content">
                <div class="marquee-track">
                    @foreach($clients as $client)
                        <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" class="marquee-logo">
                    @endforeach
                </div>
                {{-- Clone untuk seamless loop --}}
                <div class="marquee-track">
                    @foreach($clients as $client)
                        <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" class="marquee-logo">
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Pause marquee on hover
    const marqueeContent = document.querySelector('.marquee-content');
    if(marqueeContent) {
        marqueeContent.addEventListener('mouseenter', () => {
            marqueeContent.style.animationPlayState = 'paused';
        });
        marqueeContent.addEventListener('mouseleave', () => {
            marqueeContent.style.animationPlayState = 'running';
        });
    }
</script>
