@extends('layouts.app')

@section('content')
<div class="container container-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h4 class="mb-0">Surat Masuk</h4>
            <small class="text-muted">Daftar seluruh surat masuk</small>
        </div>
        <div>
            <a href="{{ route('surat-masuk.create') }}" class="btn btn-primary btn-compact">
                <i class="bi bi-plus-lg"></i> &nbsp;Tambah
            </a>
        </div>
    </div>

    <div class="mb-3">
        <form method="GET" action="{{ route('surat-masuk.index') }}">
            <div class="input-group input-group-lg">
                <input type="search" name="q" class="form-control form-control-lg" placeholder="Cari no, pengirim, perihal..." value="{{ request('q') }}">
                <button class="btn btn-outline-secondary btn-lg" type="submit">Cari</button>
                @if(request('q'))
                    <a href="{{ route('surat-masuk.index') }}" class="btn btn-outline-secondary btn-lg">Reset</a>
                @endif
            </div>
        </form>
    </div>


    <div class="card custom-card">
        <div class="card-header">Daftar Surat</div>
        <div class="card-body p-2">
            <div class="table-responsive mx-auto" style="max-width:1200px;">
            <table class="table table-bordered table-striped table-sm small mb-0">
                <thead class="table-dark">
        <tr>
            <th style="width:5%;">No</th>
            <th style="width:12%;">No Surat</th>
            <th style="width:12%;">Pengirim</th>
            <th style="width:10%;">Tgl Terima</th>
            <th style="width:30%;">Perihal</th>
            <th style="width:18%;">Keterangan</th>
            <th style="width:7%;">File</th>
            <th style="width:6%;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($suratMasuk as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->no_surat }}</td>
            <td>{{ $item->pengirim }}</td>
            <td>{{ $item->tanggal_terima }}</td>
            <td class="text-truncate" style="max-width:350px;" title="{{ $item->perihal }}">{{ $item->perihal }}</td>
            <td class="text-truncate text-muted" style="max-width:300px;" title="{{ $item->keterangan }}">{{ $item->keterangan ?? '-' }}</td>
            <td>
                @if($item->file)
                    <a href="{{ asset('storage/'.$item->file) }}" target="_blank" class="btn btn-sm btn-info">
                        Lihat
                    </a>
                @else
                    -
                @endif
            </td>
            <td>
                <a href="{{ route('surat-masuk.edit',$item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('surat-masuk.destroy',$item->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus data?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Data kosong</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

            <div class="d-flex justify-content-end mt-3">
                {{ $suratMasuk->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
