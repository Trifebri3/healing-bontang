@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Edit Destinasi Populer</h2>
        <p class="subtitle">Perbarui informasi destinasi <strong>{{ $destination->name }}</strong>.</p>
    </div>

    <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <div class="form-group mb-4">
                            <label class="custom-label">Nama Destinasi <span class="required">*</span></label>
                            <input type="text" name="name" class="custom-input"
                                   value="{{ old('name', $destination->name) }}" required>
                            @error('name') <span class="error-message">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Deskripsi <span class="required">*</span></label>
                            <textarea name="description" class="custom-input" rows="4" required>{{ old('description', $destination->description) }}</textarea>
                            @error('description') <span class="error-message">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Urutan Tampilan</label>
                                <input type="number" name="order" class="custom-input"
                                       value="{{ old('order', $destination->order) }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Status</label>
                                <select name="is_active" class="custom-input">
                                    <option value="1" {{ old('is_active', $destination->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_active', $destination->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple">Gambar Destinasi</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container">
                            @if($destination->image)
                                <img src="{{ asset('storage/' . $destination->image) }}" id="preview-img" class="img-preview">
                                <div class="no-image d-none" id="no-image">
                                    <p>Ganti Gambar</p>
                                </div>
                            @else
                                <img src="" id="preview-img" class="img-preview d-none">
                                <div class="no-image" id="no-image">
                                    <p>Pilih Gambar</p>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*">
                        <label for="image-input" class="btn-outline-custom">Ganti Gambar</label>
                        <small class="helper-text">Kosongkan jika tidak ingin mengubah gambar.</small>
                        @error('image') <span class="error-message mt-2 d-block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="action-card">
                    <button type="submit" class="btn-save-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.destinations.index') }}" class="btn-cancel">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Gunakan style yang sama dengan create page */
</style>

<script>
document.getElementById('image-input').onchange = function(evt) {
    const [file] = this.files;
    if (file) {
        const preview = document.getElementById('preview-img');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        const noImage = document.getElementById('no-image');
        if(noImage) noImage.classList.add('d-none');
    }
};
</script>
@endsection
