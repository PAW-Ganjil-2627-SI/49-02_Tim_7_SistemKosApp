@extends('layouts.app')

@section('title', 'Tambah Aset Baru - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb -->
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('aset.index') }}">Aset</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Tambah Aset</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header-flex p-4 border-bottom" style="background: #f8fafc;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-wrapper stat-icon-amber" style="width: 44px; height: 44px; font-size: 1.15rem;">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <div>
                            <h2 class="card-title-text mb-0 fs-5">Form Tambah Inventaris Aset Kos</h2>
                            <p class="card-subtitle-text mb-0 small">Catat perlengkapan, fasilitas, atau sarana kos untuk pemantauan berkala.</p>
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

                    <form action="{{ route('aset.store') }}" method="POST" id="asetForm">
                        @csrf

                        <!-- SECTION 1: INFORMASI BARANG -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 pb-2 border-bottom mb-3">
                                <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">1</div>
                                <h5 class="fw-bold text-dark mb-0 fs-6">Informasi Barang Inventaris</h5>
                            </div>

                            <div class="row g-3">
                                <!-- Nama Barang -->
                                <div class="col-12">
                                    <label for="nama" class="form-label-custom mb-1">
                                        Nama Barang <span class="required-mark">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control-custom" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama') }}" 
                                           placeholder="Contoh: AC Split 1 PK / Kasur Springbed Queen / Dispenser Galon" 
                                           required>
                                    
                                    <!-- Preset chips -->
                                    <div class="d-flex flex-wrap align-items-center gap-1 mt-2">
                                        <span class="text-muted small me-1">Saran:</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setBarang('AC Split 1 PK', 'Elektronik')">AC Split</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setBarang('Kasur Springbed', 'Furnitur')">Kasur</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setBarang('Lemari Pakaian 2 Pintu', 'Furnitur')">Lemari</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setBarang('Water Heater Listrik', 'Elektronik')">Water Heater</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setBarang('Dispenser Galon Bawah', 'Elektronik')">Dispenser</button>
                                    </div>
                                </div>

                                <!-- Kategori -->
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
                                                       @checked(old('kategori', 'Elektronik') == $cat)
                                                       onchange="highlightCategory(this)">
                                                <i class="fa-solid {{ $icon }} d-block mb-1 text-primary"></i>
                                                <span class="small fw-semibold text-dark">{{ $cat }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Merek -->
                                <div class="col-md-3">
                                    <label for="merek" class="form-label-custom mb-1">Merek / Seri</label>
                                    <input type="text" 
                                           class="form-control-custom" 
                                           id="merek" 
                                           name="merek" 
                                           value="{{ old('merek') }}" 
                                           placeholder="Daikin / LG / Informa">
                                </div>

                                <!-- Jumlah Unit -->
                                <div class="col-md-3">
                                    <label for="jumlah" class="form-label-custom mb-1">
                                        Jumlah Unit <span class="required-mark">*</span>
                                    </label>
                                    <input type="number" 
                                           class="form-control-custom" 
                                           id="jumlah" 
                                           name="jumlah" 
                                           value="{{ old('jumlah', 1) }}" 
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
                                <!-- Lokasi Penempatan -->
                                <div class="col-md-6">
                                    <label for="lokasi" class="form-label-custom mb-1">Lokasi Penempatan</label>
                                    @if(isset($kamars) && $kamars->count() > 0)
                                        <input type="text" 
                                               class="form-control-custom" 
                                               id="lokasi" 
                                               name="lokasi" 
                                               list="lokasiOptions" 
                                               value="{{ old('lokasi') }}" 
                                               placeholder="Ketik atau pilih lokasi...">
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
                                        <input type="text" class="form-control-custom" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Kamar 101 / Dapur Bersama">
                                    @endif
                                    <div class="form-text small text-muted">Bisa ditempatkan di kamar tertentu atau area fasilitas umum.</div>
                                </div>

                                <!-- Kondisi Fisik -->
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
                                            <label class="flex-fill p-2 rounded border text-center cursor-pointer condition-card" style="cursor: pointer; background: {{ old('kondisi', 'Baik') == $cond ? $meta['bg'] : '#ffffff' }}; border-color: {{ old('kondisi', 'Baik') == $cond ? $meta['color'] : '#e2e8f0' }} !important;">
                                                <input type="radio" 
                                                       name="kondisi" 
                                                       value="{{ $cond }}" 
                                                       class="d-none" 
                                                       @checked(old('kondisi', 'Baik') == $cond)
                                                       onchange="highlightCondition(this)">
                                                <i class="fa-solid {{ $meta['icon'] }} d-block mb-1" style="color: {{ $meta['color'] }};"></i>
                                                <span class="small fw-semibold text-dark">{{ $cond }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Catatan -->
                                <div class="col-12">
                                    <label for="catatan" class="form-label-custom mb-1">Catatan Tambahan (Opsional)</label>
                                    <textarea class="form-control-custom" 
                                              id="catatan" 
                                              name="catatan" 
                                              rows="3" 
                                              placeholder="Tuliskan nomor seri, riwayat pembelian, garansi, atau instruksi pemeliharaan...">{{ old('catatan') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Form Action Buttons -->
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <a href="{{ route('aset.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
                                <i class="fa-solid fa-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn-primary-custom px-4 py-2">
                                <i class="fa-solid fa-check"></i>
                                <span>Simpan Aset Baru</span>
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
    function setBarang(nama, kategori) {
        document.getElementById('nama').value = nama;
        const radios = document.getElementsByName('kategori');
        for (let r of radios) {
            if (r.value === kategori) {
                r.checked = true;
                highlightCategory(r);
                break;
            }
        }
    }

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

    // Init active states
    document.addEventListener('DOMContentLoaded', function() {
        const checkedCat = document.querySelector('input[name="kategori"]:checked');
        if (checkedCat) highlightCategory(checkedCat);

        const checkedCond = document.querySelector('input[name="kondisi"]:checked');
        if (checkedCond) highlightCondition(checkedCond);
    });
</script>
@endpush
@endsection
