@extends('layouts.app')

@section('title', 'Ubah Data Aset - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb -->
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('aset.index') }}">Aset</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Ubah Aset: {{ $aset->kode }}</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header-flex p-4 border-bottom" style="background: #f8fafc;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-wrapper stat-icon-amber" style="width: 44px; height: 44px; font-size: 1.15rem;">
                            <i class="fa-solid fa-pencil"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h2 class="card-title-text mb-0 fs-5">Form Ubah Data Aset</h2>
                                <span class="badge bg-secondary bg-opacity-10 text-dark border font-monospace px-2">{{ $aset->kode }}</span>
                            </div>
                            <p class="card-subtitle-text mb-0 small">Perbarui data spesifikasi, lokasi, atau kondisi fisik barang inventaris.</p>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-4">
                    @if ($errors->any())
                        <div class="alert-custom alert-custom-danger mb-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <strong>Periksa kembali isian formulir:</strong>
                            </div>
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('aset.update', $aset) }}" method="POST" id="asetEditForm">
                        @csrf
                        @method('PUT')

                        <!-- SECTION 1: INFORMASI BARANG -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 pb-2 border-bottom mb-3">
                                <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">1</div>
                                <h5 class="fw-bold text-dark mb-0 fs-6">Informasi Barang Inventaris</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="nama" class="form-label-custom mb-1">
                                        Nama Barang <span class="required-mark">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control-custom" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama', $aset->nama_barang) }}" 
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom mb-1">
                                        Kategori Aset <span class="required-mark">*</span>
                                    </label>
                                    <div class="d-flex gap-2">
                                        @foreach (['Elektronik' => 'fa-tv', 'Furnitur' => 'fa-couch', 'Lainnya' => 'fa-box'] as $cat => $icon)
                                            <label class="flex-fill p-2 rounded border text-center cursor-pointer category-card" style="cursor: pointer;">
                                                <input type="radio" 
                                                       name="kategori" 
                                                       value="{{ $cat }}" 
                                                       class="d-none" 
                                                       @checked(old('kategori', $aset->kategori) == $cat)
                                                       onchange="highlightCategory(this)">
                                                <i class="fa-solid {{ $icon }} d-block mb-1 text-primary"></i>
                                                <span class="small fw-semibold text-dark">{{ $cat }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label for="merek" class="form-label-custom mb-1">Merek / Seri</label>
                                    <input type="text" 
                                           class="form-control-custom" 
                                           id="merek" 
                                           name="merek" 
                                           value="{{ old('merek', $aset->merek) }}">
                                </div>

                                <div class="col-md-3">
                                    <label for="jumlah" class="form-label-custom mb-1">
                                        Jumlah Unit <span class="required-mark">*</span>
                                    </label>
                                    <input type="number" 
                                           class="form-control-custom" 
                                           id="jumlah" 
                                           name="jumlah" 
                                           value="{{ old('jumlah', $aset->jumlah) }}" 
                                           min="1" 
                                           required>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: LOKASI & KONDISI FISIK -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 pb-2 border-bottom mb-3">
                                <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">2</div>
                                <h5 class="fw-bold text-dark mb-0 fs-6">Penempatan & Kondisi Fisik</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="lokasi" class="form-label-custom mb-1">Lokasi Penempatan</label>
                                    @if(isset($kamars) && $kamars->count() > 0)
                                        <input type="text" 
                                               class="form-control-custom" 
                                               id="lokasi" 
                                               name="lokasi" 
                                               list="lokasiOptions" 
                                               value="{{ old('lokasi', $aset->lokasi) }}">
                                        <datalist id="lokasiOptions">
                                            <option value="Dapur Bersama"></option>
                                            <option value="Lobi Utama"></option>
                                            <option value="Gudang Inventaris"></option>
                                            <option value="Area Parkir"></option>
                                            @foreach($kamars as $km)
                                                <option value="Unit #{{ $km->id }} ({{ $km->tipe_kamar }})"></option>
                                            @endforeach
                                        </datalist>
                                    @else
                                        <input type="text" class="form-control-custom" id="lokasi" name="lokasi" value="{{ old('lokasi', $aset->lokasi) }}">
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom mb-1">
                                        Kondisi Fisik <span class="required-mark">*</span>
                                    </label>
                                    <div class="d-flex gap-2">
                                        @foreach ([
                                            'Baik' => ['color' => '#10b981', 'bg' => '#ecfdf5', 'icon' => 'fa-circle-check'],
                                            'Cukup' => ['color' => '#f59e0b', 'bg' => '#fffbeb', 'icon' => 'fa-wrench'],
                                            'Rusak' => ['color' => '#ef4444', 'bg' => '#fef2f2', 'icon' => 'fa-triangle-exclamation']
                                        ] as $cond => $meta)
                                            <label class="flex-fill p-2 rounded border text-center cursor-pointer condition-card" style="cursor: pointer;">
                                                <input type="radio" 
                                                       name="kondisi" 
                                                       value="{{ $cond }}" 
                                                       class="d-none" 
                                                       @checked(old('kondisi', $aset->kondisi) == $cond)
                                                       onchange="highlightCondition(this)">
                                                <i class="fa-solid {{ $meta['icon'] }} d-block mb-1" style="color: {{ $meta['color'] }};"></i>
                                                <span class="small fw-semibold text-dark">{{ $cond }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="catatan" class="form-label-custom mb-1">Catatan Tambahan</label>
                                    <textarea class="form-control-custom" 
                                              id="catatan" 
                                              name="catatan" 
                                              rows="3">{{ old('catatan', $aset->catatan) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Form Action Buttons -->
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <a href="{{ route('aset.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
                                <i class="fa-solid fa-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn-primary-custom px-4 py-2">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function highlightCategory(radio) {
        document.querySelectorAll('.category-card').forEach(el => {
            el.style.borderColor = '#e2e8f0';
            el.style.backgroundColor = '#ffffff';
        });
        const parent = radio.closest('.category-card');
        if (parent) {
            parent.style.borderColor = 'var(--brand-blue)';
            parent.style.backgroundColor = 'var(--brand-blue-subtle)';
        }
    }

    function highlightCondition(radio) {
        document.querySelectorAll('.condition-card').forEach(el => {
            el.style.borderColor = '#e2e8f0';
            el.style.backgroundColor = '#ffffff';
        });
        const parent = radio.closest('.condition-card');
        if (parent) {
            if (radio.value === 'Baik') {
                parent.style.borderColor = '#10b981';
                parent.style.backgroundColor = '#ecfdf5';
            } else if (radio.value === 'Cukup') {
                parent.style.borderColor = '#f59e0b';
                parent.style.backgroundColor = '#fffbeb';
            } else {
                parent.style.borderColor = '#ef4444';
                parent.style.backgroundColor = '#fef2f2';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const checkedCat = document.querySelector('input[name="kategori"]:checked');
        if (checkedCat) highlightCategory(checkedCat);

        const checkedCond = document.querySelector('input[name="kondisi"]:checked');
        if (checkedCond) highlightCondition(checkedCond);
    });
</script>
@endpush
@endsection
