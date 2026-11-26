@extends('layouts.app')

@section('title', 'Detail Aset Kos - Kos Management')

@section('content')
<div class="container-xl">
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('housekeepers.index') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('aset.index') }}">Aset</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Detail Aset</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card mb-4">
                <div class="card-header-flex">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-secondary bg-opacity-10 text-dark border font-monospace px-2 py-1">
                                {{ $aset->kode }}
                            </span>
                            <h2 class="card-title-text mb-0">{{ $aset->nama_barang }}</h2>
                        </div>
                        <p class="card-subtitle-text mb-0">Informasi spesifikasi dan riwayat inventaris</p>
                    </div>
                    <div>
                        <a href="{{ route('aset.edit', $aset) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fa-solid fa-pencil me-1"></i> Ubah Data
                        </a>
                    </div>
                </div>

                <div class="row g-3 py-3 border-top border-bottom mb-3">
                    <div class="col-sm-6">
                        <span class="text-muted small d-block">Kategori</span>
                        <span class="fw-medium text-dark">{{ $aset->kategori }}</span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small d-block">Merek / Seri</span>
                        <span class="fw-medium text-dark">{{ $aset->merek ?: '-' }}</span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small d-block">Jumlah Unit</span>
                        <span class="fw-bold text-dark">{{ $aset->jumlah }} Unit</span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small d-block">Lokasi Penempatan</span>
                        <span class="fw-medium text-dark"><i class="fa-solid fa-location-dot me-1 text-primary"></i>{{ $aset->lokasi ?: 'Gudang / Umum' }}</span>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small d-block">Kondisi Fisik</span>
                        @if($aset->kondisi === 'Baik')
                            <span class="status-pill status-aktif mt-1">
                                <span class="status-pill-dot"></span> Baik
                            </span>
                        @elseif($aset->kondisi === 'Cukup')
                            <span class="status-pill status-cuti mt-1">
                                <span class="status-pill-dot"></span> Cukup
                            </span>
                        @else
                            <span class="status-pill status-nonaktif mt-1" style="color: var(--danger-solid); border-color: var(--danger-border); background: var(--danger-bg);">
                                <span class="status-pill-dot" style="background-color: var(--danger-solid);"></span> Rusak
                            </span>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small d-block">Tanggal Pengadaan</span>
                        <span class="fw-medium text-dark">{{ $aset->tanggal_pengadaan }}</span>
                    </div>
                    <div class="col-12">
                        <span class="text-muted small d-block">Catatan</span>
                        <p class="text-secondary mb-0">{{ $aset->catatan ?: 'Tidak ada catatan.' }}</p>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between pt-2">
                    <a href="{{ route('aset.index') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>

                    <form action="{{ route('aset.destroy', $aset) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fa-regular fa-trash-can me-1"></i> Hapus Aset
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
