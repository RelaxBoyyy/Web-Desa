@extends('backend/layout/template')

@section('kontenDesa')
<div class="main-panel">
	<div class="content">
		<div class="page-inner">
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<h4 class="card-title">Tambah Informasi Desa</h4>
							</div>
						</div>
                        <div class="card-body">
                {{-- Judul --}}
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control" placeholder="Masukkan judul informasi">
                </div>

                {{-- Waktu Pelaksanaan --}}
                <div class="mb-3">
                    <label for="waktu" class="form-label">Waktu Pelaksanaan</label>
                    <input type="text" name="waktu" id="waktu" class="form-control" placeholder="Contoh: 07 Agustus 2025">
                </div>

                {{-- Foto --}}
                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" name="foto" id="foto" class="form-control">
                    <small class="text-muted">Unggah gambar dengan format JPG/PNG, maksimal 2MB.</small>
                </div>

                {{-- Deskripsi 1 --}}
                <div class="mb-3">
                    <label for="deskripsi1" class="form-label">Deskripsi 1</label>
                    <textarea name="deskripsi1" id="deskripsi1" class="form-control" rows="4" placeholder="Masukkan deskripsi pertama..."></textarea>
                </div>

                {{-- Deskripsi 2 --}}
                <div class="mb-3">
                    <label for="deskripsi2" class="form-label">Deskripsi 2</label>
                    <textarea name="deskripsi2" id="deskripsi2" class="form-control" rows="4" placeholder="Masukkan deskripsi kedua..."></textarea>
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit" class="btn btn-primary">Simpan Informasi</button>
        </div>
    </div>
</div>
@endsection
