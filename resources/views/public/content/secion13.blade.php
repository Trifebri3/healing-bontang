<style>
    /* --- CTA Closing Section --- */
    .cta-closing {
        padding: 100px 8%;
        background-color: #ffffff;
    }

    .cta-card {
        position: relative;
        background: linear-gradient(135deg, #1a4f8b 0%, #3b82f6 100%);
        border-radius: 40px;
        padding: 80px 50px;
        text-align: center;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(26, 79, 139, 0.25);
    }

    /* Dekorasi Lingkaran */
    .cta-circle-1, .cta-circle-2 {
        position: absolute;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        pointer-events: none;
    }

    .cta-circle-1 {
        width: 300px;
        height: 300px;
        top: -100px;
        left: -100px;
    }

    .cta-circle-2 {
        width: 200px;
        height: 200px;
        bottom: -50px;
        right: -50px;
    }

    .cta-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
        margin: 0 auto;
    }

    .cta-headline {
        font-size: 3rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .cta-subtext {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.8;
        margin-bottom: 45px;
    }

    /* WhatsApp Button Luxury Style */
    .btn-whatsapp {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: #ffffff;
        color: #1a4f8b;
        padding: 20px 40px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 800;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .wa-icon {
        transition: transform 0.3s ease;
    }

    .btn-whatsapp:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        background: #f8fafc;
        color: #3b82f6;
    }

    .btn-whatsapp:hover .wa-icon {
        transform: rotate(15deg) scale(1.2);
    }

    /* Responsif */
    @media (max-width: 768px) {
        .cta-closing { padding: 60px 5%; }
        .cta-card { padding: 60px 30px; border-radius: 30px; }
        .cta-headline { font-size: 2.2rem; }
        .cta-subtext { font-size: 1rem; }
        .btn-whatsapp { padding: 16px 30px; font-size: 1rem; width: 100%; justify-content: center; }
    }
</style>
<section class="cta-closing">
    <div class="container">
        <div class="cta-card" data-aos="zoom-in">
            <!-- Decorative Elements -->
            <div class="cta-circle-1"></div>
            <div class="cta-circle-2"></div>

            <div class="cta-content">
                <h2 class="cta-headline">Siap Liburan Sekarang?</h2>
                <p class="cta-subtext">
                    Amankan slot perjalanan Kakak dan temukan kedamaian di setiap sudut keindahan Bontang. Tim kami siap membantu merencanakan healing terbaik Kakak.
                </p>

                <div class="cta-btns">
                    <!-- Ganti nomor HP di bawah sesuai kebutuhan -->
                    <a href="https://wa.me/6281252118668" class="btn-whatsapp" target="_blank">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="wa-icon">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path>
                        </svg>
                        Pesan Sekarang / Chat Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
