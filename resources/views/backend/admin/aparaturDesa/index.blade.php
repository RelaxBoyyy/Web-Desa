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
								<h4 class="card-title">Data Aparatur Desa</h4>
								<a href="{{ route('backend.admin.aparaturDesa.tambah') }}" class="btn btn-primary btn-round ml-auto">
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
											<th>Foto</th>
											<th>Nama</th>
											<th>Status</th>
											<th style="width: 10%">Aksi</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>1</td>
											<td>
												<img src="{{ asset('images/aparatur-foto.jpg') }}" alt="Foto Aparatur" width="80">
											</td>
											<td>Ahmad Rafi</td>
											<td>Kepala Desa</td>
											<td>
												<div class="form-button-action">
													<a href="{{ route('backend.admin.aparaturDesa.edit') }}" data-toggle="tooltip" title="Edit" class="btn btn-link btn-primary btn-lg">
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
