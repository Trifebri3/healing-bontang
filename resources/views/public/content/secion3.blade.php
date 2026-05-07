<style>
    /* --- Destinasi Section --- */
    .destinasi-section {
        padding: 100px 8%;
        background-color: #f8fafc;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* --- Header & Filter --- */
    .destinasi-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 50px;
        gap: 30px;
    }

    .section-title {
        font-size: clamp(1.8rem, 4vw, 2.8rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 15px;
    }

    .text-blue { color: #3b82f6; }

    .section-sub {
        color: #64748b;
        font-size: 1.1rem;
        max-width: 500px;
    }

    /* --- Package Grid --- */
    .package-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .package-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid #f1f5f9;
    }

    .package-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px -15px rgba(15, 23, 42, 0.15);
    }

    .package-img {
        position: relative;
        height: 240px;
        overflow: hidden;
    }

    .package-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .package-card:hover .package-img img {
        transform: scale(1.1);
    }

    .badge-promo {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(59, 130, 246, 0.9);
        backdrop-filter: blur(5px);
        color: white;
        padding: 6px 15px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
    }

    /* --- Card Content --- */
    .package-content {
        padding: 25px;
    }

    .content-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .duration {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .package-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 20px;
        line-height: 1.4;
        height: 56px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .price-box {
        margin-bottom: 25px;
    }

    .old-price {
        display: block;
        text-decoration: line-through;
        color: #94a3b8;
        font-size: 13px;
    }

    .current-price {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a4f8b;
    }

    .current-price small {
        font-size: 13px;
        color: #64748b;
        font-weight: 400;
    }

    /* --- Action Buttons --- */
    .package-footer {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 12px;
    }

    .btn-detail {
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        text-align: center;
        color: #475569;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-detail:hover { background: #f8fafc; color: #1a4f8b; }

    .btn-booking {
        padding: 12px;
        background: #1a4f8b;
        color: white;
        border: none;
        border-radius: 12px;
        text-align: center;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        transition: 0.3s;
        cursor: pointer;
    }

    .btn-booking:hover { background: #3b82f6; box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2); }

    /* --- View All Button --- */
    .view-all-wrapper {
        text-align: center;
        margin-top: 20px;
    }

    .btn-view-all {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 18px 40px;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 50px;
        color: #0f172a;
        text-decoration: none;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-view-all:hover {
        border-color: #3b82f6;
        color: #3b82f6;
        padding-right: 50px;
    }

    .star-icon { color: #f59e0b; font-size: 14px; }
</style>

@php
    // Mengambil paket terbaru (limit 3 atau 6 untuk halaman beranda)
    $packages = \App\Models\TravelPackage::latest()->take(6)->get();
@endphp

<section class="destinasi-section" id="packages">
    <div class="container">
        <div class="destinasi-header" data-aos="fade-up">
            <div class="title-area">
                <h2 class="section-title">Paket Wisata <span class="text-blue">Unggulan</span></h2>
                <p class="section-sub">Pilih petualangan terbaik dan ciptakan momen tidak terlupakan di Kota Bontang.</p>
            </div>
        </div>

        <div class="package-grid">
            @forelse($packages as $index => $item)
                <div class="package-card" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="package-img">
                        <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/default-package.jpg') }}" alt="{{ $item->name }}">

                        @if($item->promo_badge)
                            <div class="badge-promo">{{ $item->promo_badge }}</div>
                        @endif
                    </div>

                    <div class="package-content">
                        <div class="content-top">
                            <span class="duration">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                {{ $item->duration }}
                            </span>
                            <div class="rating">
                                @for($i = 0; $i < 5; $i++)
                                    <span class="star-icon">{{ $i < $item->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>

                        <h3 class="package-name">{{ $item->name }}</h3>

                        <div class="price-box">
                            @if($item->old_price)
                                <span class="old-price">Rp {{ number_format($item->old_price, 0, ',', '.') }}</span>
                            @else
                                <span class="old-price" style="visibility: hidden;">-</span>
                            @endif
                            <span class="current-price">Rp {{ number_format($item->current_price, 0, ',', '.') }}<small>/orang</small></span>
                        </div>

                        <div class="package-footer">
                            <!-- Link Detail mengarah ke rute show -->
                            <a href="{{ route('packages.show', $item->slug) }}" class="btn-detail">Detail</a>

                            <!-- Link Booking mengarah ke WhatsApp -->
                            <a href="https://wa.me/6281252118668?text=Halo, saya ingin memesan paket {{ $item->name }}" target="_blank" class="btn-booking">Booking</a>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <p style="color: #64748b;">Belum ada paket wisata yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>

        @if($packages->count() > 0)
        <div class="view-all-wrapper" data-aos="zoom-in">
            <!-- Link Lihat Semua mengarah ke rute index -->
            <a href="{{ route('packages.index') }}" class="btn-view-all">
                <span>Lihat Semua Paket Wisata</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
        @endif
    </div>
</section>
