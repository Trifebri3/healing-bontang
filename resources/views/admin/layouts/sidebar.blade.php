<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/eco.png') }}" alt="Logo" style="width: 40px;">
        <span style="font-weight: 800; letter-spacing: 1px;">ECO ADMIN</span>
    </div>

    <ul class="nav-links">
        <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="{{ route('admin.hero.index') }}">Hero</a></li>
                <li><a href="{{ route('admin.about.index') }}">About</a></li>
                <li><a href="{{ route('admin.packages.index') }}">Paket Wisata</a></li>
                <li><a href="{{ route('admin.features.index') }}">Fitur & Layanan</a></li>
                <li><a href="{{ route('admin.posts.index') }}">Artikel</a></li>
                <li><a href="{{ route('admin.galleries.index') }}">Galeri</a></li>
                <li><a href="{{ route('admin.destinations.index') }}">Destinasi</a></li>
                <li><a href="{{ route('admin.promos.index') }}">Promosi</a></li>
                <li><a href="{{ route('admin.ads.index') }}">Iklan</a></li>
                <li><a href="{{ route('admin.clients.index') }}">Client</a></li>
        <li style="margin-top: 20px; font-size: 0.7rem; color: #475569; padding-left: 15px;">EXTERNAL</li>
        <li><a href="https://community.siyota.org" target="_blank">Yota Community</a></li>
        <li style="margin-top: auto;"><a href="/" style="color: #ef4444;">Logout</a></li>
    </ul>
</aside>
