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
								<h4 class="card-title">Data Informasi Desa</h4>
								<a href="{{ route('backend.admin.informasiDesa.tambah') }}" class="btn btn-primary btn-round ml-auto">
									<i class="fa fa-plus"></i>
									Tambah Data
								</a>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="add-row" class="display table table-striped table-hover">
									<thead>
										<tr>
											<th>No.</th>
											<th>Judul</th>
											<th>Deskripsi Waktu Pelaksanaan</th>
											<th>Foto</th>
											<th>Deskripsi 1</th>
											<th>Deskripsi 2</th>
											<th style="width: 10%">Aksi</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>1</td>
											<td>Profil Desa</td>
											<td>Pelaksanaan pada bulan Januari - Februari</td>
											<td>
												<img src="{{ asset('images/contoh-foto.jpg') }}" alt="Foto Desa" width="80">
											</td>
											<td>Deskripsi mengenai latar belakang desa.</td>
											<td>Deskripsi lanjutan yang menjelaskan visi dan misi desa.</td>
											<td>
												<div class="form-button-action">
													<a href="{{ route('backend.admin.tentangDesa.edit') }}" data-toggle="tooltip" title="Edit" class="btn btn-link btn-primary btn-lg">
														<i class="fa fa-edit"></i>
													</a>
													<button type="button" data-toggle="tooltip" title="Hapus" class="btn btn-link btn-danger">
														<i class="fa fa-times"></i>
													</button>
												</div>
											</td>
										</tr>
										{{-- Tambahkan data dinamis di sini --}}
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<footer class="footer">
		<div class="container-fluid">
			<nav class="pull-left">
				<ul class="nav">
					<li class="nav-item">
						<a class="nav-link" href="https://www.themekita.com">
							ThemeKita
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#">
							Help
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#">
							Licenses
						</a>
					</li>
				</ul>
			</nav>
			<div class="copyright ml-auto">
				2025, dibuat dengan <i class="fa fa-heart heart text-danger"></i> oleh <a href="https://www.themekita.com">ThemeKita</a>
			</div>
		</div>
	</footer>
</div>
@endsection
=======
@endsection
>>>>>>> bd4ba4e69c75088fb4e788308aa0f49e07cfe90b
