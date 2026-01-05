@extends('layouts.app')

@section('content')
<div class="container container-card">
    <div class="card custom-card">
        <div class="card-header">Tambah Surat Keluar</div>
        <div class="card-body p-3">
            <form action="{{ route('surat-keluar.store') }}" method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width:1000px;">
                @csrf

                <div class="mb-2">
                    <label>No Surat</label>
                    <input type="text" name="no_surat" class="form-control form-control-sm" required>
                </div>

                <div class="mb-2">
                    <label>Tujuan</label>
                    <input type="text" name="tujuan" class="form-control form-control-sm" required>
                </div>

                <div class="mb-2">
                    <label>Tanggal Surat</label>
                    <input type="date" name="tanggal_surat" class="form-control form-control-sm" required>
                </div>

                <div class="mb-2">
                    <label>Perihal</label>
                    <input type="text" name="perihal" class="form-control form-control-sm" required>
                </div>

                <div class="mb-2">
                    <label>File (opsional)</label>
                    <input type="file" name="file" class="form-control form-control-sm">
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control form-control-sm"></textarea>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-secondary btn-compact me-2">Kembali</a>
                    <button class="btn btn-success btn-compact">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
