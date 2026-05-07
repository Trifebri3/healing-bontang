@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Edit Paket Wisata</h2>
        <p class="subtitle">Perbarui informasi, harga, atau foto paket <strong>{{ $package->name }}</strong>.</p>
    </div>

    <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <!-- Nama Paket -->
                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Nama Paket Wisata</label>
                            <input type="text" name="name" class="custom-input"
                                   value="{{ old('name', $package->name) }}" placeholder="Contoh: Explore Mangrove Bontang" required>
                        </div>

                        <div class="row">
                            <!-- Durasi -->
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Durasi Perjalanan</label>
                                <input type="text" name="duration" class="custom-input"
                                       value="{{ old('duration', $package->duration) }}" placeholder="Contoh: 2 Hari 1 Malam" required>
                            </div>
                            <!-- Promo Badge -->
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Promo Badge (Opsional)</label>
                                <input type="text" name="promo_badge" class="custom-input"
                                       value="{{ old('promo_badge', $package->promo_badge) }}" placeholder="Contoh: Hemat 20%">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Harga Lama -->
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Harga Coret (Lama)</label>
                                <input type="number" name="old_price" class="custom-input"
                                       value="{{ old('old_price', $package->old_price) }}" placeholder="Rp 0">
                            </div>
                            <!-- Harga Sekarang -->
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Harga Sekarang (Current)</label>
                                <input type="number" name="current_price" class="custom-input"
                                       value="{{ old('current_price', $package->current_price) }}" placeholder="Rp 0" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Edit: Image & Action -->
            <div class="col-lg-4">
                <div class="custom-card shadow-sm">
                    <div class="card-header-simple">Thumbnail Paket</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container mb-3">
                            <!-- Preview Image -->
                            @if($package->image)
                                <img src="{{ asset('storage/' . $package->image) }}" id="preview-img" class="img-preview">
                                <div class="no-image d-none" id="no-image">
                                    <span class="icon">🖼️</span>
                                    <p>Ganti foto paket</p>
                                </div>
                            @else
                                <img src="" id="preview-img" class="img-preview d-none">
                                <div class="no-image" id="no-image">
                                    <span class="icon">🖼️</span>
                                    <p>Pilih foto paket</p>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*">
                        <label for="image-input" class="btn-outline-custom">Ganti Gambar</label>
                        <small class="text-muted d-block mt-2">Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>
                </div>

                <div class="action-card mt-4">
                    <button type="submit" class="btn-save-primary">
                        <span>Simpan Perubahan</span> ✅
                    </button>
                    <a href="{{ route('admin.packages.index') }}" class="btn-cancel mt-2">Batal & Kembali</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    /* ============================================
       ROOT VARIABLES & RESET
    ============================================ */
    :root {
        --primary: #3b82f6;
        --primary-dark: #2563eb;
        --primary-light: #eff6ff;
        --success: #10b981;
        --success-dark: #059669;
        --danger: #ef4444;
        --danger-dark: #dc2626;
        --warning: #f59e0b;
        --dark: #1f2937;
        --gray: #6b7280;
        --gray-light: #9ca3af;
        --light-gray: #f3f4f6;
        --border: #e5e7eb;
        --white: #ffffff;
        --shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ============================================
       MAIN CONTAINER
    ============================================ */
    .admin-about-wrapper {
        padding: 28px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        min-height: calc(100vh - 70px);
    }

    /* Header Section dengan Animasi */
    .header-section {
        margin-bottom: 32px;
        animation: slideInDown 0.5s ease;
    }

    .header-section .title {
        font-size: 32px;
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

    .header-section .subtitle strong {
        color: var(--primary);
        font-weight: 700;
    }

    /* ============================================
       CUSTOM CARDS
    ============================================ */
    .custom-card {
        background: var(--white);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: var(--transition);
        animation: fadeInUp 0.5s ease;
        position: relative;
    }

    .custom-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl) !important;
    }

    .card-header-simple {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: var(--white);
        padding: 16px 24px;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }

    .card-header-simple::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .card-header-simple:hover::before {
        left: 100%;
    }

    .card-body-content {
        padding: 28px;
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

    .custom-label .required {
        color: var(--danger);
        margin-left: 4px;
    }

    .custom-input {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        border: 2px solid var(--border);
        border-radius: var(--radius-sm);
        transition: var(--transition);
        background: var(--white);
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

    /* Number Input Styling */
    .custom-input[type="number"] {
        -moz-appearance: textfield;
    }

    .custom-input[type="number"]::-webkit-inner-spin-button,
    .custom-input[type="number"]::-webkit-outer-spin-button {
        opacity: 0.5;
        cursor: pointer;
    }

    /* Input dengan icon currency */
    .price-input-wrapper {
        position: relative;
    }

    .price-input-wrapper::before {
        content: 'Rp';
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-weight: 600;
        font-size: 13px;
        pointer-events: none;
    }

    .price-input-wrapper .custom-input {
        padding-left: 36px;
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
        min-height: 220px;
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
        font-size: 52px;
        display: block;
        margin-bottom: 12px;
        opacity: 0.6;
        animation: float 3s ease-in-out infinite;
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
        padding: 10px 24px;
        background: var(--white);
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
        color: var(--white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .text-muted {
        color: var(--gray-light);
        font-size: 11px;
        margin-top: 8px;
    }

    /* ============================================
       ACTION BUTTONS
    ============================================ */
    .action-card {
        background: var(--white);
        border-radius: var(--radius-md);
        padding: 24px;
        text-align: center;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        animation: fadeInUp 0.5s ease 0.2s both;
    }

    .action-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
    }

    .btn-save-primary {
        width: 100%;
        padding: 14px 24px;
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: var(--white);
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
        border: 2px solid var(--white);
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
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
       VALIDATION & ERROR STATES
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
       TOAST NOTIFICATION
    ============================================ */
    .toast-notification {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: var(--white);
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
        max-width: 350px;
    }

    .toast-notification.error {
        border-left-color: var(--danger);
    }

    .toast-notification.warning {
        border-left-color: var(--warning);
    }

    .toast-notification.success {
        border-left-color: var(--success);
    }

    /* ============================================
       CONFIRMATION MODAL
    ============================================ */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    .confirmation-modal {
        background: var(--white);
        border-radius: var(--radius-lg);
        max-width: 400px;
        width: 90%;
        padding: 24px;
        text-align: center;
        animation: zoomIn 0.3s ease;
    }

    .confirmation-modal h3 {
        margin: 0 0 8px 0;
        color: var(--dark);
    }

    .confirmation-modal p {
        color: var(--gray);
        margin-bottom: 24px;
    }

    .modal-buttons {
        display: flex;
        gap: 12px;
        justify-content: center;
    }

    .modal-btn {
        padding: 10px 20px;
        border: none;
        border-radius: var(--radius-sm);
        cursor: pointer;
        font-weight: 600;
        transition: var(--transition);
    }

    .modal-btn-confirm {
        background: var(--danger);
        color: white;
    }

    .modal-btn-confirm:hover {
        background: var(--danger-dark);
        transform: translateY(-2px);
    }

    .modal-btn-cancel {
        background: var(--light-gray);
        color: var(--dark);
    }

    .modal-btn-cancel:hover {
        background: var(--border);
        transform: translateY(-2px);
    }

    /* ============================================
       RESPONSIVE DESIGN
    ============================================ */
    @media (max-width: 992px) {
        .admin-about-wrapper {
            padding: 20px 24px;
        }

        .header-section .title {
            font-size: 28px;
        }
    }

    @media (max-width: 768px) {
        .admin-about-wrapper {
            padding: 16px 20px;
        }

        .card-body-content {
            padding: 20px;
        }

        .btn-save-primary {
            padding: 12px 20px;
            font-size: 14px;
        }
    }

    /* ============================================
       GRID SYSTEM
    ============================================ */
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

    /* ============================================
       UTILITY CLASSES
    ============================================ */
    .d-none {
        display: none !important;
    }

    .d-block {
        display: block !important;
    }

    .mt-2 {
        margin-top: 8px;
    }

    .mt-4 {
        margin-top: 16px;
    }

    .mb-2 {
        margin-bottom: 8px;
    }

    .mb-3 {
        margin-bottom: 12px;
    }

    .mb-4 {
        margin-bottom: 16px;
    }

    .text-center {
        text-align: center;
    }

    .shadow-sm {
        box-shadow: var(--shadow-sm);
    }

    /* ============================================
       ANIMATIONS
    ============================================ */
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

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

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    /* Loading skeleton animation */
    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }

    /* Tooltip styling */
    [data-tooltip] {
        position: relative;
        cursor: help;
    }

    [data-tooltip]:before {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        padding: 6px 12px;
        background: var(--dark);
        color: white;
        font-size: 11px;
        border-radius: 6px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
        z-index: 100;
    }

    [data-tooltip]:hover:before {
        opacity: 1;
    }

    /* Scroll animation */
    .scroll-reveal {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s ease;
    }

    .scroll-reveal.revealed {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<script>
    // Script preview gambar sederhana
    document.getElementById('image-input').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('preview-img');
            const noImage = document.getElementById('no-image');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            if(noImage) noImage.classList.add('d-none');
        }
    };
</script>
@endsection
