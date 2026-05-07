@extends('public.layouts.app')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <!-- Header Section -->
        <div class="row mb-5 align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold text-dark mb-2">Jelajahi Wisata Bontang</h2>
                <p class="text-muted mb-0">Temukan paket perjalanan impian Anda di sini.</p>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <form action="{{ route('packages.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari wisata..." value="{{ request('search') }}">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Termurah</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Termahal</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Packages Grid -->
        <div class="row g-4">
            @forelse($packages as $item)
            <div class="col-md-6 col-lg-4">
                <div class="tour-card">
                    <div class="tour-card-image">
                        <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}">
                        @if($item->promo_badge)
                            <span class="tour-badge">{{ $item->promo_badge }}</span>
                        @endif
                    </div>
                    <div class="tour-card-body">
                        <div class="tour-meta">
                            <span class="tour-duration">
                                {{ $item->duration }}
                            </span>
                            @if($item->rating)
                            <span class="tour-rating">
                                {{ $item->rating }}
                            </span>
                            @endif
                        </div>
                        <h3 class="tour-title">{{ $item->name }}</h3>
                        <div class="tour-price">
                            @if($item->old_price)
                                <span class="tour-price-old">Rp {{ number_format($item->old_price) }}</span>
                            @endif
                            <span class="tour-price-current">Rp {{ number_format($item->current_price) }}</span>
                        </div>
                        <a href="{{ route('packages.show', $item->slug) }}" class="tour-button">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <div class="empty-state-icon"></div>
                    <h3 class="empty-state-title">Belum Ada Paket Wisata</h3>
                    <p class="empty-state-text">Maaf, paket wisata belum tersedia saat ini.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($packages->hasPages())
        <div class="pagination-wrapper">
            {{ $packages->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</section>

<style>
/* ============================================
   VARIABLES & RESET
============================================ */
:root {
    --primary: #1a4f8b;
    --primary-dark: #0e3a66;
    --primary-light: #e8f0f9;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --dark: #1e293b;
    --gray: #64748b;
    --gray-light: #94a3b8;
    --border: #e2e8f0;
    --light: #f8fafc;
    --white: #ffffff;
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    --radius: 12px;
    --radius-lg: 16px;
    --transition: all 0.3s ease;
}

/* ============================================
   SECTION STYLES
============================================ */
.bg-light {
    background-color: var(--light) !important;
}

section {
    padding: 60px 0;
}

/* ============================================
   TOUR CARD COMPONENT
============================================ */
.tour-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: var(--transition);
    box-shadow: var(--shadow);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.tour-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
}

/* Card Image */
.tour-card-image {
    position: relative;
    overflow: hidden;
    height: 220px;
    background: var(--light);
}

.tour-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.tour-card:hover .tour-card-image img {
    transform: scale(1.08);
}

/* Promo Badge */
.tour-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--danger);
    color: var(--white);
    padding: 6px 14px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
    letter-spacing: 0.3px;
    z-index: 1;
}

/* Card Body */
.tour-card-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* Meta Info */
.tour-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.tour-duration {
    font-size: 13px;
    color: var(--primary);
    font-weight: 600;
}

.tour-rating {
    font-size: 13px;
    color: var(--warning);
    font-weight: 600;
}

/* Title */
.tour-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 16px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 50px;
}

/* Price Section */
.tour-price {
    margin-top: auto;
    margin-bottom: 16px;
}

.tour-price-old {
    font-size: 13px;
    color: var(--gray-light);
    text-decoration: line-through;
    display: block;
}

.tour-price-current {
    font-size: 22px;
    font-weight: 800;
    color: var(--success);
    display: block;
    line-height: 1.2;
}

/* Button */
.tour-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 10px 20px;
    background: transparent;
    border: 2px solid var(--primary);
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    border-radius: 30px;
    transition: var(--transition);
    text-align: center;
}

.tour-button:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(26, 79, 139, 0.3);
}

/* ============================================
   FORM ELEMENTS
============================================ */
.form-control,
.form-select {
    border-radius: 10px;
    border: 1px solid var(--border);
    padding: 10px 16px;
    font-size: 14px;
    transition: var(--transition);
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(26, 79, 139, 0.1);
    outline: none;
}

/* ============================================
   EMPTY STATE
============================================ */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: var(--radius-lg);
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--light) 100%);
    border-radius: 50%;
    position: relative;
}

.empty-state-icon::before {
    content: "🏝️";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 40px;
}

.empty-state-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 8px;
}

.empty-state-text {
    color: var(--gray);
    font-size: 14px;
    margin: 0;
}

/* ============================================
   PAGINATION
============================================ */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 48px;
}

.pagination {
    display: flex;
    gap: 8px;
    padding-left: 0;
    list-style: none;
}

