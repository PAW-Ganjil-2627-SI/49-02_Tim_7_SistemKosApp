@extends('layouts.app')

@section('title', 'Kelola Inventaris Aset Kos - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="breadcrumb-custom">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
                <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
                <span>Aset</span>
            </div>
            <h1 class="page-title">Inventaris Aset & Sarana Kos</h1>
            <p class="page-subtitle mb-0">Catat, pantau kondisi fisik, dan kelola alokasi perlengkapan kos secara transparan.</p>
        </div>
        <div>
            <a href="{{ route('aset.create') }}" class="btn-primary-custom">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Aset Baru</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    @php
        $totalAset = $asets->sum('jumlah');
        $kondisiBaik = $asets->where('kondisi', 'Baik')->sum('jumlah');
        $kondisiCukup = $asets->where('kondisi', 'Cukup')->sum('jumlah');
        $kondisiRusak = $asets->where('kondisi', 'Rusak')->sum('jumlah');
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Unit Aset</div>
                    <div class="stat-value text-dark">{{ $totalAset }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-boxes-stacked me-1 text-primary"></i> Semua barang inventaris</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-cubes"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kondisi Baik</div>
                    <div class="stat-value text-success">{{ $kondisiBaik }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-circle-check me-1 text-success"></i> Berfungsi secara optimal</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-check-double"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kondisi Cukup</div>
                    <div class="stat-value text-warning">{{ $kondisiCukup }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-triangle-exclamation me-1 text-warning"></i> Perlu servis / perhatian</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-amber">
                    <i class="fa-solid fa-wrench"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kondisi Rusak</div>
                    <div class="stat-value text-danger">{{ $kondisiRusak }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-circle-xmark me-1 text-danger"></i> Perlu perbaikan / ganti</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-slate">
                    <i class="fa-solid fa-circle-exclamation text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card with Toolbar -->
    <div class="custom-card">
        <!-- Card Toolbar: Search & Category Filters -->
        <div class="custom-card-header">
            <div class="filter-tab-group" id="asetFilterTabs">
                <button type="button" class="filter-tab-btn active" data-filter="all">Semua ({{ $asets->count() }})</button>
                <button type="button" class="filter-tab-btn" data-filter="Elektronik">Elektronik</button>
                <button type="button" class="filter-tab-btn" data-filter="Furnitur">Furnitur</button>
                <button type="button" class="filter-tab-btn" data-filter="Lainnya">Lainnya</button>
                <button type="button" class="filter-tab-btn" data-filter="Perlu Servis">Perlu Servis ({{ $asets->whereIn('kondisi', ['Rusak', 'Cukup'])->count() }})</button>
            </div>

            <div class="search-input-group">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="asetSearchInput" class="form-control" placeholder="Cari kode, nama barang, lokasi...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="custom-table" id="asetTable">
                <thead>
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th style="width: 120px;">Kode Aset</th>
                        <th style="width: 25%;">Nama Barang & Merek</th>
                        <th style="width: 14%;">Kategori</th>
                        <th style="width: 18%;">Lokasi</th>
                        <th style="width: 100px;" class="text-center">Jumlah</th>
                        <th style="width: 120px;">Kondisi</th>
                        <th style="width: 120px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($asets as $index => $aset)
                        @php
                            $catIcon = match($aset->kategori) {
                                'Elektronik' => 'fa-tv',
                                'Furnitur' => 'fa-couch',
                                default => 'fa-box'
                            };
                            $isPerluServis = in_array($aset->kondisi, ['Rusak', 'Cukup']) ? 'true' : 'false';
                        @endphp
                        <tr class="aset-row" data-kategori="{{ $aset->kategori }}" data-perlu-servis="{{ $isPerluServis }}">
                            <td class="text-center text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-dark border font-monospace px-2 py-1 search-target-kode" style="font-size: 0.8rem;">
                                    {{ $aset->kode }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark search-target-nama">{{ $aset->nama_barang }}</div>
                                @if($aset->merek)
                                    <div class="text-muted small search-target-merek" style="font-size: 0.75rem;">
                                        <i class="fa-solid fa-tag me-1"></i>{{ $aset->merek }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 search-target-kategori">
                                    <i class="fa-solid {{ $catIcon }} text-primary me-1"></i>{{ $aset->kategori }}
                                </span>
                            </td>
                            <td>
                                <div class="text-secondary small search-target-lokasi">
                                    <i class="fa-solid fa-location-dot me-1 text-primary"></i>{{ $aset->lokasi ?: 'Gudang / Umum' }}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold fs-6">{{ $aset->jumlah }}</span>
                                <span class="text-muted small" style="font-size: 0.75rem;">unit</span>
                            </td>
                            <td>
                                @if($aset->kondisi === 'Baik')
                                    <span class="status-pill status-aktif">
                                        <span class="status-pill-dot"></span> Baik
                                    </span>
                                @elseif($aset->kondisi === 'Cukup')
                                    <span class="status-pill status-cuti">
                                        <span class="status-pill-dot"></span> Cukup
                                    </span>
                                @else
                                    <span class="status-pill status-nonaktif" style="color: var(--danger-solid); border-color: var(--danger-border); background: var(--danger-bg);">
                                        <span class="status-pill-dot" style="background-color: var(--danger-solid);"></span> Rusak
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="action-buttons-group">
                                    <a href="{{ route('aset.show', $aset) }}" class="btn-action-view" title="Detail Aset">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="{{ route('aset.edit', $aset) }}" class="btn-action-edit" title="Ubah Data">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('aset.destroy', $aset) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset {{ addslashes($aset->nama_barang) }} ({{ $aset->kode }})?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-delete" title="Hapus Aset">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state-card">
                                    <div class="empty-state-icon">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                    <h5 class="empty-state-title">Belum Ada Barang Inventaris</h5>
                                    <p class="empty-state-description">Mulai dengan mencatat perlengkapan dan sarana kos pertama Anda.</p>
                                    <a href="{{ route('aset.create') }}" class="btn-primary-custom">
                                        <i class="fa-solid fa-plus"></i> Tambah Aset Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Matching Filter Message (Dynamic) -->
        <div id="noMatchAset" class="empty-state-card d-none">
            <div class="empty-state-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h5 class="empty-state-title">Aset Tidak Ditemukan</h5>
            <p class="empty-state-description">Tidak ditemukan barang inventaris yang cocok dengan kata kunci atau kategori yang dipilih.</p>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetAsetFilters()">
                <i class="fa-solid fa-rotate-left me-1"></i> Reset Pencarian
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('asetSearchInput');
        const filterBtns = document.querySelectorAll('#asetFilterTabs .filter-tab-btn');
        const rows = document.querySelectorAll('.aset-row');
        const noMatchMsg = document.getElementById('noMatchAset');
        const table = document.getElementById('asetTable');

        let currentFilter = 'all';
        let searchQuery = '';

        function filterTable() {
            let visibleCount = 0;

            rows.forEach(row => {
                const kategori = row.getAttribute('data-kategori') || '';
                const perluServis = row.getAttribute('data-perlu-servis') || 'false';
                const kode = row.querySelector('.search-target-kode')?.textContent.toLowerCase() || '';
                const nama = row.querySelector('.search-target-nama')?.textContent.toLowerCase() || '';
                const merek = row.querySelector('.search-target-merek')?.textContent.toLowerCase() || '';
                const lokasi = row.querySelector('.search-target-lokasi')?.textContent.toLowerCase() || '';

                let matchesCat = true;
                if (currentFilter === 'all') {
                    matchesCat = true;
                } else if (currentFilter === 'Perlu Servis') {
                    matchesCat = (perluServis === 'true');
                } else {
                    matchesCat = (kategori === currentFilter);
                }

                const matchesSearch = !searchQuery || 
                                      kode.includes(searchQuery) || 
                                      nama.includes(searchQuery) || 
                                      merek.includes(searchQuery) || 
                                      lokasi.includes(searchQuery);

                if (matchesCat && matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (rows.length > 0) {
                if (visibleCount === 0) {
                    noMatchMsg.classList.remove('d-none');
                    table.classList.add('d-none');
                } else {
                    noMatchMsg.classList.add('d-none');
                    table.classList.remove('d-none');
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function (e) {
                searchQuery = e.target.value.trim().toLowerCase();
                filterTable();
            });
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentFilter = this.getAttribute('data-filter');
                filterTable();
            });
        });

        window.resetAsetFilters = function () {
            if (searchInput) searchInput.value = '';
            searchQuery = '';
            currentFilter = 'all';
            filterBtns.forEach(b => {
                if (b.getAttribute('data-filter') === 'all') {
                    b.classList.add('active');
                } else {
                    b.classList.remove('active');
                }
            });
            filterTable();
        };
    });
</script>
@endpush
