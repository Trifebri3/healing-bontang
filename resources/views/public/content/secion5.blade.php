<style>
    /* --- Artikel Section --- */
    .artikel-section {
        padding: 120px 0; /* Menggunakan container bootstrap untuk padding horizontal */
        background: radial-gradient(circle at top right, #f8fafc, #ffffff);
        overflow: hidden;
    }

    .artikel-header {
        margin-bottom: 70px;
        position: relative;
    }

    /* Judul dengan Aksen Line */
    .section-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(2rem, 5vw, 3rem);
        color: #0f172a;
        font-weight: 800;
        letter-spacing: -1px;
        line-height: 1.1;
    }

    .title-accent {
        display: block;
        height: 4px;
        width: 60px;
        background: #3b82f6;
        margin-top: 15px;
        border-radius: 2px;
    }

    /* Tombol View All yang Lebih Interaktif */
    .view-all {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #1e293b;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        padding: 12px 28px;
        border-radius: 100px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .view-all:hover {
        transform: scale(1.05);
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    /* Grid Layout Modern */
    .artikel-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    /* --- Card Style Unique --- */
    .artikel-card {
        background: #ffffff;
        border-radius: 30px;
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.6);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .artikel-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 40px 80px -20px rgba(15, 23, 42, 0.15);
        border-color: #3b82f6;
    }

    .card-img {
        position: relative;
        height: 280px;
        overflow: hidden;
    }

    /* Overlay gradasi pada gambar agar teks di atasnya (badge) terbaca */
    .card-img::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, transparent 40%);
        opacity: 0;
        transition: 0.5s;
    }

    .artikel-card:hover .card-img::after {
        opacity: 1;
    }

    .card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 1.2s cubic-bezier(0.2, 1, 0.2, 1);
    }

    .artikel-card:hover .card-img img {
        transform: scale(1.15);
    }

    .category-badge {
        position: absolute;
        top: 25px;
        left: 25px;
        background: rgba(255, 255, 255, 0.9);
        padding: 8px 20px;
        border-radius: 100px;
        font-size: 10px;
        font-weight: 900;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        backdrop-filter: blur(10px);
        z-index: 2;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    /* --- Card Body --- */
    .card-body {
        padding: 35px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .meta-info {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .card-title {
        font-size: 1.4rem;
        color: #0f172a;
        margin-bottom: 15px;
        line-height: 1.3;
        font-weight: 800;
        transition: 0.3s;
    }

    .card-excerpt {
        color: #475569;
        font-size: 0.95rem;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .card-footer {
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .read-more {
        text-decoration: none;
        color: #3b82f6;
        font-weight: 800;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
    }

    .read-more i {
        font-size: 18px;
        transition: 0.3s;
    }

    .read-more:hover {
        gap: 15px;
        color: #1d4ed8;
    }

    /* --- Responsive Sempurna --- */
    @media (max-width: 1100px) {
        .artikel-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .artikel-section { padding: 80px 0; }
        .artikel-grid { grid-template-columns: 1fr; gap: 40px; }
        .artikel-header { text-align: center; }
        .header-left { margin-bottom: 30px; }
        .section-sub { margin: 0 auto; }
        .view-all { width: 100%; justify-content: center; }
    }
</style>
<section class="artikel-section" id="blog">
    <div class="container">
        <!-- Header -->
        <div class="row artikel-header align-items-end" data-aos="fade-up">
            <div class="col-lg-8 col-md-7 header-left">
                <h2 class="section-title">
                    Inspirasi & <br><span class="text-blue">Cerita Perjalanan</span>
                    <span class="title-accent"></span>
                </h2>
                <p class="section-sub mt-4">Temukan tips eksklusif, panduan lokal, dan kisah tersembunyi yang hanya ada di Bontang.</p>
            </div>
            <div class="col-lg-4 col-md-5 text-md-end">
                <a href="{{ route('posts.index') }}" class="view-all">
                    <span>Eksplor Semua Artikel</span>
                    <i class="bi bi-arrow-right-circle-fill"></i>
                </a>
            </div>
        </div>

        <!-- Grid -->
        <div class="artikel-grid">
            @php
                $posts = \App\Models\Post::where('published_at', '<=', now())
                        ->orderBy('published_at', 'desc')
                        ->take(3)
                        ->get();
            @endphp

            @forelse($posts as $index => $post)
                <article class="artikel-card" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 150 }}">
                    <div class="card-img">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" loading="lazy">
                        <span class="category-badge">{{ $post->category }}</span>
                    </div>

                    <div class="card-body">
                        <div class="meta-info">
                            <i class="bi bi-calendar3"></i>
                            <span>{{ $post->published_at->translatedFormat('d M Y') }}</span>
                            <span class="mx-1">•</span>
                            <i class="bi bi-hourglass-split"></i>
                            <span>{{ $post->read_time }} Menit</span>
                        </div>

                        <h3 class="card-title">{{ Str::limit($post->title, 55) }}</h3>

                        <p class="card-excerpt">
                            {{ Str::limit($post->excerpt, 110) }}
                        </p>

                        <div class="card-footer">
                            <a href="{{ route('posts.show', $post->slug) }}" class="read-more">
                                LANJUTKAN MEMBACA
                                <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state-blog w-100 py-5 text-center bg-light rounded-5">
                    <div class="display-1 text-muted opacity-25 mb-3"><i class="bi bi-journal-x"></i></div>
                    <h3 class="empty-state-title">Belum Ada Artikel</h3>
                    <p class="empty-state-text">Kami sedang menyusun cerita menarik untuk Anda.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
