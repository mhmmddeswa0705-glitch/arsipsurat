@extends('layouts.app')

@section('content')
<div class="container container-card">
    <div class="card custom-card">
        <div class="card-header">Edit Surat Keluar</div>
        <div class="card-body p-3">
            <form action="{{ route('surat-keluar.update',$suratKeluar->id) }}" method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width:1000px;">
                @csrf
                @method('PUT')

                <div class="mb-2">
                    <label>No Surat</label>
                    <input type="text" name="no_surat" class="form-control form-control-sm"
                           value="{{ $suratKeluar->no_surat }}" required>
                </div>

                <div class="mb-2">
                    <label>Tujuan</label>
                    <input type="text" name="tujuan" class="form-control form-control-sm"
                           value="{{ $suratKeluar->tujuan }}" required>
                </div>

                <div class="mb-2">
                    <label>Tanggal Surat</label>
                    <input type="date" name="tanggal_surat" class="form-control form-control-sm"
                           value="{{ $suratKeluar->tanggal_surat }}" required>
                </div>

                <div class="mb-2">
                    <label>Perihal</label>
                    <input type="text" name="perihal" class="form-control form-control-sm"
                           value="{{ $suratKeluar->perihal }}" required>
                </div>

                <div class="mb-2">
                    <label>File</label>
                    <input type="file" name="file" class="form-control form-control-sm">
                    @if($suratKeluar->file)
                        <small class="text-muted">
                            File lama:
                            <a href="{{ asset('storage/'.$suratKeluar->file) }}" target="_blank">Lihat</a>
                        </small>
                    @endif
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control form-control-sm">{{ $suratKeluar->keterangan }}</textarea>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-secondary btn-compact me-2">Kembali</a>
                    <button class="btn btn-success btn-compact">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
