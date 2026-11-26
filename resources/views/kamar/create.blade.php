@extends('layouts.app')

@section('title', 'Tambah Kamar Baru - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb -->
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('kamar.index') }}">Kamar</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Tambah Kamar</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="custom-card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header-flex p-4 border-bottom" style="background: #f8fafc;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-wrapper stat-icon-blue" style="width: 44px; height: 44px; font-size: 1.15rem;">
                            <i class="fa-solid fa-door-open"></i>
                        </div>
                        <div>
                            <h2 class="card-title-text mb-0 fs-5">Form Tambah Kamar Kos</h2>
                            <p class="card-subtitle-text mb-0 small">Lengkapi informasi unit kamar baru untuk disewakan kepada calon penghuni.</p>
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

                    <form action="{{ route('kamar.store') }}" method="POST" id="kamarForm">
                        @csrf

                        <!-- Section: Identitas & Spesifikasi Kamar -->
                        <div class="mb-4">
                            <label class="form-label-custom mb-1" for="tipe_kamar">
                                Tipe / Nama Kamar <span class="required-mark">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control-custom" 
                                   id="tipe_kamar" 
                                   name="tipe_kamar" 
                                   value="{{ old('tipe_kamar') }}" 
                                   placeholder="Contoh: Reguler Single / VIP AC / Deluxe Suite" 
                                   required>
                            
                            <!-- Preset Chips for quick selection -->
                            <div class="d-flex flex-wrap align-items-center gap-1 mt-2">
                                <span class="text-muted small me-1">Pilihan cepat:</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setTipeKamar('Reguler Single')">Reguler Single</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setTipeKamar('Reguler Double')">Reguler Double</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setTipeKamar('VIP AC')">VIP AC</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill small" onclick="setTipeKamar('Deluxe Suite')">Deluxe Suite</button>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <!-- Ukuran Ruangan -->
                            <div class="col-md-6">
                                <label class="form-label-custom mb-1" for="ukuran">
                                    Ukuran Ruangan <span class="required-mark">*</span>
                                </label>
                                <div class="position-relative">
                                    <input type="text" 
                                           class="form-control-custom" 
                                           id="ukuran" 
                                           name="ukuran" 
                                           value="{{ old('ukuran') }}" 
                                           placeholder="Contoh: 3 x 4 m" 
                                           required>
                                </div>
                                <div class="form-text small text-muted">Contoh penulisan: <code>3 x 3 m</code> atau <code>4 x 5 m</code>.</div>
                            </div>

                            <!-- Tarif Sewa Bulanan -->
                            <div class="col-md-6">
                                <label class="form-label-custom mb-1" for="harga">
                                    Tarif Sewa per Bulan <span class="required-mark">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border fw-semibold">Rp</span>
                                    <input type="number" 
                                           class="form-control-custom" 
                                           id="harga" 
                                           name="harga" 
                                           value="{{ old('harga') }}" 
                                           min="0" 
                                           step="10000" 
                                           placeholder="850000" 
                                           required>
                                </div>
                                <div class="form-text small text-muted">Masukkan angka nominal tanpa titik atau koma.</div>
                            </div>
                        </div>

                        <!-- Fasilitas Kamar -->
                        <div class="mb-4">
                            <label class="form-label-custom mb-1" for="fasilitas">
                                Fasilitas Kamar <span class="required-mark">*</span>
                            </label>
                            
                            <!-- Quick add facility buttons -->
                            <div class="p-3 mb-2 rounded bg-light border">
                                <span class="small fw-semibold text-secondary d-block mb-2">
                                    <i class="fa-solid fa-wand-magic-sparkles text-primary me-1"></i> Klik untuk menambahkan fasilitas:
                                </span>
                                <div class="d-flex flex-wrap gap-1">
                                    @php
                                        $presetFasilitas = [
                                            'AC 1 PK', 'Kasur Springbed', 'Kamar Mandi Dalam', 'Kamar Mandi Luar',
                                            'WiFi Cepat', 'Lemari Pakaian', 'Meja & Kursi Belajar', 'Water Heater',
                                            'Balkon Pribadi', 'Smart TV', 'Kulkas Mini', 'Jendela Luar'
                                        ];
                                    @endphp
                                    @foreach($presetFasilitas as $f)
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary py-1 px-2 rounded-pill small" 
                                                onclick="addFacility('{{ $f }}')">
                                            + {{ $f }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <textarea class="form-control-custom" 
                                      id="fasilitas" 
                                      name="fasilitas" 
                                      rows="4" 
                                      placeholder="Ketik rincian fasilitas atau gunakan tombol fasilitas di atas..." 
                                      required>{{ old('fasilitas') }}</textarea>
                            <div class="form-text small text-muted">Pisahkan setiap fasilitas dengan tanda koma ( , ).</div>
                        </div>

                        <!-- Form Action Buttons -->
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
                                <i class="fa-solid fa-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn-primary-custom px-4 py-2">
                                <i class="fa-solid fa-check"></i>
                                <span>Simpan Kamar Baru</span>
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
    function setTipeKamar(nama) {
        document.getElementById('tipe_kamar').value = nama;
    }

    function addFacility(facility) {
        const textarea = document.getElementById('fasilitas');
        let current = textarea.value.trim();
        if (current === '') {
            textarea.value = facility;
        } else {
            // Check if already present
            let items = current.split(',').map(s => s.trim().toLowerCase());
            if (!items.includes(facility.toLowerCase())) {
                textarea.value = current + ', ' + facility;
            }
        }
        textarea.focus();
    }
</script>
@endpush
@endsection
