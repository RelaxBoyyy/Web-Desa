@extends('backend/layout/template')

@section('kontenDesa')
<div class="main-panel">
	<div class="content">
        <div class="container-fluid mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Aparatur Desa</h5>
            <a href="{{ route('backend.admin.aparaturDesa.index') }}" class="btn btn-light btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            

                <!-- Nama -->
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="" required>
                </div>

                <!-- Jabatan -->
                <div class="form-group">
                    <label for="jabatan">Jabatan</label>
                    <input type="text" class="form-control" id="jabatan" name="jabatan" value="" required>
                </div>

                <!-- Foto -->
                <div class="form-group">
                    <label for="foto">Foto</label><br>
                    <input type="file" class="form-control-file" id="foto" name="foto">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                </div>

                <!-- Tombol -->
                <div class="form-group text-right">
                    <a href="{{ route('backend.admin.aparaturDesa.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
        
        </div>
    </div>
</div>
@endsection
