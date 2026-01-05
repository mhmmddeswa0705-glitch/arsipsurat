@extends('layouts.app')

@section('content')
<div class="container container-card">
    <div class="mb-4 text-center">
        <h2 class="mb-1">Sistem Arsip Surat</h2>
        <p class="text-muted mb-0">Kelola Surat Masuk dan Surat Keluar dengan mudah</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card custom-card p-3 text-center">
                <div class="d-flex align-items-center justify-content-center">
                    <div class="me-3">
                        <i class="bi bi-inbox-fill" style="font-size:2.2rem;color:#2d6cdf"></i>
                    </div>
                    <div>
                        <div class="text-muted">Surat Masuk</div>
                        <div class="h2 mb-0">{{ $countMasuk ?? 0 }}</div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('surat-masuk.index') }}" class="btn btn-outline-primary btn-compact">Lihat Surat Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card custom-card p-3 text-center">
                <div class="d-flex align-items-center justify-content-center">
                    <div class="me-3">
                        <i class="bi bi-box-arrow-up-right" style="font-size:2.2rem;color:#1b8f5a"></i>
                    </div>
                    <div>
                        <div class="text-muted">Surat Keluar</div>
                        <div class="h2 mb-0">{{ $countKeluar ?? 0 }}</div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-outline-success btn-compact">Lihat Surat Keluar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card custom-card">
                <div class="card-header">Surat Masuk Terbaru</div>
                <div class="card-body p-2">
                    <ul class="list-group list-group-flush">
                        @forelse($recentMasuk as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold">{{ $item->no_surat }}</div>
                                    <div class="text-muted small">{{ $item->pengirim }} — {{ $item->perihal }}</div>
                                </div>
                                <div class="text-muted small">{{ $item->tanggal_terima }}</div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">Tidak ada data</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card custom-card">
                <div class="card-header">Surat Keluar Terbaru</div>
                <div class="card-body p-2">
                    <ul class="list-group list-group-flush">
                        @forelse($recentKeluar as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold">{{ $item->no_surat }}</div>
                                    <div class="text-muted small">{{ $item->tujuan }} — {{ $item->perihal }}</div>
                                </div>
                                <div class="text-muted small">{{ $item->tanggal_surat }}</div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">Tidak ada data</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-3">
        @guest
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
        @else
            <a href="{{ route('surat-masuk.create') }}" class="btn btn-success btn-lg me-2"><i class="bi bi-plus-lg"></i> Tambah Surat Masuk</a>
            <a href="{{ route('surat-keluar.create') }}" class="btn btn-outline-success btn-lg">Tambah Surat Keluar</a>
        @endguest
    </div>
</div>
@endsection
