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
								<h4 class="card-title">Tambah Aparatur Desa</h4>
							</div>
						</div>
						<div class="card-body">	
								{{-- Nama --}}
								<div class="mb-3">
									<label for="nama" class="form-label">Nama Lengkap</label>
									<input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
								</div>

								{{-- Jabatan --}}
								<div class="mb-3">
									<label for="jabatan" class="form-label">Jabatan</label>
									<input type="text" name="jabatan" id="jabatan" class="form-control" placeholder="Contoh: Kepala Desa" required>
								</div>

								{{-- Foto --}}
								<div class="mb-3">
									<label for="foto" class="form-label">Foto</label>
									<input type="file" name="foto" id="foto" class="form-control">
									<small class="text-muted">Unggah gambar dengan format JPG/PNG, maksimal 2MB.</small>
								</div>

								{{-- Tombol Simpan --}}
								<div class="mt-4">
									<button type="submit" class="btn btn-primary">Simpan Aparatur</button>
									<a href="{{ route('backend.admin.aparaturDesa.index') }}" class="btn btn-secondary">Batal</a>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
