<style>
    /* --- Gallery Section --- */
    .gallery-section {
        padding: 100px 8%;
        background-color: #ffffff;
    }

    .gallery-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 60px;
        gap: 30px;
    }

    .section-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        color: #0f172a;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .text-blue { color: #3b82f6; }

    .section-sub {
        color: #64748b;
        font-size: 1.1rem;
        max-width: 600px;
    }

    /* Link View All */
    .view-all-gallery {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #1a4f8b;
        font-weight: 700;
        padding: 12px 24px;
        background: #f0f9ff;
        border-radius: 50px;
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .view-all-gallery:hover {
        background: #3b82f6;
        color: white;
        gap: 15px;
    }

    /* --- Bento Grid Layout --- */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-template-rows: repeat(2, 300px);
        gap: 20px;
    }

    /* Gallery Item Style */
    .gallery-item {
        position: relative;
        border-radius: 28px;
        overflow: hidden;
        cursor: pointer;
        background: #f1f5f9;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Overlay Gradient */
    .item-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.4) 40%, transparent 100%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 35px;
        opacity: 0;
        transform: translateY(10px);
        transition: 0.4s ease;
    }

    .gallery-item:hover .item-overlay {
        opacity: 1;
        transform: translateY(0);
    }

    .gallery-item:hover img {
        transform: scale(1.1);
    }

    .item-overlay h3 {
        color: white;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .item-overlay p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* --- Bento Box Sizing --- */
    .item-large {
        grid-column: span 2;
        grid-row: span 2;
    }

    .item-wide {
        grid-column: span 2;
    }

    /* --- Empty State --- */
    .gallery-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 80px 20px;
        background: #f8fafc;
        border-radius: 28px;
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 24px;
        background: linear-gradient(135deg, #e2e8f0 0%, #f1f5f9 100%);
        border-radius: 50%;
        position: relative;
    }

    .empty-icon::before {
        content: "🖼️";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 48px;
        opacity: 0.5;
    }

    .empty-title {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 12px;
    }

    .empty-text {
        color: #64748b;
        font-size: 14px;
    }

    /* --- Responsive --- */
    @media (max-width: 1024px) {
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(4, 250px);
        }
        .item-large { grid-row: span 2; }
    }

    @media (max-width: 768px) {
        .gallery-section {
            padding: 60px 5%;
        }
        .gallery-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .gallery-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .gallery-item {
            height: 300px;
        }
        .view-all-gallery {
            width: 100%;
            justify-content: center;
        }
        .item-overlay {
            padding: 25px;
        }
        .item-overlay h3 {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 480px) {
        .gallery-section {
            padding: 40px 4%;
        }
        .section-title {
            font-size: 1.6rem;
        }
        .gallery-item {
            height: 250px;
        }
    }
</style>

<section class="gallery-section" id="gallery">
    <div class="container">
        <!-- Header -->
        <div class="gallery-header" data-aos="fade-up">
            <div class="header-left">
                <h2 class="section-title">Sudut Keindahan <span class="text-blue">Bontang</span></h2>
                <p class="section-sub">Abadikan momen dan temukan inspirasi visual dari surga tersembunyi di Kalimantan Timur.</p>
            </div>
            <div class="header-right">
                <a href="{{ route('galleries.index') }}" class="view-all-gallery">
                    Lihat Selengkapnya
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Bento Grid from Database -->
        @php
            $galleries = App\Models\Gallery::where('is_active', true)
                                          ->orderBy('order', 'asc')
                                          ->orderBy('id', 'asc')
                                          ->get();
        @endphp

        @if($galleries->count() > 0)
            <div class="gallery-grid">
                @foreach($galleries as $gallery)
                    @php
                        $gridClass = '';
                        if($gallery->type == 'large') {
                            $gridClass = 'item-large';
                        } elseif($gallery->type == 'wide') {
                            $gridClass = 'item-wide';
                        }
                    @endphp

                    <div class="gallery-item {{ $gridClass }}" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" loading="lazy">
                        <div class="item-overlay">
                            <h3>{{ $gallery->title }}</h3>
                            @if($gallery->description)
                                <p>{{ Str::limit($gallery->description, 100) }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="gallery-empty">
                <div class="empty-icon"></div>
                <h3 class="empty-title">Belum Ada Foto Galeri</h3>
                <p class="empty-text">Galeri foto akan segera hadir. Pantau terus website kami.</p>
            </div>
        @endif
    </div>
</section>
