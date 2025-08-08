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
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($informasiDesa as $index => $data)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $data->judul }}</td>
                                            <td>{{ $data->deskripsi_waktu_pelaksanaan }}</td>
                                            <td>
                                                <img src="{{ asset('storage/informasi_desa/'.$data->foto) }}" 
                                                     alt="Foto" 
                                                     width="80">
                                            </td>
                                            <td>{{ $data->deskripsi_1 }}</td>
                                            <td>{{ $data->deskripsi_2 }}</td>
                                            <td>
                                                <a href="{{ route('backend.admin.informasiDesa.edit', $data->id) }}" class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('backend.admin.informasiDesa.delete', $data->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
