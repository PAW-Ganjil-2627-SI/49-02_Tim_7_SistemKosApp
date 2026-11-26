@extends('layouts.app')

@section('title', 'Daftar Kamar Kos - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="breadcrumb-custom">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
                <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
                <span>Kamar</span>
            </div>
            <h1 class="page-title">Kelola Kamar Kos</h1>
            <p class="page-subtitle mb-0">Atur ketersediaan unit kamar, spesifikasi ukuran, fasilitas, serta tarif sewa kos.</p>
        </div>
        <div>
            <a href="{{ route('kamar.create') }}" class="btn-primary-custom">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Kamar Baru</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    @php
        $totalKamar = $kamars->count();
        $avgHarga = $kamars->avg('harga') ?? 0;
        $minHarga = $kamars->min('harga') ?? 0;
        $maxHarga = $kamars->max('harga') ?? 0;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Unit Kamar</div>
                    <div class="stat-value text-primary">{{ $totalKamar }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-door-open me-1 text-primary"></i> Seluruh unit kamar terdata</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-hotel"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Rata-Rata Sewa / Bulan</div>
                    <div class="stat-value text-success">Rp {{ number_format($avgHarga, 0, ',', '.') }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-coins me-1 text-success"></i> Estimasi tarif rata-rata unit</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Rentang Harga Sewa</div>
                    <div class="stat-value text-dark" style="font-size: 1.25rem;">
                        Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}
                    </div>
                    <div class="stat-hint"><i class="fa-solid fa-tag me-1 text-primary"></i> Tarif min s/d max bulanan</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-amber">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card with Toolbar -->
    <div class="custom-card">
        <!-- Card Toolbar: Search & Quick Type Filters -->
        <div class="custom-card-header">
            <div class="filter-tab-group" id="kamarFilterTabs">
                <button type="button" class="filter-tab-btn active" data-filter="all">Semua Kamar ({{ $totalKamar }})</button>
                <button type="button" class="filter-tab-btn" data-filter="Reguler">Reguler</button>
                <button type="button" class="filter-tab-btn" data-filter="VIP">VIP</button>
                <button type="button" class="filter-tab-btn" data-filter="Deluxe">Deluxe</button>
            </div>

            <div class="search-input-group">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="kamarSearchInput" class="form-control" placeholder="Cari tipe, ukuran, fasilitas...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="custom-table" id="kamarTable">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">No</th>
                        <th style="width: 22%;">Tipe & Unit Kamar</th>
                        <th style="width: 14%;">Ukuran</th>
                        <th style="width: 20%;">Harga Sewa / Bulan</th>
                        <th>Fasilitas Kamar</th>
                        <th style="width: 100px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kamars as $index => $row)
                        <tr class="kamar-row" data-type="{{ $row->tipe_kamar }}">
                            <td class="text-center text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="stat-icon-wrapper stat-icon-blue" style="width: 38px; height: 38px; font-size: 0.9rem;">
                                        <i class="fa-solid fa-door-closed"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark search-target-tipe">{{ $row->tipe_kamar }}</div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-0" style="font-size: 0.7rem;">
                                            Unit #{{ $row->id }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 search-target-ukuran">
                                    <i class="fa-solid fa-ruler-combined me-1 text-muted"></i>{{ $row->ukuran }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-success fs-6 search-target-harga">
                                    Rp {{ number_format($row->harga, 0, ',', '.') }}
                                    <span class="text-muted small fw-normal" style="font-size: 0.75rem;">/bln</span>
                                </div>
                            </td>
                            <td>
                                <div class="text-secondary small search-target-fasilitas" style="max-width: 480px; line-height: 1.5;">
                                    <i class="fa-solid fa-couch text-muted me-1"></i>{{ $row->fasilitas }}
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="action-buttons-group">
                                    <a href="{{ route('kamar.edit', $row->id) }}" class="btn-action-edit" title="Ubah Data">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('kamar.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data unit kamar {{ addslashes($row->tipe_kamar) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-delete" title="Hapus Kamar">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state-card">
                                    <div class="empty-state-icon">
                                        <i class="fa-solid fa-door-closed"></i>
                                    </div>
                                    <h5 class="empty-state-title">Belum Ada Unit Kamar</h5>
                                    <p class="empty-state-description">Mulai dengan menambahkan unit kamar kos pertama Anda.</p>
                                    <a href="{{ route('kamar.create') }}" class="btn-primary-custom">
                                        <i class="fa-solid fa-plus"></i> Tambah Kamar Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Matching Filter Message (Dynamic) -->
        <div id="noMatchKamar" class="empty-state-card d-none">
            <div class="empty-state-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h5 class="empty-state-title">Kamar Tidak Ditemukan</h5>
            <p class="empty-state-description">Tidak ada unit kamar yang cocok dengan kata kunci atau filter tipe yang dipilih.</p>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetKamarFilters()">
                <i class="fa-solid fa-rotate-left me-1"></i> Reset Pencarian
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('kamarSearchInput');
        const filterBtns = document.querySelectorAll('#kamarFilterTabs .filter-tab-btn');
        const rows = document.querySelectorAll('.kamar-row');
        const noMatchMsg = document.getElementById('noMatchKamar');
        const table = document.getElementById('kamarTable');

        let currentFilter = 'all';
        let searchQuery = '';

        function filterTable() {
            let visibleCount = 0;

            rows.forEach(row => {
                const rowType = row.getAttribute('data-type') || '';
                const tipe = row.querySelector('.search-target-tipe')?.textContent.toLowerCase() || '';
                const ukuran = row.querySelector('.search-target-ukuran')?.textContent.toLowerCase() || '';
                const fasilitas = row.querySelector('.search-target-fasilitas')?.textContent.toLowerCase() || '';
                const harga = row.querySelector('.search-target-harga')?.textContent.toLowerCase() || '';

                const matchesType = (currentFilter === 'all' || rowType.toLowerCase().includes(currentFilter.toLowerCase()));
                const matchesSearch = !searchQuery || 
                                      tipe.includes(searchQuery) || 
                                      ukuran.includes(searchQuery) || 
                                      fasilitas.includes(searchQuery) ||
                                      harga.includes(searchQuery);

                if (matchesType && matchesSearch) {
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

        window.resetKamarFilters = function () {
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
