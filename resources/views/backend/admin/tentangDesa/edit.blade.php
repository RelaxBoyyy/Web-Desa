@extends('backend/layout/template')
@section('kontenDesa')
<<<<<<< HEAD
<div class="main-panel">
	<div class="content">
		<div class="page-inner">
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<h4 class="card-title">Edit Tentang Desa</h4>
							</div>
						</div>
						<div class="card-body">
							<form action="{{ route('backend.admin.tentangDesa.index') }}" method="POST" enctype="multipart/form-data">
								@csrf
								@method('PUT') {{-- Jika memakai metode PUT --}}
								
								<div class="form-group">
									<label for="judul">Judul</label>
									<input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $data->judul ?? '') }}" required>
								</div>

								<div class="form-group">
									<label for="deskripsi">Deskripsi</label>
									<textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $data->deskripsi ?? '') }}</textarea>
								</div>

								<div class="form-group">
									<label for="foto">Foto (biarkan kosong jika tidak diubah)</label><br>
									@if(!empty($data->foto))
										<img src="{{ asset('storage/foto_desa/' . $data->foto) }}" alt="Foto Desa" width="150" class="mb-2">
									@endif
									<input type="file" class="form-control-file" id="foto" name="foto" accept="image/*">
								</div>

								<div class="form-group text-right">
									<a href="{{ route('backend.admin.tentangDesa.index') }}" class="btn btn-secondary btn-sm">Batal</a>
									<button type="submit" class="btn btn-success btn-sm">Perbarui</button>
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
=======
@endsection
>>>>>>> bd4ba4e69c75088fb4e788308aa0f49e07cfe90b
