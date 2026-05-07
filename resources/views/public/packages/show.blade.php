@extends('public.layouts.app')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('packages.index') }}" class="text-decoration-none">Beranda</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ $package->name }}
            </li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Main Content Section -->
        <div class="col-lg-8">
            <!-- Package Image -->
            <div class="package-image-wrapper mb-4">
                <img src="{{ asset('storage/'.$package->image) }}"
                     class="package-image"
                     alt="{{ $package->name }}">
            </div>

            <!-- Package Info -->
            <div class="package-info">
                <h1 class="package-title">{{ $package->name }}</h1>

                <div class="package-meta">
                    <div class="meta-item">
                        <span class="meta-icon location-icon"></span>
                        <span>Bontang, Kalimantan Timur</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-icon duration-icon"></span>
                        <span>{{ $package->duration }}</span>
                    </div>
                    @if($package->rating)
                    <div class="meta-item">
                        <span class="meta-icon rating-icon"></span>
                        <span>{{ $package->rating }} Rating</span>
                    </div>
                    @endif
                </div>

                <!-- Description Section -->
                <div class="description-card">
                    <h4 class="description-title">Deskripsi Paket</h4>
                    <div class="description-content">
                        <p>
                            Jelajahi keindahan alam Kota Bontang dengan paket eksklusif kami.
                            Nikmati fasilitas terbaik dan pemandu profesional selama perjalanan Anda.
                        </p>
                        @if($package->description)
                            <p>{{ $package->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Booking Section -->
        <div class="col-lg-4">
            <div class="booking-card">
                <div class="booking-card-body">
                    <div class="price-section">
                        <p class="price-label">Harga Mulai Dari</p>
                        <h2 class="price-value">Rp {{ number_format($package->current_price) }}</h2>
                    </div>

                    <a href="https://wa.me/6281252118668?text=Halo, saya ingin pesan paket {{ urlencode($package->name) }}"
                       class="booking-button">
                        Pesan Sekarang
                    </a>

                    <p class="price-note">
                        Harga dapat berubah sewaktu-waktu
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ============================================
   VARIABLES
============================================ */
:root {
    --primary: #1a4f8b;
    --primary-dark: #0e3a66;
    --primary-light: #e8f0f9;
    --success: #10b981;
    --success-dark: #059669;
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
    --radius: 12px;
    --radius-lg: 16px;
    --transition: all 0.3s ease;
}

/* ============================================
   PACKAGE IMAGE
============================================ */
.package-image-wrapper {
    border-radius: var(--radius-lg);
    overflow: hidden;
    background: var(--light);
    box-shadow: var(--shadow-md);
}

.package-image {
    width: 100%;
    max-height: 450px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.package-image-wrapper:hover .package-image {
    transform: scale(1.02);
}

/* ============================================
   PACKAGE INFO
============================================ */
.package-info {
    margin-top: 24px;
}

.package-title {
    font-size: 28px;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 16px;
    line-height: 1.3;
}

/* Meta Items */
.package-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: var(--gray);
}

.meta-icon {
    display: inline-block;
    width: 18px;
    height: 18px;
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
}

.location-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%231a4f8b' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z' /%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M15 11a3 3 0 11-6 0 3 3 0 016 0z' /%3E%3C/svg%3E");
}

.duration-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%231a4f8b' stroke-width='2'%3E%3Ccircle cx='12' cy='12' r='10' /%3E%3Cpolyline points='12 6 12 12 16 14' /%3E%3C/svg%3E");
}

.rating-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23f59e0b' viewBox='0 0 20 20'%3E%3Cpath d='M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z' /%3E%3C/svg%3E");
}

/* Description Card */
.description-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: var(--shadow);
    margin-top: 24px;
}

.description-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--primary);
    display: inline-block;
}

.description-content p {
    color: var(--gray);
    line-height: 1.8;
    font-size: 15px;
    margin-bottom: 16px;
}

.description-content p:last-child {
    margin-bottom: 0;
}

/* ============================================
   BOOKING CARD (SIDEBAR)
============================================ */
.booking-card {
    position: sticky;
    top: 20px;
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    transition: var(--transition);
}

.booking-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
}

.booking-card-body {
    padding: 28px 24px;
    text-align: center;
}

.price-section {
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}

.price-label {
    font-size: 13px;
    color: var(--gray);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.price-value {
    font-size: 32px;
    font-weight: 800;
    color: var(--success);
    margin: 0;
    line-height: 1.2;
}

.booking-button {
    display: block;
    width: 100%;
    padding: 14px 24px;
    background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
    color: var(--white);
    text-decoration: none;
    font-weight: 700;
    font-size: 16px;
    text-align: center;
    border-radius: 40px;
    transition: var(--transition);
    margin-bottom: 16px;
}

.booking-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    color: var(--white);
}

