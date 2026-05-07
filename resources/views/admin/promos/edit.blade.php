@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Edit Promo</h2>
        <p class="subtitle">Perbarui informasi promo <strong>{{ $promo->title }}</strong>.</p>
    </div>

    <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST" id="promoForm">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-6">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple">Informasi Promo</div>
                    <div class="card-body-content">
                        <div class="form-group mb-4">
                            <label class="custom-label">Label Promo</label>
                            <input type="text" name="label" class="custom-input"
                                   value="{{ old('label', $promo->label) }}" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Judul Promo</label>
                            <input type="text" name="title" class="custom-input"
                                   value="{{ old('title', $promo->title) }}" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Deskripsi</label>
                            <textarea name="description" class="custom-input" rows="4" required>{{ old('description', $promo->description) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Tanggal Berakhir</label>
                                <input type="datetime-local" name="end_date" class="custom-input"
                                       value="{{ old('end_date', $promo->end_date->format('Y-m-d\TH:i')) }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Link WhatsApp</label>
                                <input type="url" name="wa_link" class="custom-input"
                                       value="{{ old('wa_link', $promo->wa_link) }}" required>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Status</label>
                            <select name="is_active" class="custom-input">
                                <option value="1" {{ old('is_active', $promo->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active', $promo->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple d-flex justify-content-between align-items-center">
                        <span>Item Tiket Promo</span>
                        <button type="button" class="btn-add-item" id="addItemBtn">+ Tambah Tiket</button>
                    </div>
                    <div class="card-body-content">
                        <div id="itemsContainer">
                            @foreach($promo->items as $index => $item)
                                @include('admin.promos.partials.item-form', ['index' => $index, 'item' => $item])
                            @endforeach
                        </div>
                        @if($promo->items->count() == 0)
                            <div class="empty-items" id="emptyItemsMessage">
                                <p>Belum ada tiket. Klik "Tambah Tiket" untuk menambahkan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="action-card">
            <button type="submit" class="btn-save-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.promos.index') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

<style>
/* Gunakan style yang sama dengan create page */
</style>

<script>
let itemIndex = {{ $promo->items->count() }};

document.getElementById('addItemBtn').addEventListener('click', function() {
    const container = document.getElementById('itemsContainer');
    const emptyMessage = document.getElementById('emptyItemsMessage');
    if (emptyMessage) emptyMessage.remove();

    const itemHtml = `
        <div class="item-card" data-index="${itemIndex}">
            <div class="item-header">
                <span class="item-title">Tiket #${itemIndex + 1}</span>
                <button type="button" class="btn-remove-item" onclick="removeItem(this)">Hapus</button>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Kategori</label>
                    <input type="text" name="items[${itemIndex}][category]" class="custom-input" placeholder="Snorkeling Island Tour" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Tipe</label>
                    <select name="items[${itemIndex}][type]" class="custom-input" required>
                        <option value="main">Main (Utama)</option>
                        <option value="child">Child (Anak)</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Harga Lama</label>
                    <input type="number" name="items[${itemIndex}][old_price]" class="custom-input" placeholder="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Harga Baru</label>
                    <input type="number" name="items[${itemIndex}][new_price]" class="custom-input" placeholder="0" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Badge Text</label>
                    <input type="text" name="items[${itemIndex}][badge_text]" class="custom-input" placeholder="Spesial Anak">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="custom-label">Diskon Label</label>
                    <input type="text" name="items[${itemIndex}][discount_label]" class="custom-input" placeholder="Save 50%">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="custom-label">Deskripsi Singkat</label>
                <textarea name="items[${itemIndex}][short_desc]" class="custom-input" rows="2" placeholder="Deskripsi kecil di bawah badge"></textarea>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', itemHtml);
    itemIndex++;
});

function removeItem(button) {
    button.closest('.item-card').remove();
    if (document.querySelectorAll('.item-card').length === 0) {
        const container = document.getElementById('itemsContainer');
        container.innerHTML = '<div class="empty-items" id="emptyItemsMessage"><p>Belum ada tiket. Klik "Tambah Tiket" untuk menambahkan.</p></div>';
    }
}
</script>
@endsection
