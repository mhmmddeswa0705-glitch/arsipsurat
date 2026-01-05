@extends('layouts.app')

@section('content')
<div class="container container-card">
    <div class="card custom-card">
        <div class="card-header">Edit Surat Masuk</div>
        <div class="card-body p-3">
            <form action="{{ route('surat-masuk.update',$suratMasuk->id) }}" method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width:1000px;">
                @csrf
                @method('PUT')

                <div class="mb-2">
                    <label>No Surat</label>
                    <input type="text" name="no_surat" class="form-control form-control-sm"
                           value="{{ $suratMasuk->no_surat }}" required>
    </div>

    <div class="mb-2">
        <label>Pengirim</label>
        <input type="text" name="pengirim" class="form-control form-control-sm"
               value="{{ $suratMasuk->pengirim }}" required>
    </div>

    <div class="mb-2">
        <label>Tanggal Surat</label>
        <input type="date" name="tanggal_surat" class="form-control form-control-sm"
               value="{{ $suratMasuk->tanggal_surat }}" required>
    </div>

    <div class="mb-2">
        <label>Tanggal Terima</label>
        <input type="date" name="tanggal_terima" class="form-control form-control-sm"
               value="{{ $suratMasuk->tanggal_terima }}" required>
    </div>

    <div class="mb-2">
        <label>Perihal</label>
        <input type="text" name="perihal" class="form-control form-control-sm"
               value="{{ $suratMasuk->perihal }}" required>
    </div>

    <div class="mb-2">
        <label>File</label>
        <input type="file" name="file" class="form-control form-control-sm">
        @if($suratMasuk->file)
            <small class="text-muted">
                File lama:
                <a href="{{ asset('storage/'.$suratMasuk->file) }}" target="_blank">Lihat</a>
            </small>
        @endif
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control form-control-sm">{{ $suratMasuk->keterangan }}</textarea>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary btn-compact me-2">Kembali</a>
        <button class="btn btn-success btn-compact">Update</button>
    </div>
</form>
        </div>
    </div>
</div>
@endsection
