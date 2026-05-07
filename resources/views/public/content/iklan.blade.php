@php
    // Ambil data dengan filter yang lebih aman
    $activeAds = \App\Models\Ad::where('is_active', true)->latest()->get();
@endphp

<section class="premium-ads-section">
    <div class="container">
        @if($activeAds->isEmpty())
            {{-- State saat kosong: Tetap rapi tanpa merusak layout --}}
            <div class="ads-empty-state text-center py-5" style="border: 2px dashed #e2e8f0; border-radius: 24px;">
                <p class="text-muted m-0">Informasi promosi akan segera hadir.</p>
            </div>
        @else
            <!-- Header Section -->
            <div class="ads-header mb-4" data-aos="fade-up">
                <div class="ads-label">Featured Promotion</div>
                <h3 class="fw-bold mt-2">Penawaran Eksklusif</h3>
            </div>

            <div class="ads-grid">
                @foreach($activeAds as $ad)
                    <div class="ad-card-item" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <a href="{{ $ad->link ?? '#' }}" target="_blank" class="ad-link">
                            <div class="ad-image-box">
                                <img src="{{ asset('storage/' . $ad->image) }}"
                                     alt="{{ $ad->title }}"
                                     class="ad-main-img"
                                     onerror="this.src='https://placehold.co/800x450/f1f5f9/64748b?text=Image+Not+Found'">

                                <div class="ad-overlay">
                                    <div class="ad-text-content">
                                        <h4 class="ad-title">{{ $ad->title }}</h4>
                                        <div class="ad-action">
                                            <span>Lihat Detail</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
<style>
    .premium-ads-section {
        padding: 80px 0;
        background-color: transparent;
    }

    .ads-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: #3b82f6; /* Warna aksen lebih cerah */
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ads-label::before {
        content: '';
        width: 30px;
        height: 2px;
        background: #3b82f6;
    }

    /* Grid System yang Lebih Stabil */
    .ads-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }

    .ad-card-item {
        position: relative;
        border-radius: 28px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.1);
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .ad-image-box {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
    }

    .ad-main-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
    }

    /* Elegant Overlay */
    .ad-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(15, 23, 42, 0.95) 0%,
            rgba(15, 23, 42, 0.4) 50%,
            transparent 100%
        );
        display: flex;
        align-items: flex-end;
        padding: 30px;
        transition: all 0.4s ease;
    }

    .ad-title {
        color: white;
        font-size: 1.35rem;
        font-weight: 700;
        margin: 0;
        line-height: 1.3;
        transform: translateY(15px);
        transition: transform 0.4s ease;
    }

    .ad-action {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #93c5fd;
        font-size: 0.85rem;
        font-weight: 600;
        margin-top: 12px;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.4s ease;
    }

    /* Hover State */
    .ad-card-item:hover {
        transform: translateY(-12px);
        box-shadow: 0 30px 60px -20px rgba(15, 23, 42, 0.25);
    }

    .ad-card-item:hover .ad-main-img {
        transform: scale(1.1);
    }

    .ad-card-item:hover .ad-overlay {
        background: linear-gradient(
            to top,
            rgba(37, 99, 235, 0.9) 0%, /* Berubah jadi biru saat hover */
            rgba(15, 23, 42, 0.5) 100%
        );
    }

    .ad-card-item:hover .ad-title {
        transform: translateY(0);
    }

    .ad-card-item:hover .ad-action {
        opacity: 1;
        transform: translateY(0);
    }

    /* Breakpoints */
    @media (max-width: 768px) {
        .premium-ads-section { padding: 40px 0; }
        .ad-title { font-size: 1.15rem; }
        .ads-grid { gap: 20px; }
    }
</style>
