<style>
    /* --- Why Choose Us Section --- */
    .why-choose-us-refined {
        padding: 120px 8%;
        background-color: #f0f9ff; /* Background biru sangat muda */
        overflow: hidden;
    }

    .container-refined {
        max-width: 1200px;
        margin: 0 auto;
    }

    .header-content-refined {
        text-align: center;
        margin-bottom: 80px;
    }

    .title-refined {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.8rem, 4vw, 2.8rem);
        color: #1a4f8b;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .blue-ref { color: #3b82f6; }

    .subtitle-refined {
        color: #5c7c99;
        font-size: 1.1rem;
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    /* --- Grid Layout --- */
    .island-explorer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }

    /* --- Card Style --- */
    .explorer-island {
        background: white;
        padding: 45px 35px;
        border-radius: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        border: 2px solid #e0f2fe;
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.05);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        z-index: 1;
    }

    /* Hover State */
    .explorer-island:hover {
        transform: translateY(-15px);
        background-color: #1a4f8b;
        border-color: #1a4f8b;
        box-shadow: 0 30px 60px rgba(26, 79, 139, 0.2);
    }

    /* --- Icon Wrap --- */
    .icon-wrap {
        width: 64px;
        height: 64px;
        background: #f0f7ff;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3b82f6;
        margin-bottom: 25px;
        transition: 0.4s;
        transform: rotate(-5deg);
    }

    .explorer-island:hover .icon-wrap {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        transform: rotate(0deg) scale(1.1);
    }

    /* --- Circular Image (Binocular View) --- */
    .island-media {
        width: 140px;
        height: 140px;
        overflow: hidden;
        border-radius: 50%;
        border: 6px solid #f0f9ff;
        margin-bottom: 25px;
        transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .island-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .explorer-island:hover .island-media {
        border-color: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    /* --- Text Styling --- */
    .island-text-ref h3 {
        color: #0f172a;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .island-text-ref p {
        color: #64748b;
        font-size: 1rem;
        line-height: 1.6;
        transition: 0.3s;
    }

    /* Change color on Hover */
    .explorer-island:hover h3 { color: white; }
    .explorer-island:hover p { color: rgba(255, 255, 255, 0.8); }

    /* --- Responsive --- */
    @media (max-width: 768px) {
        .why-choose-us-refined { padding: 80px 5%; }
        .island-explorer-grid { grid-template-columns: 1fr; }
        .explorer-island { padding: 35px 25px; }
    }
</style>

@php
    $features = \App\Models\Feature::orderBy('order', 'asc')->get();
@endphp

<section class="why-choose-us-refined">
    <div class="container-refined">
        <!-- Header Tetap Statis atau bisa diambil dari tabel settings -->
        <div class="header-content-refined" data-aos="fade-up">
            <h2 class="title-refined">Kenapa Memilih <span class="blue-ref">Healing in Bontang?</span></h2>
            <p class="subtitle-refined">Ciptakan kenangan terindah dalam perjalanan bahari yang aman, nyaman, dan penuh makna.</p>
        </div>

        <div class="island-explorer-grid">
            @foreach($features as $index => $f)
                <div class="explorer-island" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="icon-wrap">
                        <!-- Render SVG mentah dari database -->
                        {!! $f->icon !!}
                    </div>
                    <div class="island-media">
                        <img src="{{ $f->image ? asset('storage/' . $f->image) : 'https://via.placeholder.com/300' }}" alt="{{ $f->title }}">
                    </div>
                    <div class="island-text-ref">
                        <h3>{{ $f->title }}</h3>
                        <p>{{ $f->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
