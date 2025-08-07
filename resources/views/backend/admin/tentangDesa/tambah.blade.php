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
								<h4 class="card-title">Tambah Tentang Desa</h4>
							</div>
						</div>
						<div class="card-body">
								<div class="form-group">
									<label for="judul">Judul</label>
									<input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul" required>
								</div>

								<div class="form-group">
									<label for="deskripsi">Deskripsi</label>
									<textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Masukkan Deskripsi Tentang Desa" required></textarea>
								</div>

								<div class="form-group">
									<label for="foto">Foto</label>
									<input type="file" class="form-control-file" id="foto" name="foto" accept="image/*" required>
								</div>

								<div class="form-group text-right">
									<a href="{{ route('backend.admin.tentangDesa.index') }}" class="btn btn-secondary btn-sm">Batal</a>
									<button type="submit" class="btn btn-primary btn-sm">Simpan</button>
								</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
