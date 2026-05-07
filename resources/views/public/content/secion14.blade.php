<style>
    /* --- Modern Boat Section --- */
    .boat-section {
        padding: 120px 8%;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        overflow: hidden;
    }

    .container-custom {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* --- Layout Header --- */
    .boat-intro {
        margin-bottom: 60px;
        max-width: 600px;
    }

    .boat-intro h2 {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
        letter-spacing: -2px;
    }

    .boat-intro p {
        color: #64748b;
        font-size: 1.1rem;
        margin-top: 15px;
    }

    /* --- Main Content Grid --- */
    .boat-content-wrapper {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 60px;
        align-items: center;
    }

    /* --- Visual Side (16:9 Aspect Ratio) --- */
    .boat-visual {
        position: relative;
    }

    .image-frame {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 40px 80px rgba(15, 23, 42, 0.15);
        background: #e2e8f0;
        z-index: 2;
    }

    .image-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Diatur cover agar memenuhi bingkai 16:9 yang sudah pas */
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .boat-visual:hover img {
        transform: scale(1.05);
    }

    /* Aksen Dekoratif di Belakang Foto */
    .visual-accent {
        position: absolute;
        top: -20px;
        right: -20px;
        width: 100px;
        height: 100px;
        background: #3b82f6;
        border-radius: 20px;
        z-index: 1;
        opacity: 0.2;
    }

    /* --- Specs Side (Auto-Filling Grid) --- */
    .boat-specs-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .spec-group {
        display: flex;
        flex-wrap: wrap; /* Menyesuaikan ruang luang otomatis */
        gap: 15px;
    }

    .spec-card {
        flex: 1 1 calc(50% - 15px); /* Mengisi 2 kolom jika ada ruang, atau 1 kolom jika sempit */
        background: #ffffff;
        padding: 25px;
        border-radius: 24px;
        border: 1px solid #edf2f7;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .spec-card:hover {
        border-color: #3b82f6;
        box-shadow: 0 15px 30px rgba(59, 130, 246, 0.08);
        transform: translateY(-5px);
    }

    .spec-icon {
        width: 45px;
        height: 45px;
        background: #f0f7ff;
        color: #3b82f6;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .spec-info h4 {
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: #1e293b;
    }

    .spec-info p {
        margin: 5px 0 0;
        font-size: 0.85rem;
        color: #64748b;
        line-height: 1.4;
    }

    /* --- Responsive Fix --- */
    @media (max-width: 1024px) {
        .boat-content-wrapper {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        .boat-intro {
            text-align: center;
            margin: 0 auto 50px;
        }
    }

    @media (max-width: 640px) {
        .spec-card {
            flex: 1 1 100%; /* Menjadi full width di layar kecil */
        }
        .image-frame {
            border-radius: 24px;
        }
    }
</style>

<section class="boat-section" id="unit-kapal">
    <div class="container-custom">
        <div class="boat-intro" data-aos="fade-right">
            <span style="color: #3b82f6; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; font-size: 0.85rem; margin-bottom: 10px; display: block;">Our Primary Boat</span>
            <h2>Armada <span style="color: #3b82f6;">Healing</span></h2>
            <p>Satu-satunya armada yang dirancang khusus untuk kenyamanan dan keamanan eksplorasi bahari Anda di Bontang.</p>
        </div>

        <div class="boat-content-wrapper">
            <div class="boat-visual" data-aos="zoom-in">
                <div class="visual-accent"></div>
                <div class="image-frame">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Kapal Wisata Healing in Bontang">
                </div>
            </div>

            <div class="boat-specs-container">
                <div class="spec-group">
                    <div class="spec-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="spec-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <div class="spec-info">
                            <h4>Kapasitas</h4>
                            <p>Hingga 15 Orang penumpang nyaman.</p>
                        </div>
                    </div>

                    <div class="spec-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="spec-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </div>
                        <div class="spec-info">
                            <h4>Safety First</h4>
                            <p>Life jacket standar tersedia untuk dewasa & anak.</p>
                        </div>
                    </div>

                    <div class="spec-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="spec-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                        </div>
                        <div class="spec-info">
                            <h4>Sundeck</h4>
                            <p>Area dek atas luas untuk santai dan berfoto.</p>
                        </div>
                    </div>

                    <div class="spec-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="spec-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg>
                        </div>
                        <div class="spec-info">
                            <h4>Reliable</h4>
                            <p>Mesin terawat untuk perjalanan tanpa kendala.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
