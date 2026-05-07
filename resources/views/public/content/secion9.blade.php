<style>
    /* --- Testimonial Section --- */
    .testimonial-section {
        padding: 100px 8%;
        background-color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    /* Dekorasi Background agar terlihat 'Expensive' */
    .testimonial-section::before {
        content: 'Testimonials';
        position: absolute;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 8rem;
        font-weight: 900;
        color: #f8fafc;
        z-index: 0;
        white-space: nowrap;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .testimonial-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 15px;
    }

    .text-blue { color: #3b82f6; }

    .section-sub {
        color: #64748b;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Grid Layout */
    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }

    /* Card Styling */
    .testi-card {
        background: #ffffff;
        padding: 40px;
        border-radius: 24px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .testi-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        border-color: #dbeafe;
    }

    .rating-stars {
        display: flex;
        gap: 4px;
        margin-bottom: 20px;
    }

    .testi-text {
        font-size: 1.05rem;
        line-height: 1.8;
        color: #334155;
        font-style: italic;
        margin-bottom: 30px;
        position: relative;
    }

    /* Quote Icon */
    .testi-text::before {
        content: '“';
        position: absolute;
        top: -20px;
        left: -10px;
        font-size: 4rem;
        color: #e2e8f0;
        font-family: serif;
        z-index: -1;
    }

    /* User Profile */
    .testi-user {
        display: flex;
        align-items: center;
        gap: 15px;
        border-top: 1px solid #f1f5f9;
        padding-top: 20px;
    }

    .testi-user img {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #f8fafc;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .user-info h4 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .user-info span {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .section-title { font-size: 2rem; }
        .testimonial-section::before { font-size: 4rem; }
    }
    /* --- Modal Styling --- */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(5px);
    z-index: 999;
}

.modal-card {
    background: #ffffff;
    width: 90%;
    max-width: 500px;
    margin: 50px auto;
    padding: 35px;
    border-radius: 30px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    position: relative;
    animation: modalFadeIn 0.3s ease-out;
}

@keyframes modalFadeIn {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.modal-header h3 {
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
}

#closeModal {
    background: none;
    border: none;
    font-size: 2rem;
    color: #64748b;
    cursor: pointer;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 0.9rem;
    font-weight: 700;
    color: #334155;
    margin-bottom: 8px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.95rem;
    transition: all 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.btn-submit {
    width: 100%;
    padding: 15px;
    background: #1a4f8b;
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-submit:hover {
    background: #3b82f6;
}
</style>
@php
    // Deklarasi langsung dari model (opsional, sebaiknya via controller)
    $testimonials = \App\Models\Testimonial::where('is_active', true)->latest()->get();
@endphp

<section class="testimonial-section">
    <div class="container">
        <div class="testimonial-header" data-aos="fade-up">
            <h2 class="section-title">Apa Kata <span class="text-blue">Mereka?</span></h2>
            <p class="section-sub">Cerita jujur dari mereka yang telah menemukan kedamaian bersama Healing In Bontang.</p>
        </div>

        <div class="testimonial-grid">
            @foreach($testimonials as $testi)
            <div class="testi-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="testi-content">
                    <div class="rating-stars">
                        @for ($i = 0; $i < $testi->rating; $i++)
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#f1c40f"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        @endfor
                    </div>
                    <p class="testi-text">"{{ $testi->message }}"</p>
                </div>
                <div class="testi-user">
                    <img src="{{ $testi->photo ? asset('storage/' . $testi->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($testi->name) }}" alt="{{ $testi->name }}">
                    <div class="user-info">
                        <h4>{{ $testi->name }}</h4>
                        <span>{{ $testi->location }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Tombol Trigger -->
<div class="text-center mt-5" data-aos="fade-up">
    <button type="button" class="btn-promo-main" id="openModal">
        Bagikan Cerita Anda
    </button>
</div>

<!-- Modal Background -->
<div id="testiModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Kirim Testimoni</h3>
            <button id="closeModal">&times;</button>
        </div>

        <form action="{{ route('testimonial.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="form-group">
                <label>Asal / Kategori</label>
                <input type="text" name="location" placeholder="Contoh: Jakarta / Solo Traveler" required>
            </div>

            <div class="form-group">
                <label>Rating Pengalaman</label>
                <select name="rating" required>
                    <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                    <option value="4">⭐⭐⭐⭐ (Puas)</option>
                    <option value="3">⭐⭐⭐ (Cukup)</option>
                    <option value="2">⭐⭐ (Kurang)</option>
                    <option value="1">⭐ (Kecewa)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Cerita Pengalaman</label>
                <textarea name="message" rows="4" placeholder="Ceritakan pengalaman menarik Anda bersama kami..." required></textarea>
            </div>

            <div class="form-group">
                <label>Foto Anda (Opsional)</label>
                <div class="file-input-wrapper">
                    <input type="file" name="photo" accept="image/*">
                    <small>Format: JPG, PNG (Maks 2MB)</small>
                </div>
            </div>

            <button type="submit" class="btn-submit">Kirim Testimoni</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const modal = document.getElementById('testiModal');
    const openBtn = document.getElementById('openModal');
    const closeBtn = document.getElementById('closeModal');

    // Buka Modal
    openBtn.onclick = () => modal.style.display = 'block';

    // Tutup Modal
    closeBtn.onclick = () => modal.style.display = 'none';

    // Tutup jika klik di luar area modal
    window.onclick = (event) => {
        if (event.target == modal) modal.style.display = 'none';
    }

    // Tampilkan Alert Sukses (Jika ada session dari Controller)
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonColor: '#1a4f8b',
            borderRadius: '20px'
        });
    @endif
</script>
