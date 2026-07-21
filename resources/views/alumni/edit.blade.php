@extends('layouts.app')

@section('title', 'Edit Alumni - Sistem Informasi Manajemen Alumni')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <!-- Back Link -->
        <div class="mb-4">
            <a href="{{ route('alumni.index') }}" class="text-decoration-none fw-semibold text-secondary hover-lift d-inline-block">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Alumni
            </a>
        </div>

        <div class="glass-card p-5">
            <div class="mb-4 border-bottom pb-3">
                <h3 class="fw-bold text-dark-color"><i class="bi bi-pencil-square me-2 text-primary"></i> Edit Data Alumni</h3>
                <p class="text-muted">Perbarui data diri alumni dengan teliti.</p>
            </div>

            <form action="{{ route('alumni.update', $alumni->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Field -->
                <div class="mb-4">
                    <label for="nama" class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                    <input type="text" 
                           class="form-control form-control-custom @error('nama') is-invalid @enderror" 
                           id="nama" 
                           name="nama" 
                           placeholder="Masukkan nama lengkap alumni" 
                           value="{{ old('nama', $alumni->nama) }}" 
                           required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jenis Kelamin Field -->
                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary d-block">Jenis Kelamin</label>
                    <div class="form-check form-check-inline mt-1">
                        <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" 
                               type="radio" 
                               name="jenis_kelamin" 
                               id="jk_l" 
                               value="Laki-laki" 
                               {{ old('jenis_kelamin', $alumni->jenis_kelamin) === 'Laki-laki' ? 'checked' : '' }} 
                               required>
                        <label class="form-check-label text-dark-color fw-medium" for="jk_l">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline mt-1">
                        <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror" 
                               type="radio" 
                               name="jenis_kelamin" 
                               id="jk_p" 
                               value="Perempuan" 
                               {{ old('jenis_kelamin', $alumni->jenis_kelamin) === 'Perempuan' ? 'checked' : '' }} 
                               required>
                        <label class="form-check-label text-dark-color fw-medium" for="jk_p">Perempuan</label>
                    </div>
                    @error('jenis_kelamin')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jurusan Field -->
                <div class="mb-4">
                    <label for="jurusan" class="form-label fw-semibold text-secondary">Jurusan</label>
                    <input type="text" 
                           class="form-control form-control-custom @error('jurusan') is-invalid @enderror" 
                           id="jurusan" 
                           name="jurusan" 
                           placeholder="Contoh: Rekayasa Perangkat Lunak" 
                           value="{{ old('jurusan', $alumni->jurusan) }}" 
                           required>
                    @error('jurusan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Angkatan Field -->
                <div class="mb-5">
                    <label for="angkatan" class="form-label fw-semibold text-secondary">Tahun Angkatan</label>
                    <input type="number" 
                           class="form-control form-control-custom @error('angkatan') is-invalid @enderror" 
                           id="angkatan" 
                           name="angkatan" 
                           placeholder="Contoh: 2024" 
                           value="{{ old('angkatan', $alumni->angkatan) }}" 
                           required 
                           min="1900" 
                           max="{{ date('Y') + 1 }}">
                    @error('angkatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end gap-3 border-top pt-4">
                    <a href="{{ route('alumni.index') }}" class="btn btn-secondary-custom hover-lift">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary-custom hover-lift">
                        <i class="bi bi-check-lg me-1"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
