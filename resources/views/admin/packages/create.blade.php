@extends('layouts.admin')

@section('admin_content')
<style>
    /* ============================================
       VARIABEL & RESET
    ============================================ */
    :root {
        --primary: #3b82f6;
        --primary-dark: #2563eb;
        --primary-light: #eff6ff;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --dark: #1f2937;
        --gray: #6b7280;
        --light-gray: #f3f4f6;
        --border: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --radius-md: 12px;
        --radius-sm: 8px;
        --transition: all 0.3s ease;
    }

    /* ============================================
       MAIN WRAPPER
    ============================================ */
    .admin-about-wrapper {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f5f7fa 0%, #f9fafb 100%);
        min-height: calc(100vh - 70px);
    }

    /* Header Section */
    .header-section {
        margin-bottom: 32px;
        animation: fadeInDown 0.6s ease;
    }

    .header-section .title {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .header-section .subtitle {
        color: var(--gray);
        font-size: 14px;
        margin: 0;
    }

    /* ============================================
       CUSTOM CARD
    ============================================ */
    .custom-card {
        background: white;
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: var(--transition);
        animation: fadeInUp 0.6s ease;
    }

    .custom-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl) !important;
    }

    .card-header-simple {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 16px 24px;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 0.5px;
    }

    .card-body-content {
        padding: 24px;
    }

    /* ============================================
       FORM ELEMENTS
    ============================================ */
    .form-floating-group {
        position: relative;
    }

    .custom-label {
        display: block;
        font-weight: 700;
        font-size: 13px;
        color: var(--dark);
        margin-bottom: 8px;
        letter-spacing: 0.3px;
        transition: var(--transition);
    }

    .custom-input {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        border: 2px solid var(--border);
        border-radius: var(--radius-sm);
        transition: var(--transition);
        background: white;
        color: var(--dark);
        outline: none;
    }

    .custom-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        transform: translateY(-1px);
    }

    .custom-input:hover:not(:focus) {
        border-color: var(--primary-dark);
        background: var(--primary-light);
    }

    /* Input dengan icon */
    .custom-input[type="number"] {
        -moz-appearance: textfield;
    }

    .custom-input[type="number"]::-webkit-inner-spin-button,
    .custom-input[type="number"]::-webkit-outer-spin-button {
        opacity: 0.5;
    }

    /* ============================================
       IMAGE UPLOAD & PREVIEW
    ============================================ */
    .image-preview-container {
        border: 2px dashed var(--border);
        border-radius: var(--radius-md);
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: var(--transition);
        background: var(--light-gray);
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .image-preview-container:hover {
        border-color: var(--primary);
        background: var(--primary-light);
        transform: scale(1.02);
    }

    .image-preview-container.drag-over {
        border-color: var(--success);
        background: #ecfdf5;
        transform: scale(1.05);
    }

    .img-preview {
        max-width: 100%;
        max-height: 250px;
        object-fit: cover;
        border-radius: var(--radius-sm);
        transition: var(--transition);
    }

    .img-preview:not(.d-none) {
        display: block;
        animation: zoomIn 0.4s ease;
    }

    .no-image {
        text-align: center;
        color: var(--gray);
    }

    .no-image .icon {
        font-size: 48px;
        display: block;
        margin-bottom: 12px;
        opacity: 0.6;
    }

    .no-image p {
        margin: 0;
        font-size: 13px;
    }

    .file-input {
        display: none;
    }

    .btn-outline-custom {
        display: inline-block;
        padding: 10px 20px;
        background: white;
        border: 2px solid var(--primary);
        color: var(--primary);
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
        margin-top: 12px;
    }

    .btn-outline-custom:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* ============================================
       ACTION BUTTONS
    ============================================ */
    .action-card {
        background: white;
        border-radius: var(--radius-md);
        padding: 20px;
        text-align: center;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        animation: fadeInUp 0.6s ease 0.2s both;
    }

    .action-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl);
    }

    .btn-save-primary {
        width: 100%;
        padding: 14px 24px;
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        position: relative;
        overflow: hidden;
    }

    .btn-save-primary::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-save-primary:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-save-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-save-primary:active {
        transform: translateY(0);
    }

    .btn-cancel {
        display: block;
        text-align: center;
        padding: 10px 20px;
        color: var(--gray);
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: var(--transition);
        border-radius: var(--radius-sm);
    }

    .btn-cancel:hover {
        color: var(--danger);
        background: #fef2f2;
        transform: translateX(5px);
    }

    /* ============================================
       LOADING STATE
    ============================================ */
    .btn-save-primary.loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .btn-save-primary.loading span {
        visibility: hidden;
    }

    .btn-save-primary.loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
    }

    /* ============================================
       TOAST NOTIFICATION
    ============================================ */
    .toast-notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: white;
        border-left: 4px solid var(--success);
        border-radius: var(--radius-sm);
        padding: 14px 20px;
        box-shadow: var(--shadow-xl);
        z-index: 1000;
        animation: slideInRight 0.3s ease;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 500;
        color: var(--dark);
    }

    .toast-notification.error {
        border-left-color: var(--danger);
    }

    .toast-notification.warning {
        border-left-color: var(--warning);
    }

    /* ============================================
       VALIDATION STYLES
    ============================================ */
    .custom-input.is-valid {
        border-color: var(--success);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2310b981' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
    }

    .custom-input.is-invalid {
        border-color: var(--danger);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23ef4444' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'%3E%3C/circle%3E%3Cline x1='12' y1='8' x2='12' y2='12'%3E%3C/line%3E%3Cline x1='12' y1='16' x2='12.01' y2='16'%3E%3C/line%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
    }

    .error-message {
        color: var(--danger);
        font-size: 11px;
        margin-top: 6px;
        display: block;
        animation: shake 0.3s ease;
    }

    /* ============================================
       RESPONSIVE DESIGN
    ============================================ */
    @media (max-width: 992px) {
        .admin-about-wrapper {
            padding: 16px 20px;
        }

        .header-section .title {
            font-size: 24px;
        }
    }

    @media (max-width: 768px) {
        .admin-about-wrapper {
            padding: 12px 16px;
        }

        .card-body-content {
            padding: 16px;
        }

        .btn-save-primary {
            padding: 12px 20px;
            font-size: 14px;
        }
    }

    /* ============================================
       ANIMATIONS
    ============================================ */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes zoomIn {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    /* Floating animation untuk icon */
    .no-image .icon {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* ============================================
       PRICE FORMATTING
    ============================================ */
    .price-preview {
        font-size: 12px;
        color: var(--gray);
        margin-top: 4px;
        padding-left: 4px;
    }

    .price-preview span {
        font-weight: 600;
        color: var(--primary);
    }

    /* Tooltip styling */
    .custom-label {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .info-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
        background: var(--gray);
        color: white;
        border-radius: 50%;
        font-size: 10px;
        cursor: help;
        transition: var(--transition);
    }

    .info-icon:hover {
        background: var(--primary);
        transform: scale(1.1);
    }

    /* Row styling */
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

    .col-md-6 {
        flex: 0 0 50%;
        max-width: 50%;
    }

    @media (max-width: 768px) {
        .col-lg-8, .col-lg-4, .col-md-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }

    /* d-none utility */
    .d-none {
        display: none !important;
    }

    /* Skeleton loading effect */
    .skeleton {
        background: linear-gradient(90deg, var(--light-gray) 25%, #e0e0e0 50%, var(--light-gray) 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Tambah Paket Wisata Baru</h2>
        <p class="subtitle">Buat penawaran paket perjalanan yang menarik bagi wisatawan.</p>
    </div>

    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Nama Paket Wisata</label>
                            <input type="text" name="name" class="custom-input" placeholder="Contoh: Explore Mangrove Bontang" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Durasi Perjalanan</label>
                                <input type="text" name="duration" class="custom-input" placeholder="Contoh: 2 Hari 1 Malam" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Promo Badge (Opsional)</label>
                                <input type="text" name="promo_badge" class="custom-input" placeholder="Contoh: Hemat 20% / Terpopuler">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Harga Coret (Lama)</label>
                                <input type="number" name="old_price" class="custom-input" placeholder="Rp 0">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Harga Sekarang (Current)</label>
                                <input type="number" name="current_price" class="custom-input" placeholder="Rp 0" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="custom-card shadow-sm">
                    <div class="card-header-simple">Thumbnail Paket</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container mb-3" id="drop-area">
                            <img src="" id="preview-img" class="img-preview d-none">
                            <div class="no-image" id="no-image">
                                <span class="icon">🖼️</span>
                                <p>Pilih foto paket</p>
                            </div>
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*" required>
                        <label for="image-input" class="btn-outline-custom">Unggah Gambar</label>
                    </div>
                </div>

                <div class="action-card mt-4">
                    <button type="submit" class="btn-save-primary">
                        <span>Terbitkan Paket</span> 🚀
                    </button>
                    <a href="{{ route('admin.packages.index') }}" class="btn-cancel mt-2">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    /* Pakai CSS yang sama dengan halaman About sebelumnya */
    /* Tambahan sedikit untuk tombol batal */
    .btn-cancel {
        display: block;
        text-align: center;
        padding: 12px;
        color: #718096;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-cancel:hover { color: #e53e3e; }
</style>

<script>
    document.getElementById('image-input').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('preview-img');
            const noImage = document.getElementById('no-image');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            noImage.classList.add('d-none');
        }
    };
</script>
@endsection
