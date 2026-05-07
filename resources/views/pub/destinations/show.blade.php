@extends('public.layouts.app')

@section('content')
<section class="destination-detail-section">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('destinations.index') }}">Destinasi</a></li>
                <li class="breadcrumb-item active">{{ $destination->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="destination-detail-card">
                    <div class="destination-detail-image">
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}">
                    </div>

                    <div class="destination-detail-content">
                        <h1 class="destination-detail-title">{{ $destination->name }}</h1>

                        <div class="destination-detail-description">
                            <p>{{ $destination->description }}</p>
                        </div>

                        <!-- Info Tambahan bisa ditambahkan di sini -->
                        <div class="destination-info-box">
                            <div class="info-item">
                                <div class="info-label">Lokasi</div>
                                <div class="info-value">Bontang, Kalimantan Timur</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Status</div>
                                <div class="info-value">Destinasi Populer</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Popular Destinations -->
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Destinasi Populer Lainnya</h3>
                    <div class="popular-list">
                        @foreach($popularDestinations as $popular)
                        <a href="{{ route('destinations.show', $popular->slug) }}" class="popular-item">
                            <div class="popular-image">
                                <img src="{{ asset('storage/' . $popular->image) }}" alt="{{ $popular->name }}">
                            </div>
                            <div class="popular-info">
                                <h4 class="popular-name">{{ $popular->name }}</h4>
                                <p class="popular-desc">{{ Str::limit($popular->description, 50) }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="sidebar-card cta-card">
                    <h3 class="sidebar-title">Mulai Petualangan Anda</h3>
                    <p>Jelajahi keindahan Bontang bersama kami. Dapatkan pengalaman liburan tak terlupakan.</p>
                    <a href="{{ route('packages.index') }}" class="cta-button">Lihat Paket Wisata</a>
                </div>
            </div>
        </div>

        <!-- Related Destinations -->
        @if($relatedDestinations->count() > 0)
        <div class="related-destinations">
            <h2 class="related-title">Destinasi Terkait</h2>
            <div class="related-grid">
                @foreach($relatedDestinations as $related)
                <div class="related-item">
                    <a href="{{ route('destinations.show', $related->slug) }}">
                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}">
                        <div class="related-overlay">
                            <h4>{{ $related->name }}</h4>
                            <span>Lihat Detail</span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Back Button -->
        <div class="back-button">
            <a href="{{ route('destinations.index') }}" class="btn-back">Kembali ke Daftar Destinasi</a>
        </div>
    </div>
</section>

<style>
.destination-detail-section {
    padding: 60px 8%;
    background: #f8fafc;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.breadcrumb-nav {
    margin-bottom: 32px;
}

.breadcrumb {
    display: flex;
    gap: 8px;
    list-style: none;
    padding: 0;
}

.breadcrumb-item a {
    color: #3b82f6;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: #64748b;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: -15px;
}

.col-lg-8 {
    flex: 0 0 66.666667%;
    max-width: 66.666667%;
    padding: 15px;
}

.col-lg-4 {
    flex: 0 0 33.333333%;
    max-width: 33.333333%;
    padding: 15px;
}

.destination-detail-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}

.destination-detail-image {
    max-height: 450px;
    overflow: hidden;
}

.destination-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.destination-detail-content {
    padding: 32px;
}

.destination-detail-title {
    font-size: 28px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 20px;
}

.destination-detail-description p {
    font-size: 16px;
    line-height: 1.8;
    color: #475569;
    margin-bottom: 24px;
}

.destination-info-box {
    background: #f8fafc;
    border-radius: 16px;
    padding: 20px;
    margin-top: 24px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #e2e8f0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: #64748b;
}

.info-value {
    color: #1e293b;
    font-weight: 500;
}

.sidebar-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.sidebar-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #3b82f6;
    display: inline-block;
}

.popular-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.popular-item {
    display: flex;
    gap: 12px;
    text-decoration: none;
    transition: all 0.3s;
    padding: 8px;
    border-radius: 12px;
}

.popular-item:hover {
    background: #f8fafc;
    transform: translateX(5px);
}

.popular-image {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
}

.popular-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.popular-info {
    flex: 1;
}

.popular-name {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.popular-desc {
    font-size: 12px;
    color: #64748b;
    line-height: 1.4;
}

.cta-card {
    text-align: center;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.cta-card .sidebar-title {
    color: white;
    border-bottom-color: white;
}

.cta-card p {
    margin-bottom: 20px;
    line-height: 1.6;
}

.cta-button {
    display: inline-block;
    padding: 12px 24px;
    background: white;
    color: #3b82f6;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s;
}

.cta-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.related-destinations {
    margin-top: 48px;
    padding-top: 48px;
    border-top: 1px solid #e2e8f0;
}

.related-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 24px;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}

.related-item {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    aspect-ratio: 4 / 3;
}

.related-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.related-item:hover img {
    transform: scale(1.05);
}

.related-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.3s;
}

.related-item:hover .related-overlay {
    opacity: 1;
}

.related-overlay h4 {
    color: white;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 8px;
}

.related-overlay span {
    color: #3b82f6;
    font-size: 12px;
    font-weight: 600;
}

.back-button {
    text-align: center;
    margin-top: 48px;
}

.btn-back {
    display: inline-block;
    padding: 12px 28px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 40px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59,130,246,0.3);
}

@media (max-width: 768px) {
    .destination-detail-section {
        padding: 40px 5%;
    }
    .col-lg-8, .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    .destination-detail-title {
        font-size: 24px;
    }
    .related-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
