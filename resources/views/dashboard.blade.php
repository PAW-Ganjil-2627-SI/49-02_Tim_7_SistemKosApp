@extends('layouts.app')

@section('title', 'Dashboard - Kos Management System')

@section('content')
<div class="container-xl">
    <!-- Header Section with Breadcrumb & Quick Actions -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="breadcrumb-custom mb-1">
                <span><i class="fa-solid fa-house-chimney me-1 text-primary"></i> Dashboard</span>
                <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="text-muted">Operasional</span>
            </div>
            <h1 class="page-title mb-1">Dashboard Kos Management</h1>
            <p class="page-subtitle mb-0">Selamat Datang kembali, <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>! Pantau kondisi kamar, penghuni, staf, dan aset kos Anda.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('kamar.create') }}" class="btn-primary-custom" style="padding: 0.55rem 1rem;">
                <i class="fa-solid fa-door-open"></i>
                <span>+ Kamar Baru</span>
            </a>
            <a href="{{ route('penghuni.create') }}" class="btn btn-sm text-white fw-semibold d-inline-flex align-items-center gap-2" style="padding: 0.55rem 1rem; border-radius: var(--radius-sm); background-color: #15803d; border: none;">
                <i class="fa-solid fa-user-plus"></i>
                <span>+ Penghuni Baru</span>
            </a>
            <a href="{{ route('aset.create') }}" class="btn btn-sm text-white fw-semibold d-inline-flex align-items-center gap-2" style="padding: 0.55rem 1rem; border-radius: var(--radius-sm); background-color: #b45309; border: none;">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>+ Aset Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 Core Metric KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Kamar -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Unit Kamar</div>
                    <div class="stat-value text-primary">{{ $totalKamar }}</div>
                    <div class="stat-hint">
                        <i class="fa-solid fa-door-closed text-primary me-1"></i>
                        <span>{{ $penghuniBerKamar }} unit terisi ({{ $totalKamar - $penghuniBerKamar }} kosong)</span>
                    </div>
                </div>
                <div class="stat-icon-wrapper stat-icon-blue">
                    <i class="fa-solid fa-hotel"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Penghuni -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Penghuni</div>
                    <div class="stat-value text-success">{{ $totalPenghuni }}</div>
                    <div class="stat-hint">
                        <i class="fa-solid fa-user-check text-success me-1"></i>
                        <span>Penghuni kos aktif</span>
                    </div>
                </div>
                <div class="stat-icon-wrapper stat-icon-green">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Housekeeper -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Staf Housekeeper</div>
                    <div class="stat-value text-dark">{{ $totalHousekeeper }}</div>
                    <div class="stat-hint">
                        <i class="fa-solid fa-circle-dot text-success me-1"></i>
                        <span>{{ $housekeeperAktif }} staf aktif bertugas</span>
                    </div>
                </div>
                <div class="stat-icon-wrapper stat-icon-slate">
                    <i class="fa-solid fa-broom"></i>
                </div>
            </div>
        </div>

        <!-- Card 4: Inventaris Aset -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Unit Aset</div>
                    <div class="stat-value text-dark">{{ $totalAset }}</div>
                    <div class="stat-hint">
                        @if($asetRusakAtauCukup > 0)
                            <span class="text-danger fw-medium"><i class="fa-solid fa-triangle-exclamation me-1"></i>{{ $asetRusakAtauCukup }} perlu perhatian</span>
                        @else
                            <span class="text-success"><i class="fa-solid fa-circle-check me-1"></i>Semua kondisi prima</span>
                        @endif
                    </div>
                </div>
                <div class="stat-icon-wrapper stat-icon-amber">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Executive Highlight Strip -->
    @php
        $occupancyRate = $totalKamar > 0 ? round(($penghuniBerKamar / $totalKamar) * 100) : 0;
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-7 col-lg-8">
            <div class="custom-card p-3 h-100 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3" style="background: #ffffff;">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon-wrapper stat-icon-amber" style="width: 46px; height: 46px; font-size: 1.25rem;">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Estimasi Potensi Omzet Bulanan</span>
                        <div class="d-flex align-items-baseline gap-2">
                            <span class="h4 fw-bold text-dark mb-0">Rp {{ number_format($potensiPendapatan, 0, ',', '.') }}</span>
                            <span class="text-muted small">/ bulan</span>
                        </div>
                    </div>
                </div>
                <div>
                    <a href="{{ route('kamar.index') }}" class="btn btn-outline-primary btn-sm px-3 fw-medium">
                        Rincian Tarif Kamar <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-5 col-lg-4">
            <div class="custom-card p-3 h-100 d-flex flex-column justify-content-between" style="background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stat-icon-wrapper stat-icon-green" style="width: 32px; height: 32px; font-size: 0.85rem;">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <span class="text-muted small fw-semibold text-uppercase" style="font-size: 0.75rem;">Tingkat Okupansi</span>
                    </div>
                    <span class="fw-bold text-success fs-5">{{ $occupancyRate }}%</span>
                </div>
                <div class="progress mb-2" style="height: 8px; border-radius: 4px; background-color: #f1f5f9;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $occupancyRate }}%;" aria-valuenow="{{ $occupancyRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="d-flex align-items-center justify-content-between text-muted small" style="font-size: 0.75rem;">
                    <span>{{ $penghuniBerKamar }} unit terisi</span>
                    <span>{{ $totalKamar - $penghuniBerKamar }} unit tersedia</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main 2-Column Content Layout -->
    <div class="row g-4 mb-4">
        <!-- Kolom Kiri: Kamar & Penghuni Terbaru -->
        <div class="col-lg-7">
            <!-- Panel 1: Daftar Unit Kamar -->
            <div class="custom-card mb-4">
                <div class="custom-card-header">
                    <div>
                        <h2 class="card-title-text mb-0 fs-6">
                            <i class="fa-solid fa-door-open text-primary me-2"></i>Daftar Unit Kamar Kos
                        </h2>
                        <p class="card-subtitle-text mb-0 small">Ketersediaan ukuran, fasilitas, dan tarif sewa</p>
                    </div>
                    <a href="{{ route('kamar.index') }}" class="btn btn-sm btn-outline-primary fw-medium px-3">
                        Kelola Kamar &rarr;
                    </a>
                </div>

                <div class="p-3">
                    <div class="row g-3">
                        @forelse ($kamarList as $km)
                            <div class="col-sm-6">
                                <div class="p-3 rounded border bg-light h-100 d-flex flex-column justify-content-between" style="background-color: #fafbfc !important;">
                                    <div>
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                            <div>
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1 mb-1 font-monospace" style="font-size: 0.7rem;">
                                                    Unit #{{ $km->id }}
                                                </span>
                                                <h5 class="fw-bold text-dark mb-0 fs-6">{{ $km->tipe_kamar }}</h5>
                                            </div>
                                            <span class="badge bg-secondary bg-opacity-10 text-dark border small" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-ruler-combined me-1 text-muted"></i>{{ $km->ukuran }}
                                            </span>
                                        </div>
                                        <div class="text-muted small mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.8125rem;">
                                            <i class="fa-solid fa-couch text-secondary me-1"></i>{{ $km->fasilitas }}
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                        <div class="fw-bold text-success fs-6">
                                            Rp {{ number_format($km->harga, 0, ',', '.') }}<span class="text-muted small fw-normal" style="font-size: 0.75rem;">/bln</span>
                                        </div>
                                        <a href="{{ route('kamar.edit', $km->id) }}" class="btn-action-edit" title="Edit Kamar">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4 text-muted">
                                <i class="fa-solid fa-door-closed fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada data kamar terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Panel 2: Penghuni Terbaru -->
            <div class="custom-card">
                <div class="custom-card-header">
                    <div>
                        <h2 class="card-title-text mb-0 fs-6">
                            <i class="fa-solid fa-users text-success me-2"></i>Penghuni Terbaru Terdaftar
                        </h2>
                        <p class="card-subtitle-text mb-0 small">Data diri, alokasi kamar, dan kontak darurat</p>
                    </div>
                    <a href="{{ route('penghuni.index') }}" class="btn btn-sm btn-outline-success fw-medium px-3">
                        Kelola Penghuni &rarr;
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="custom-table mb-0">
                        <thead>
                            <tr>
                                <th>Penghuni</th>
                                <th>Kamar</th>
                                <th>Kontak Telepon</th>
                                <th>Kontak Darurat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penghuniTerbaru as $p)
                                @php
                                    $pWords = explode(' ', trim($p->nama));
                                    $pInitials = '';
                                    foreach (array_slice($pWords, 0, 2) as $w) {
                                        $pInitials .= strtoupper(substr($w, 0, 1));
                                    }
                                    $pInitials = $pInitials ?: 'P';
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $p->hp);
                                    if (str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="staff-initials-avatar" style="width: 34px; height: 34px; font-size: 0.75rem;">
                                                {{ $pInitials }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $p->nama }}</div>
                                                <div class="text-muted small" style="font-size: 0.75rem;">{{ $p->pekerjaan }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($p->kamar)
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-door-closed me-1"></i>{{ $p->kamar }}
                                            </span>
                                        @else
                                            <span class="text-muted small"><em>Belum ada</em></span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="contact-cell">
                                            <span class="contact-number small">{{ $p->hp }}</span>
                                            @if(!empty($cleanPhone))
                                                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" class="wa-link" title="Chat WhatsApp">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-medium text-dark">{{ $p->kd_nama }}</div>
                                        <div class="text-muted small" style="font-size: 0.75rem;">
                                            {{ $p->kd_hp }} <span class="badge bg-light text-secondary border py-0 px-1">{{ $p->kd_hubungan }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Belum ada penghuni terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Housekeeper & Monitoring Aset -->
        <div class="col-lg-5">
            <!-- Panel 3: Jadwal & Tim Housekeeper -->
            <div class="custom-card mb-4">
                <div class="custom-card-header">
                    <div>
                        <h2 class="card-title-text mb-0 fs-6">
                            <i class="fa-solid fa-broom text-primary me-2"></i>Staf Housekeeper
                        </h2>
                        <p class="card-subtitle-text mb-0 small">Pembagian area tugas & status harian</p>
                    </div>
                    <a href="{{ route('housekeepers.index') }}" class="btn btn-sm btn-outline-secondary fw-medium px-3">
                        Kelola &rarr;
                    </a>
                </div>

                <div class="p-3">
                    <div class="d-flex flex-column gap-3">
                        @forelse ($housekeeperList as $hk)
                            @php
                                $hkWords = explode(' ', trim($hk->nama));
                                $hkInitials = '';
                                foreach (array_slice($hkWords, 0, 2) as $w) {
                                    $hkInitials .= strtoupper(substr($w, 0, 1));
                                }
                                $hkInitials = $hkInitials ?: 'HK';
                                $hkPhone = preg_replace('/[^0-9]/', '', $hk->nomor_telepon);
                                if (str_starts_with($hkPhone, '0')) {
                                    $hkPhone = '62' . substr($hkPhone, 1);
                                }
                            @endphp
                            <div class="p-3 rounded border" style="background-color: #fafbfc;">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="staff-initials-avatar" style="width: 34px; height: 34px; font-size: 0.75rem; background: #f3f5f4; color: #4b5e59; border-color: #dce2df;">
                                            {{ $hkInitials }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $hk->nama }}</div>
                                            <div class="text-muted small" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-phone me-1"></i>{{ $hk->nomor_telepon }}
                                                @if(!empty($hkPhone))
                                                    <a href="https://wa.me/{{ $hkPhone }}" target="_blank" class="text-success ms-1"><i class="fa-brands fa-whatsapp"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @if($hk->status === 'Aktif')
                                        <span class="status-pill status-aktif">
                                            <span class="status-pill-dot"></span> Aktif
                                        </span>
                                    @elseif($hk->status === 'Cuti')
                                        <span class="status-pill status-cuti">
                                            <span class="status-pill-dot"></span> Cuti
                                        </span>
                                    @else
                                        <span class="status-pill status-nonaktif">
                                            <span class="status-pill-dot"></span> Nonaktif
                                        </span>
                                    @endif
                                </div>
                                <div class="small text-secondary mb-1" style="font-size: 0.8125rem;">
                                    <i class="fa-solid fa-map-pin text-primary me-1"></i><strong>Area:</strong> {{ $hk->area_penanganan }}
                                </div>
                                <div class="small text-muted" style="font-size: 0.8125rem;">
                                    <i class="fa-solid fa-clipboard-check text-success me-1"></i><strong>Tugas:</strong> {{ $hk->tugas_harian }}
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                Belum ada staf housekeeper terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Panel 4: Perhatian Inventaris & Aset -->
            <div class="custom-card">
                <div class="custom-card-header">
                    <div>
                        <h2 class="card-title-text mb-0 fs-6">
                            <i class="fa-solid fa-wrench text-warning me-2"></i>Inventaris Perlu Servis
                        </h2>
                        <p class="card-subtitle-text mb-0 small">Aset dalam kondisi Cukup atau Rusak</p>
                    </div>
                    <a href="{{ route('aset.index') }}" class="btn btn-sm btn-outline-secondary fw-medium px-3">
                        Semua Aset &rarr;
                    </a>
                </div>

                <div class="p-3">
                    @if($asetListPerluPerhatian->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach ($asetListPerluPerhatian as $item)
                                <div class="p-2 px-3 rounded border d-flex align-items-center justify-content-between" style="background: {{ $item->kondisi === 'Rusak' ? '#fef2f2' : '#fffbeb' }}; border-color: {{ $item->kondisi === 'Rusak' ? '#fecaca' : '#fde68a' }} !important;">
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $item->nama_barang }}</div>
                                        <div class="text-muted small" style="font-size: 0.75rem;">
                                            <span class="badge bg-secondary bg-opacity-25 text-dark font-monospace">{{ $item->kode }}</span> &bull; 
                                            <i class="fa-solid fa-location-dot me-1"></i>{{ $item->lokasi ?: 'Gudang' }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        @if($item->kondisi === 'Rusak')
                                            <span class="badge bg-danger">Rusak</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Cukup</span>
                                        @endif
                                        <a href="{{ route('aset.show', $item) }}" class="btn btn-sm btn-link p-0 d-block small text-decoration-none mt-1">
                                            Detail &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="stat-icon-wrapper stat-icon-green mx-auto mb-2" style="width: 44px; height: 44px;">
                                <i class="fa-solid fa-shield-check"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 fs-6">Semua Aset Prima!</h6>
                            <p class="text-muted small mb-0">Tidak ada barang inventaris yang rusak atau butuh perbaikan saat ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
