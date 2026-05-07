@extends('public.layouts.app')

@section('content')
<section class="article-section">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('posts.index') }}">Artikel</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($post->title, 50) }}</li>
            </ol>
        </nav>

        <!-- Article Header -->
        <article class="article-container">
            <header class="article-header">
                <div class="article-category-badge">{{ $post->category }}</div>
                <h1 class="article-title-detail">{{ $post->title }}</h1>
                <div class="article-meta-detail">
                    <div class="meta-item">
                        <span class="meta-icon date-icon"></span>
                        <span>{{ $post->published_at->format('l, d F Y') }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-icon time-icon"></span>
                        <span>{{ $post->read_time }} menit baca</span>
                    </div>
                    @if($post->meta_json && isset($post->meta_json['author']))
                    <div class="meta-item">
                        <span class="meta-icon author-icon"></span>
                        <span>{{ $post->meta_json['author'] }}</span>
                    </div>
                    @endif
                </div>
            </header>

            <!-- Featured Image -->
            <div class="article-featured-image">
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
            </div>

            <!-- Article Content -->
            <div class="article-body">
                <div class="article-excerpt-detail">
                    {{ $post->excerpt }}
                </div>
                <div class="article-full-content">
                    {!! nl2br(e($post->content)) !!}
                </div>
            </div>

            <!-- Article Footer - Tags -->
            @if($post->meta_json && isset($post->meta_json['tags']))
            <div class="article-tags">
                <span class="tags-label">Tags:</span>
                <div class="tags-list">
                    @foreach($post->meta_json['tags'] as $tag)
                    <a href="{{ route('posts.index', ['search' => $tag]) }}" class="tag-item">{{ $tag }}</a>
                    @endforeach
                </div>
            </div>
            @endif
        </article>

        <!-- Related Articles -->
        @if($relatedPosts->count() > 0)
        <section class="related-articles">
            <h2 class="related-title">Artikel Terkait</h2>
            <div class="related-grid">
                @foreach($relatedPosts as $related)
                <div class="related-card">
                    <a href="{{ route('posts.show', $related->slug) }}" class="related-link">
                        <div class="related-image">
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}">
                        </div>
                        <div class="related-content">
                            <h3 class="related-post-title">{{ Str::limit($related->title, 50) }}</h3>
                            <p class="related-excerpt">{{ Str::limit($related->excerpt, 80) }}</p>
                            <span class="related-read-more">Baca Artikel</span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Back Button -->
        <div class="back-button-wrapper">
            <a href="{{ route('posts.index') }}" class="back-button">Kembali ke Daftar Artikel</a>
        </div>
    </div>
</section>

<style>
/* ============================================
   VARIABLES
============================================ */
:root {
    --primary: #3b82f6;
    --primary-dark: #2563eb;
    --primary-light: #eff6ff;
    --gray-dark: #1e293b;
    --gray: #64748b;
    --gray-light: #94a3b8;
    --border: #e2e8f0;
    --light: #f8fafc;
    --white: #ffffff;
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --radius: 12px;
    --radius-lg: 16px;
    --transition: all 0.3s ease;
}

/* ============================================
   SECTION STYLES
============================================ */
.article-section {
    padding: 60px 0;
    background: linear-gradient(135deg, var(--light) 0%, var(--white) 100%);
    min-height: calc(100vh - 200px);
}

.container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================
   BREADCRUMB
============================================ */
.breadcrumb-nav {
    margin-bottom: 32px;
}

.breadcrumb {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    list-style: none;
    padding: 0;
}

.breadcrumb-item {
    font-size: 14px;
}

.breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: var(--gray);
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "/";
    margin-right: 8px;
    color: var(--gray-light);
}

/* ============================================
   ARTICLE CONTAINER
============================================ */
.article-container {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    margin-bottom: 48px;
}

.article-header {
    padding: 40px 48px 24px;
    text-align: center;
}

.article-category-badge {
    display: inline-block;
    background: var(--primary-light);
    color: var(--primary);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
}

.article-title-detail {
    font-size: 32px;
    font-weight: 800;
    color: var(--gray-dark);
    line-height: 1.3;
    margin-bottom: 20px;
}

