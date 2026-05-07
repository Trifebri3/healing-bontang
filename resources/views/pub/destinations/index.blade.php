@extends('public.layouts.app')

@section('content')
<section class="destinations-page-section">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-up">
            <h1 class="page-title">Destinasi Populer Bontang</h1>
            <p class="page-subtitle">Temukan destinasi wisata terbaik yang wajib Anda kunjungi di Kota Bontang</p>
        </div>

        <!-- Search Section -->
        <div class="search-section" data-aos="fade-up" data-aos-delay="100">
            <form action="{{ route('destinations.index') }}" method="GET" class="search-form">
                <div class="search-wrapper">
                    <input type="text" name="search" class="search-input"
                           placeholder="Cari destinasi..." value="{{ request('search') }}">
                    <button type="submit" class="search-btn">
                        Cari Destinasi
                    </button>
                </div>
            </form>
        </div>

        <!-- Destinations Grid -->
        @if($destinations->count() > 0)
        <div class="destinations-grid">
            @foreach($destinations as $destination)
            <div class="destination-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <a href="{{ route('destinations.show', $destination->slug) }}" class="destination-link">
                    <div class="destination-image">
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" loading="lazy">
                        <div class="destination-overlay">
                            <span class="view-detail">Lihat Detail</span>
                        </div>
                    </div>
                    <div class="destination-info">
                        <h3 class="destination-name">{{ $destination->name }}</h3>
                        <p class="destination-description">{{ Str::limit($destination->description, 80) }}</p>
                        <div class="destination-footer">
                            <span class="read-more">Jelajahi</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $destinations->appends(request()->query())->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-state-icon"></div>
            <h3 class="empty-state-title">Belum Ada Destinasi</h3>
            <p class="empty-state-text">Maaf, destinasi wisata belum tersedia saat ini.</p>
            <a href="{{ route('destinations.index') }}" class="empty-state-btn">Refresh Halaman</a>
        </div>
        @endif
    </div>
</section>

<style>
.destinations-page-section {
    padding: 80px 8%;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    min-height: calc(100vh - 200px);
}

.container {
    max-width: 1280px;
    margin: 0 auto;
}

.page-header {
    text-align: center;
    margin-bottom: 48px;
}

.page-title {
    font-size: 36px;
    font-weight: 800;
    background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 12px;
}

.page-subtitle {
    font-size: 16px;
    color: #64748b;
}

.search-section {
    max-width: 500px;
    margin: 0 auto 48px;
}

.search-wrapper {
    display: flex;
    gap: 12px;
    background: white;
    padding: 4px;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.search-input {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 50px;
    outline: none;
    font-size: 14px;
}

.search-btn {
    padding: 12px 28px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59,130,246,0.3);
}

.destinations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 48px;
}

.destination-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.destination-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px -12px rgba(0,0,0,0.15);
}

.destination-link {
    text-decoration: none;
    display: block;
}

.destination-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.destination-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.destination-card:hover .destination-image img {
    transform: scale(1.08);
}

.destination-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s;
}

.destination-card:hover .destination-overlay {
    opacity: 1;
}

.view-detail {
    padding: 10px 24px;
    background: white;
    color: #3b82f6;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
}

.destination-info {
    padding: 20px;
}

.destination-name {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 10px;
    line-height: 1.4;
}

.destination-description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 15px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.destination-footer {
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
}

.read-more {
    font-size: 13px;
    font-weight: 600;
    color: #3b82f6;
    transition: all 0.3s;
    display: inline-block;
}

.destination-card:hover .read-more {
    transform: translateX(8px);
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.empty-state-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
    border-radius: 50%;
    position: relative;
}

.empty-state-icon::before {
    content: "🏝️";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 48px;
    opacity: 0.5;
}

.empty-state-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
}

.empty-state-text {
    color: #64748b;
    margin-bottom: 24px;
}

.empty-state-btn {
    display: inline-block;
    padding: 10px 24px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
}

@media (max-width: 768px) {
    .destinations-page-section {
        padding: 60px 5%;
    }
    .page-title {
        font-size: 28px;
    }
    .search-wrapper {
        flex-direction: column;
        background: transparent;
        box-shadow: none;
        gap: 10px;
    }
    .search-input {
        background: white;
        border: 1px solid #e2e8f0;
    }
    .destinations-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
</style>
@endsection
