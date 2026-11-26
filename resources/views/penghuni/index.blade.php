@extends('layouts.app')

@section('title', 'Data Penghuni Kos - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="breadcrumb-custom">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
                <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
                <span>Penghuni</span>
            </div>
            <h1 class="page-title">Manajemen Penghuni Kos</h1>
            <p class="page-subtitle mb-0">Kelola informasi penghuni kos, nomor kontak darurat, serta penempatan kamar secara terintegrasi.</p>
        </div>
        <div>
            <a href="{{ route('penghuni.create') }}" class="btn-primary-custom">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Penghuni Baru</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards -->
    @php
        $totalPenghuni = $penghunis->count();
        $assignedKamar = $penghunis->whereNotNull('kamar')->where('kamar', '!=', '')->count();
        $unassignedKamar = $totalPenghuni - $assignedKamar;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Penghuni</div>
                    <div class="stat-value text-primary">{{ $totalPenghuni }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-users me-1 text-primary"></i> Penghuni terdaftar di kos</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-id-card"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Terpasang Kamar</div>
                    <div class="stat-value text-success">{{ $assignedKamar }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-door-open me-1 text-success"></i> Memiliki alokasi kamar aktif</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-bed"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Belum Alokasi Kamar</div>
                    <div class="stat-value text-secondary">{{ $unassignedKamar }}</div>
                    <div class="stat-hint"><i class="fa-solid fa-circle-info me-1 text-secondary"></i> Kamar belum ditentukan</div>
                </div>
                <div class="stat-icon-wrapper stat-icon-slate">
                    <i class="fa-solid fa-user-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card with Toolbar -->
    <div class="custom-card">
        <!-- Card Toolbar: Search & Room Allocation Filters -->
        <div class="custom-card-header">
            <div class="filter-tab-group" id="penghuniFilterTabs">
                <button type="button" class="filter-tab-btn active" data-filter="all">Semua ({{ $totalPenghuni }})</button>
                <button type="button" class="filter-tab-btn" data-filter="assigned">Ada Kamar ({{ $assignedKamar }})</button>
                <button type="button" class="filter-tab-btn" data-filter="unassigned">Belum Ada Kamar ({{ $unassignedKamar }})</button>
            </div>

            <div class="search-input-group">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="penghuniSearchInput" class="form-control" placeholder="Cari nama, NIK, pekerjaan, telepon...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="custom-table" id="penghuniTable">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">No</th>
                        <th style="width: 25%;">Profil Penghuni & NIK</th>
                        <th style="width: 15%;">Pekerjaan</th>
                        <th style="width: 16%;">Kontak Telepon</th>
                        <th style="width: 14%;">Kamar</th>
                        <th>Kontak Darurat</th>
                        <th style="width: 100px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penghunis as $index => $penghuni)
                        @php
                            $words = explode(' ', trim($penghuni->nama));
                            $initials = '';
                            foreach (array_slice($words, 0, 2) as $w) {
                                $initials .= strtoupper(substr($w, 0, 1));
                            }
                            $initials = $initials ?: 'P';
                            $cleanPhone = preg_replace('/[^0-9]/', '', $penghuni->hp);
                            if (str_starts_with($cleanPhone, '0')) {
                                $cleanPhone = '62' . substr($cleanPhone, 1);
                            }
                            $hasKamar = !empty($penghuni->kamar);
                        @endphp
                        <tr class="penghuni-row" data-has-kamar="{{ $hasKamar ? 'assigned' : 'unassigned' }}">
                            <td class="text-center text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="staff-initials-avatar">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark search-target-nama">{{ $penghuni->nama }}</div>
                                        <span class="badge bg-light text-muted border font-monospace py-0 px-1 search-target-ktp" style="font-size: 0.75rem;">
                                            <i class="fa-regular fa-id-card me-1"></i>{{ $penghuni->ktp }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 search-target-pekerjaan">
                                    <i class="fa-solid fa-briefcase text-muted me-1"></i>{{ $penghuni->pekerjaan }}
                                </span>
                            </td>
                            <td>
                                <div class="contact-cell">
                                    <span class="contact-number search-target-hp small">{{ $penghuni->hp }}</span>
                                    @if(!empty($cleanPhone))
                                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" class="wa-link" title="Chat WhatsApp Penghuni">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($hasKamar)
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1 search-target-kamar">
                                        <i class="fa-solid fa-door-closed me-1"></i>{{ $penghuni->kamar }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1 search-target-kamar">
                                        <em>Belum ada</em>
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark search-target-kd-nama">{{ $penghuni->kd_nama }}</div>
                                <div class="text-muted small search-target-kd-hp" style="font-size: 0.75rem;">
                                    {{ $penghuni->kd_hp }} <span class="badge bg-light text-secondary border py-0 px-1">{{ $penghuni->kd_hubungan }}</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="action-buttons-group">
                                    <a href="{{ route('penghuni.edit', $penghuni) }}" class="btn-action-edit" title="Ubah Data">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('penghuni.destroy', $penghuni) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data penghuni {{ addslashes($penghuni->nama) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-delete" title="Hapus Data">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state-card">
                                    <div class="empty-state-icon">
                                        <i class="fa-solid fa-users-slash"></i>
                                    </div>
                                    <h5 class="empty-state-title">Belum Ada Data Penghuni</h5>
                                    <p class="empty-state-description">Daftarkan penghuni kos pertama Anda untuk mulai mengelola sewa kamar.</p>
                                    <a href="{{ route('penghuni.create') }}" class="btn-primary-custom">
                                        <i class="fa-solid fa-plus"></i> Tambah Penghuni Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Matching Filter Message (Dynamic) -->
        <div id="noMatchPenghuni" class="empty-state-card d-none">
            <div class="empty-state-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h5 class="empty-state-title">Penghuni Tidak Ditemukan</h5>
            <p class="empty-state-description">Tidak ditemukan penghuni yang cocok dengan kata kunci atau filter yang Anda pilih.</p>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetPenghuniFilters()">
                <i class="fa-solid fa-rotate-left me-1"></i> Reset Pencarian
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('penghuniSearchInput');
        const filterBtns = document.querySelectorAll('#penghuniFilterTabs .filter-tab-btn');
        const rows = document.querySelectorAll('.penghuni-row');
        const noMatchMsg = document.getElementById('noMatchPenghuni');
        const table = document.getElementById('penghuniTable');

        let currentFilter = 'all';
        let searchQuery = '';

        function filterTable() {
            let visibleCount = 0;

            rows.forEach(row => {
                const hasKamar = row.getAttribute('data-has-kamar');
                const nama = row.querySelector('.search-target-nama')?.textContent.toLowerCase() || '';
                const ktp = row.querySelector('.search-target-ktp')?.textContent.toLowerCase() || '';
                const pekerjaan = row.querySelector('.search-target-pekerjaan')?.textContent.toLowerCase() || '';
                const hp = row.querySelector('.search-target-hp')?.textContent.toLowerCase() || '';
                const kamar = row.querySelector('.search-target-kamar')?.textContent.toLowerCase() || '';
                const kdNama = row.querySelector('.search-target-kd-nama')?.textContent.toLowerCase() || '';

                const matchesStatus = (currentFilter === 'all' || hasKamar === currentFilter);
                const matchesSearch = !searchQuery || 
                                      nama.includes(searchQuery) || 
                                      ktp.includes(searchQuery) || 
                                      pekerjaan.includes(searchQuery) || 
                                      hp.includes(searchQuery) || 
                                      kamar.includes(searchQuery) || 
                                      kdNama.includes(searchQuery);

                if (matchesStatus && matchesSearch) {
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

        window.resetPenghuniFilters = function () {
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
