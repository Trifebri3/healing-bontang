<section class="popular-destinations" id="destinations">
    <div class="container">
        <div class="header-gallery" data-aos="fade-up">
            <h2 class="section-title">Destinasi<br><span class="text-blue">Terpopuler</span><span class="title-dot"></span></h2>
            <p class="section-sub mt-4">Koleksi tempat terbaik yang wajib Anda kunjungi untuk merasakan esensi keindahan kota ini.</p>
        </div>

        <div class="desti-grid">
            @php
                $destinations = \App\Models\PopularDestination::where('is_active', true)
                                ->orderBy('order', 'asc')
                                ->get();
            @endphp

            @forelse($destinations as $index => $dest)
                <div class="position-relative" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">

                    <!-- Admin Floating Buttons - Hanya muncul jika login admin -->
                    @auth
                        @if(auth()->user()->is_admin ?? false)
                        <div class="admin-actions">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.destinations.edit', $dest->id) }}" class="btn btn-sm btn-light rounded-pill shadow-sm" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('admin.destinations.destroy', $dest->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger rounded-pill shadow-sm" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif
                    @endauth

                    <a href="{{ route('destinations.show', $dest->slug) }}" class="desti-card">
                        <img loading="lazy"
                             src="{{ asset('storage/' . $dest->image) }}"
                             alt="{{ $dest->name }}">

                        <div class="desti-overlay">
                            <div class="desti-info">
                                <h3>{{ $dest->name }}</h3>
                                <p>{{ Str::limit($dest->description, 85) }}</p>
                                <div class="explore-btn">
                                    <span>Eksplorasi</span>
                                    <i class="bi bi-arrow-right-short fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5 shadow-sm rounded-5 bg-light border border-dashed">
                    <p class="text-muted font-monospace">DATA_NOT_FOUND: Belum ada destinasi aktif.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<style>
/* --- Popular Destinations Section --- */
.popular-destinations {
    padding: 100px 8%;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
}

.container {
    max-width: 1280px;
    margin: 0 auto;
}

/* Header Styles */
.header-gallery {
    text-align: center;
    margin-bottom: 60px;
}

.section-title {
    font-size: 36px;
    font-weight: 800;
    color: #1e293b;
    line-height: 1.2;
    margin-bottom: 16px;
}

.text-blue {
    color: #3b82f6;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.title-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    background: #3b82f6;
    border-radius: 50%;
    margin-left: 8px;
    vertical-align: middle;
}

.section-sub {
    font-size: 16px;
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
}

.mt-4 {
    margin-top: 16px;
}

/* Grid Layout */
.desti-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
}

.position-relative {
    position: relative;
}

/* Admin Actions (Floating Buttons) */
.admin-actions {
    position: absolute;
    top: 16px;
    right: 16px;
    z-index: 10;
    display: flex;
    gap: 8px;
}

.admin-actions .btn {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: none;
    transition: all 0.3s;
}

.admin-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.admin-actions .btn-light:hover {
    background: #3b82f6;
    color: white;
}

.admin-actions .btn-danger:hover {
    background: #dc2626;
    transform: translateY(-2px);
}

/* Destination Card */
.desti-card {
    display: block;
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    text-decoration: none;
    background: #f1f5f9;
    aspect-ratio: 4 / 3;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.desti-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.2);
}

.desti-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.desti-card:hover img {
    transform: scale(1.08);
}

/* Overlay */
.desti-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.6) 50%, transparent 100%);
    display: flex;
    align-items: flex-end;
    padding: 28px;
    transition: all 0.4s;
}

.desti-card:hover .desti-overlay {
    background: linear-gradient(to top, rgba(59, 130, 246, 0.95) 0%, rgba(59, 130, 246, 0.7) 50%, transparent 100%);
}

.desti-info {
    color: white;
    transform: translateY(0);
    transition: transform 0.4s;
}

.desti-card:hover .desti-info {
    transform: translateY(-8px);
}

.desti-info h3 {
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 10px;
    line-height: 1.3;
}

.desti-info p {
    font-size: 14px;
    line-height: 1.6;
    opacity: 0.9;
    margin-bottom: 16px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Explore Button */
.explore-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(8px);
    border-radius: 40px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s;
}

.desti-card:hover .explore-btn {
    background: white;
    color: #3b82f6;
    gap: 12px;
}

.explore-btn i {
    font-size: 18px;
    transition: transform 0.3s;
}

.desti-card:hover .explore-btn i {
    transform: translateX(4px);
}

/* Empty State */
.col-12.text-center {
    grid-column: 1 / -1;
}

.bg-light {
    background-color: #f8fafc;
}

.border-dashed {
    border: 2px dashed #cbd5e1;
}

.rounded-5 {
    border-radius: 24px;
}

.py-5 {
    padding-top: 48px;
    padding-bottom: 48px;
}

.text-muted {
    color: #64748b;
}

.font-monospace {
    font-family: monospace;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .popular-destinations {
        padding: 80px 6%;
    }

    .section-title {
        font-size: 32px;
    }

    .desti-grid {
        gap: 25px;
    }
}

@media (max-width: 768px) {
    .popular-destinations {
        padding: 60px 5%;
    }

    .section-title {
        font-size: 28px;
    }

    .section-sub {
        font-size: 14px;
    }

    .desti-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .desti-info h3 {
        font-size: 18px;
    }

    .desti-info p {
        font-size: 13px;
    }

    .desti-overlay {
        padding: 20px;
    }

    .admin-actions {
        top: 10px;
        right: 10px;
    }

    .admin-actions .btn {
        width: 32px;
        height: 32px;
    }
}

@media (max-width: 480px) {
    .popular-destinations {
        padding: 40px 4%;
    }

    .section-title {
        font-size: 24px;
    }

    .desti-info h3 {
        font-size: 16px;
    }

    .desti-info p {
        font-size: 12px;
    }

    .explore-btn {
        padding: 6px 12px;
        font-size: 11px;
    }
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

[data-aos="fade-up"] {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

[data-aos="fade-up"].aos-animate {
    opacity: 1;
    transform: translateY(0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // AOS-like animation
    const animateElements = document.querySelectorAll('[data-aos="fade-up"]');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    animateElements.forEach(el => observer.observe(el));
});
</script>