.pagination .page-item {
    display: inline-block;
}

.pagination .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    background: var(--white);
    border: 1px solid var(--border);
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    border-radius: 8px;
    transition: var(--transition);
}

.pagination .page-link:hover {
    background: var(--primary-light);
    border-color: var(--primary);
}

.pagination .active .page-link {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white);
}

.pagination .disabled .page-link {
    color: var(--gray-light);
    pointer-events: none;
    cursor: not-allowed;
}

/* ============================================
   RESPONSIVE DESIGN
============================================ */
/* Tablet (768px - 992px) */
@media (max-width: 991px) {
    section {
        padding: 48px 0;
    }

    .tour-card-image {
        height: 200px;
    }

    .tour-title {
        font-size: 17px;
        min-height: 46px;
    }

    .tour-price-current {
        font-size: 20px;
    }
}

/* Mobile Landscape (576px - 768px) */
@media (max-width: 768px) {
    section {
        padding: 40px 0;
    }

    .tour-card-image {
        height: 200px;
    }

    .tour-card-body {
        padding: 16px;
    }

    .tour-title {
        font-size: 16px;
        min-height: 44px;
    }

    .tour-meta {
        margin-bottom: 10px;
    }

    .tour-price-current {
        font-size: 18px;
    }

    .tour-button {
        padding: 8px 16px;
        font-size: 13px;
    }

    .pagination .page-link {
        min-width: 36px;
        height: 36px;
        font-size: 13px;
    }
}

/* Mobile Portrait (<576px) */
@media (max-width: 575px) {
    section {
        padding: 32px 0;
    }

    /* Header menjadi stacked */
    .row .col-md-6:first-child {
        text-align: center;
    }

    .row .col-md-6:first-child h2 {
        font-size: 24px;
    }

    /* Filter form full width */
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 12px !important;
    }

    .form-control,
    .form-select {
        width: 100% !important;
    }

    /* Card grid menjadi single column */
    .col-md-6.col-lg-4 {
        padding: 0 12px;
    }

    .tour-card-image {
        height: 180px;
    }

    .tour-card-body {
        padding: 14px;
    }

    .tour-title {
        font-size: 15px;
        min-height: 40px;
        margin-bottom: 12px;
    }

    .tour-duration,
    .tour-rating {
        font-size: 11px;
    }

    .tour-price-old {
        font-size: 11px;
    }

    .tour-price-current {
        font-size: 16px;
    }

    .tour-button {
        padding: 7px 14px;
        font-size: 12px;
    }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 32px;
    }

    .pagination {
        gap: 5px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination .page-link {
        min-width: 32px;
        height: 32px;
        font-size: 12px;
        padding: 0 8px;
    }
}

/* Small Mobile (<400px) */
@media (max-width: 400px) {
    .tour-card-image {
        height: 160px;
    }

    .tour-card-body {
        padding: 12px;
    }

    .tour-title {
        font-size: 14px;
        min-height: 38px;
    }

    .tour-price-current {
        font-size: 15px;
    }
}

/* ============================================
   UTILITY CLASSES
============================================ */
.text-dark {
    color: var(--dark) !important;
}

.text-muted {
    color: var(--gray) !important;
}

.text-primary {
    color: var(--primary) !important;
}

.text-success {
    color: var(--success) !important;
}

.fw-bold {
    font-weight: 700 !important;
}

.fw-semibold {
    font-weight: 600 !important;
}

.mb-0 {
    margin-bottom: 0 !important;
}

.mb-2 {
    margin-bottom: 8px !important;
}

.mb-5 {
    margin-bottom: 48px !important;
}

.mt-3 {
    margin-top: 16px !important;
}

.mt-4 {
    margin-top: 24px !important;
}

.mt-md-0 {
    margin-top: 0 !important;
}

.g-4 {
    gap: 24px;
}

/* Grid System */
.row {
    display: flex;
    flex-wrap: wrap;
    margin: -12px;
}

[class*="col-"] {
    padding: 12px;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
}

.col-lg-4 {
    flex: 0 0 33.333333%;
    max-width: 33.333333%;
}

.col-12 {
    flex: 0 0 100%;
    max-width: 100%;
}

@media (max-width: 991px) {
    .col-lg-4 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 575px) {
    .col-md-6,
    .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* Flex Utilities */
.d-flex {
    display: flex;
}

.gap-2 {
    gap: 8px;
}

.align-items-center {
    align-items: center;
}

.justify-content-center {
    justify-content: center;
}

.text-md-end {
    text-align: right;
}

.text-center {
    text-align: center;
}

@media (max-width: 767px) {
    .text-md-end {
        text-align: left;
    }
}
</style>
@endsection