.price-note {
    font-size: 12px;
    color: var(--gray-light);
    margin: 0;
}

/* ============================================
   BREADCRUMB STYLING
============================================ */
.breadcrumb {
    display: flex;
    flex-wrap: wrap;
    padding: 0;
    margin: 0;
    list-style: none;
    background: transparent;
}

.breadcrumb-item {
    font-size: 14px;
}

.breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
    transition: var(--transition);
}

.breadcrumb-item a:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: var(--gray);
}

.breadcrumb-item + .breadcrumb-item {
    padding-left: 8px;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "/";
    padding-right: 8px;
    color: var(--gray-light);
}

/* ============================================
   RESPONSIVE DESIGN
============================================ */
/* Tablet (768px - 992px) */
@media (max-width: 991px) {
    .container {
        padding-left: 24px;
        padding-right: 24px;
    }

    .package-title {
        font-size: 24px;
    }

    .price-value {
        font-size: 28px;
    }

    .booking-card-body {
        padding: 20px;
    }
}

/* Mobile Landscape (576px - 768px) */
@media (max-width: 768px) {
    .container {
        padding-left: 20px;
        padding-right: 20px;
    }

    .package-title {
        font-size: 22px;
    }

    .package-meta {
        gap: 16px;
    }

    .meta-item {
        font-size: 13px;
    }

    .description-card {
        padding: 20px;
    }

    .description-title {
        font-size: 16px;
    }

    .description-content p {
        font-size: 14px;
        line-height: 1.7;
    }

    .price-value {
        font-size: 26px;
    }

    .booking-button {
        padding: 12px 20px;
        font-size: 15px;
    }
}

/* Mobile Portrait (<576px) */
@media (max-width: 575px) {
    .container {
        padding-left: 16px;
        padding-right: 16px;
    }

    .package-image {
        max-height: 250px;
    }

    .package-title {
        font-size: 20px;
        margin-bottom: 12px;
    }

    .package-meta {
        gap: 12px;
        flex-direction: column;
        margin-bottom: 20px;
    }

    .meta-item {
        font-size: 13px;
    }

    .description-card {
        padding: 16px;
        margin-top: 20px;
    }

    .description-title {
        font-size: 16px;
        margin-bottom: 12px;
    }

    .description-content p {
        font-size: 14px;
    }

    /* Booking Card menjadi di bawah image di mobile */
    .col-lg-4 {
        margin-top: 20px;
    }

    .booking-card {
        position: relative;
        top: 0;
    }

    .booking-card-body {
        padding: 20px 16px;
    }

    .price-label {
        font-size: 12px;
    }

    .price-value {
        font-size: 24px;
    }

    .booking-button {
        padding: 12px 16px;
        font-size: 14px;
    }

    /* Breadcrumb */
    .breadcrumb-item {
        font-size: 12px;
    }
}

/* Small Mobile (<400px) */
@media (max-width: 400px) {
    .package-title {
        font-size: 18px;
    }

    .price-value {
        font-size: 22px;
    }

    .description-card {
        padding: 14px;
    }

    .booking-card-body {
        padding: 16px;
    }
}

/* ============================================
   GRID SYSTEM
============================================ */
.row {
    display: flex;
    flex-wrap: wrap;
    margin: -12px;
}

[class*="col-"] {
    padding: 12px;
}

.col-lg-8 {
    flex: 0 0 66.666667%;
    max-width: 66.666667%;
}

.col-lg-4 {
    flex: 0 0 33.333333%;
    max-width: 33.333333%;
}

@media (max-width: 991px) {
    .col-lg-8,
    .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

.g-4 {
    margin: -12px;
}

.g-4 > [class*="col-"] {
    padding: 12px;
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

.text-success {
    color: var(--success) !important;
}

.fw-bold {
    font-weight: 700 !important;
}

.mb-2 {
    margin-bottom: 8px !important;
}

.mb-3 {
    margin-bottom: 12px !important;
}

.mb-4 {
    margin-bottom: 16px !important;
}

.mt-4 {
    margin-top: 16px !important;
}

.py-5 {
    padding-top: 48px !important;
    padding-bottom: 48px !important;
}

.text-decoration-none {
    text-decoration: none !important;
}

.text-center {
    text-align: center !important;
}
</style>
@endsection
