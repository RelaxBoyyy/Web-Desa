@extends('backend/layout/template')

@section('kontenDesa')
<div class="main-panel">
	<div class="content">
        <div class="container-fluid mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Informasi Desa</h5>
            <a href="{{ route('backend.admin.informasiDesa.index') }}" class="btn btn-light btn-sm">← Kembali</a>
        </div>

        <div class="card-body">
           
                {{-- Judul --}}
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control" placeholder="Masukkan judul informasi" value="Judul lama (jika ada)">
                </div>

                {{-- Waktu Pelaksanaan --}}
                <div class="mb-3">
                    <label for="waktu" class="form-label">Waktu Pelaksanaan</label>
                    <input type="text" name="waktu" id="waktu" class="form-control" placeholder="Contoh: 01 Januari 2025" value="Waktu lama (jika ada)">
                </div>

                {{-- Foto --}}
                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" name="foto" id="foto" class="form-control">
                    <small class="text-muted">Format JPG/PNG, maksimal 2MB.</small>
                </div>

                {{-- Preview Foto Lama (jika ada) --}}
                <div class="mb-3">
                    <label class="form-label">Foto Lama</label>
                    <div>
                        <img src="{{ asset('storage/informasi-desa/foto.jpg') }}" alt="Foto Lama" class="img-fluid img-thumbnail" style="max-height: 200px;">
                    </div>
                </div>

                {{-- Deskripsi 1 --}}
                <div class="mb-3">
                    <label for="deskripsi1" class="form-label">Deskripsi 1</label>
                    <textarea name="deskripsi1" id="deskripsi1" class="form-control" rows="4" placeholder="Masukkan deskripsi pertama...">Isi lama (jika ada)</textarea>
                </div>

                {{-- Deskripsi 2 --}}
                <div class="mb-3">
                    <label for="deskripsi2" class="form-label">Deskripsi 2</label>
                    <textarea name="deskripsi2" id="deskripsi2" class="form-control" rows="4" placeholder="Masukkan deskripsi kedua...">Isi lama (jika ada)</textarea>
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            
        </div>
    </div>
</div>
@endsection
