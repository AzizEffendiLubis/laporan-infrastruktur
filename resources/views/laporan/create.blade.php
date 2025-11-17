@extends('layouts.app')

@section('title', 'Buat Laporan')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h2><i class="bi bi-file-earmark-plus"></i> Buat Laporan Baru</h2>
            <p class="text-muted mb-0">Laporkan masalah infrastruktur di lingkungan Anda</p>
        </div>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-10 offset-md-1 col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-card-heading"></i> Judul Laporan *</label>
                        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                               placeholder="Contoh: Jalan Berlubang di Depan Gang" value="{{ old('judul') }}" required>
                        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-tags"></i> Kategori *</label>
                        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Jalan Rusak" {{ old('kategori') == 'Jalan Rusak' ? 'selected' : '' }}>🛣️ Jalan Rusak</option>
                            <option value="Drainase" {{ old('kategori') == 'Drainase' ? 'selected' : '' }}>🌊 Drainase</option>
                            <option value="Penerangan Jalan" {{ old('kategori') == 'Penerangan Jalan' ? 'selected' : '' }}>💡 Penerangan Jalan</option>
                            <option value="Sampah" {{ old('kategori') == 'Sampah' ? 'selected' : '' }}>🗑️ Sampah</option>
                            <option value="Air Bersih" {{ old('kategori') == 'Air Bersih' ? 'selected' : '' }}>💧 Air Bersih</option>
                            <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>📋 Lainnya</option>
                        </select>
                        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-text-paragraph"></i> Deskripsi Detail *</label>
                        <textarea name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" 
                                  placeholder="Jelaskan masalah secara detail..." required>{{ old('deskripsi') }}</textarea>
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Jelaskan dengan detail agar mudah ditindaklanjuti
                        </small>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-geo-alt"></i> Lokasi Kejadian *</label>
                        <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" 
                               placeholder="Contoh: Jl. Merdeka No. 10 atau Depan Warung Pak Budi" 
                               value="{{ old('lokasi') }}" required>
                        @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-exclamation-triangle"></i> Tingkat Urgensi *</label>
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="tingkat_urgensi" value="rendah" id="rendah" 
                                       {{ old('tingkat_urgensi') == 'rendah' ? 'checked' : '' }}>
                                <label class="btn btn-outline-success w-100" for="rendah">
                                    <i class="bi bi-dash-circle"></i><br>Rendah
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="tingkat_urgensi" value="sedang" id="sedang"
                                       {{ old('tingkat_urgensi') == 'sedang' ? 'checked' : '' }}>
                                <label class="btn btn-outline-warning w-100" for="sedang">
                                    <i class="bi bi-info-circle"></i><br>Sedang
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="tingkat_urgensi" value="tinggi" id="tinggi"
                                       {{ old('tingkat_urgensi') == 'tinggi' ? 'checked' : '' }}>
                                <label class="btn btn-outline-danger w-100" for="tinggi">
                                    <i class="bi bi-exclamation-circle"></i><br>Tinggi
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="tingkat_urgensi" value="darurat" id="darurat"
                                       {{ old('tingkat_urgensi') == 'darurat' ? 'checked' : '' }}>
                                <label class="btn btn-outline-danger w-100" for="darurat">
                                    <i class="bi bi-lightning"></i><br>Darurat
                                </label>
                            </div>
                        </div>
                        @error('tingkat_urgensi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-camera"></i> Foto Pendukung</label>
                        <input type="file" name="foto[]" multiple accept="image/*" 
                               class="form-control @error('foto.*') is-invalid @enderror" id="foto-input">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Maksimal 5 foto, format JPG/PNG, masing-masing maksimal 2MB
                        </small>
                        @error('foto.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        
                        <div id="foto-preview" class="row g-3 mt-2"></div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill"></i>
                        <strong>Informasi:</strong> Laporan Anda akan diteruskan ke RT {{ auth()->user()->rt }}/{{ auth()->user()->rw }} untuk ditinjau.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send-fill"></i> Kirim Laporan
                        </button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preview foto sebelum upload
    document.getElementById('foto-input').addEventListener('change', function(e) {
        const preview = document.getElementById('foto-preview');
        preview.innerHTML = '';
        
        const files = Array.from(e.target.files).slice(0, 5); // Max 5 foto
        
        files.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4';
                    col.innerHTML = `
                        <div class="image-preview">
                            <img src="${e.target.result}" class="img-fluid" alt="Preview ${index + 1}">
                        </div>
                    `;
                    preview.appendChild(col);
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endpush
@endsection