.article-meta-detail {
    display: flex;
    justify-content: center;
    gap: 24px;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: var(--gray);
}

.meta-icon {
    width: 18px;
    height: 18px;
    display: inline-block;
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
}

.date-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'%3E%3C/rect%3E%3Cline x1='16' y1='2' x2='16' y2='6'%3E%3C/line%3E%3Cline x1='8' y1='2' x2='8' y2='6'%3E%3C/line%3E%3Cline x1='3' y1='10' x2='21' y2='10'%3E%3C/line%3E%3C/svg%3E");
}

.time-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Ccircle cx='12' cy='12' r='10'%3E%3C/circle%3E%3Cpolyline points='12 6 12 12 16 14'%3E%3C/polyline%3E%3C/svg%3E");
}

.author-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath d='M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2'%3E%3C/path%3E%3Ccircle cx='12' cy='7' r='4'%3E%3C/circle%3E%3C/svg%3E");
}

/* Featured Image */
.article-featured-image {
    margin: 0 48px;
    border-radius: var(--radius);
    overflow: hidden;
}

.article-featured-image img {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
}

/* Article Body */
.article-body {
    padding: 40px 48px;
}

.article-excerpt-detail {
    font-size: 18px;
    line-height: 1.6;
    color: var(--gray);
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid var(--border);
    font-style: italic;
}

.article-full-content {
    font-size: 16px;
    line-height: 1.8;
    color: var(--gray-dark);
}

.article-full-content p {
    margin-bottom: 20px;
}

/* Article Tags */
.article-tags {
    padding: 24px 48px 40px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.tags-label {
    font-weight: 700;
    color: var(--gray-dark);
    font-size: 14px;
}

.tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tag-item {
    display: inline-block;
    background: var(--light);
    color: var(--primary);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    text-decoration: none;
    transition: var(--transition);
}

.tag-item:hover {
    background: var(--primary);
    color: var(--white);
}

/* ============================================
   RELATED ARTICLES
============================================ */
.related-articles {
    margin-bottom: 48px;
}

.related-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 24px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--primary);
    display: inline-block;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 24px;
}

.related-card {
    background: var(--white);
    border-radius: var(--radius);
    overflow: hidden;
    transition: var(--transition);
    box-shadow: var(--shadow);
}

.related-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

.related-link {
    text-decoration: none;
    display: block;
}

.related-image {
    height: 160px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-card:hover .related-image img {
    transform: scale(1.05);
}

.related-content {
    padding: 16px;
}

.related-post-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 8px;
    line-height: 1.4;
}

.related-excerpt {
    font-size: 13px;
    color: var(--gray);
    line-height: 1.5;
    margin-bottom: 12px;
}

.related-read-more {
    font-size: 12px;
    font-weight: 600;
    color: var(--primary);
}

/* ============================================
   BACK BUTTON
============================================ */
.back-button-wrapper {
    text-align: center;
    margin-top: 20px;
}

.back-button {
    display: inline-block;
    padding: 12px 24px;
    background: var(--white);
    border: 2px solid var(--primary);
    color: var(--primary);
    text-decoration: none;
    border-radius: var(--radius);
    font-weight: 600;
    transition: var(--transition);
}

.back-button:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* ============================================
   RESPONSIVE DESIGN
============================================ */
@media (max-width: 768px) {
    .article-section {
        padding: 40px 0;
    }

    .article-header {
        padding: 24px 20px;
    }

    .article-title-detail {
        font-size: 24px;
    }

    .article-meta-detail {
        gap: 16px;
    }

    .meta-item {
        font-size: 12px;
    }

    .article-featured-image {
        margin: 0 20px;
    }

    .article-body {
        padding: 24px 20px;
    }

    .article-excerpt-detail {
        font-size: 16px;
    }

    .article-full-content {
        font-size: 14px;
    }

    .article-tags {
        padding: 20px 20px 32px;
    }

    .related-grid {
        grid-template-columns: 1fr;
    }

    .related-title {
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 16px;
    }

    .article-title-detail {
        font-size: 20px;
    }

    .article-meta-detail {
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .article-featured-image {
        margin: 0 16px;
    }

    .article-body {
        padding: 20px 16px;
    }
}
</style>
@endsection
