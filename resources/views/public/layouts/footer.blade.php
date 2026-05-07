<style>
    /* --- Footer Styles --- */
    .main-footer {
        background-color: #0f172a; /* Navy pekat Luxury */
        color: #94a3b8;
        padding: 80px 8% 30px;
        font-family: 'Inter', sans-serif;
    }

    .container-footer {
        max-width: 1200px;
        margin: 0 auto;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1.5fr;
        gap: 40px;
        margin-bottom: 60px;
    }

    /* Brand Section */
    .footer-logo-container {
        margin-bottom: 20px;
    }

    .footer-main-logo {
        height: 60px;
        width: auto;
        object-fit: contain;
    }

    .footer-logo {
        color: white;
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .text-blue-light { color: #3b82f6; }

    .footer-tagline {
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    /* Social Links */
    .social-links { display: flex; gap: 15px; }
    .social-item {
        color: white;
        background: rgba(255,255,255,0.05);
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .social-item:hover {
        background: #3b82f6;
        transform: translateY(-3px);
    }

    /* Titles & Lists */
    .footer-title {
        color: white;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 25px;
    }

    .footer-links ul { list-style: none; padding: 0; }
    .footer-links ul li { margin-bottom: 12px; }
    .footer-links ul li a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .footer-links ul li a:hover {
        color: #3b82f6;
        padding-left: 5px;
    }

    .footer-contact p {
        font-size: 14px;
        margin-bottom: 10px;
    }

    /* Ecosystem Section (NGO) */
    .eco-label {
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.2em;
        color: #f8fafc;
        margin-bottom: 15px;
    }

    .eco-card-group { text-decoration: none; display: block; }
    .eco-card {
        padding: 20px;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 16px;
        transition: all 0.4s ease;
    }
    .eco-card-group:hover .eco-card {
        background: rgba(255,255,255,0.07);
        border-color: rgba(59, 130, 246, 0.3);
        transform: translateY(-2px);
    }

    .eco-powered {
        font-size: 8px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.2em;
        color: #64748b;
        margin-bottom: 12px;
    }

    .eco-logo-flex {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .eco-img {
        height: 18px;
        filter: brightness(0) invert(1);
        opacity: 0.8;
    }

    .eco-divider {
        height: 16px;
        width: 1px;
        background: #334155;
    }

    .eco-desc {
        font-size: 10px;
        line-height: 1.6;
        color: #94a3b8;
    }

    /* Bottom Section */
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.05);
        padding-top: 30px;
        text-align: center;
        font-size: 13px;
    }

    /* --- Responsive Queries --- */
    @media (max-width: 1024px) {
        .footer-grid { grid-template-columns: 1fr 1fr; }
        .main-footer { padding: 60px 5% 30px; }
    }

    @media (max-width: 640px) {
        .footer-grid {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 50px;
        }
        .social-links { justify-content: center; }
        .eco-logo-flex { justify-content: center; }
        .footer-main-logo { height: 50px; }
    }
</style>

<footer class="main-footer">
    <div class="container-footer">
        <div class="footer-grid">
            <!-- Brand Section -->
            <div class="footer-brand" data-aos="fade-up">
                <div class="footer-logo-container">
                    <img src="{{ asset('images/logo.png') }}" alt="Healing in Bontang Logo" class="footer-main-logo">
                </div>
                <h2 class="footer-logo">Healing in <span class="text-blue-light">Bontang</span></h2>
                <p class="footer-tagline">Menyediakan pengalaman wisata bahari terbaik dan tak terlupakan di Kota Bontang.</p>

                <div class="social-links">
                    <a href="#" class="social-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="#" class="social-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Navigation Section -->
            <div class="footer-links" data-aos="fade-up" data-aos-delay="100">
                <h4 class="footer-title">Navigasi</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#paket">Paket Wisata</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </div>

            <!-- Contact Section -->
            <div class="footer-contact" data-aos="fade-up" data-aos-delay="200">
                <h4 class="footer-title">Kontak Kami</h4>
                <p>Kota Bontang, Kalimantan Timur</p>
                <p>WhatsApp: +62 812-xxxx-xxxx</p>
                <p>Email: hello@healinginbontang.com</p>
            </div>

            <!-- Ecosystem Section (NGO Yota) -->
            <div class="footer-ecosystem" data-aos="fade-up" data-aos-delay="300">
                <h4 class="eco-label">Ecosystem</h4>
                <a href="https://community.siyota.org" target="_blank" class="eco-card-group">
                    <div class="eco-card">
                        <p class="eco-powered">Powered by</p>
                        <div class="eco-logo-flex">
                            <img src="https://democs2.pemudapeloporkabbandung.org/images/csyota.png" alt="The Community Space" class="eco-img">
                            <div class="eco-divider"></div>
                            <img src="https://siyota.org/image/logo.png" alt="Siyota Logo" class="eco-img">
                        </div>
                        <p class="eco-desc">
                            Inisiatif sosial <strong>Yayasan Yota Wujudkan Asa</strong> dalam bidang teknologi & kearifan lokal.
                        </p>
                    </div>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Healing in Bontang. All rights reserved.</p>
        </div>
    </div>
</footer>
