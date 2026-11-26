@extends('layouts.app')

@section('title', 'Ubah Data Penghuni - Kos Management')

@section('content')
<div class="container-xl">
    <!-- Breadcrumb -->
    <div class="breadcrumb-custom mb-3">
        <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house-chimney me-1"></i> Dashboard</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('penghuni.index') }}">Penghuni</a>
        <span class="breadcrumb-separator"><i class="fa-solid fa-chevron-right"></i></span>
        <span>Ubah Penghuni: {{ $penghuni->nama }}</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="custom-card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header-flex p-4 border-bottom" style="background: #f8fafc;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="user-avatar-circle" style="width: 44px; height: 44px; font-size: 1.1rem;">
                            {{ strtoupper(substr($penghuni->nama, 0, 2)) }}
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h2 class="card-title-text mb-0 fs-5">Form Ubah Data Penghuni</h2>
                                <span class="badge bg-light text-dark border">{{ $penghuni->ktp }}</span>
                            </div>
                            <p class="card-subtitle-text mb-0 small">Perbarui data diri, penempatan kamar, atau kontak darurat penghuni.</p>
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

                    <form action="{{ route('penghuni.update', $penghuni) }}" method="POST" id="penghuniEditForm">
                        @csrf
                        @method('PUT')

                        <!-- SECTION 1: IDENTITAS PRIBADI -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 pb-2 border-bottom mb-3">
                                <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">1</div>
                                <h5 class="fw-bold text-dark mb-0 fs-6">Data Pribadi Penghuni</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label-custom mb-1">
                                        Nama Lengkap <span class="required-mark">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control-custom" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama', $penghuni->nama) }}" 
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <label for="ktp" class="form-label-custom mb-0">
                                            Nomor KTP / NIK <span class="required-mark">*</span>
                                        </label>
                                        <span class="text-muted small" id="ktpCounter">16/16 digit</span>
                                    </div>
                                    <input type="text" 
                                           class="form-control-custom font-monospace" 
                                           id="ktp" 
                                           name="ktp" 
                                           value="{{ old('ktp', $penghuni->ktp) }}" 
                                           inputmode="numeric" 
                                           maxlength="16" 
                                           oninput="updateKtpCounter(this)" 
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label for="pekerjaan" class="form-label-custom mb-1">
                                        Pekerjaan / Status <span class="required-mark">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control-custom" 
                                           id="pekerjaan" 
                                           name="pekerjaan" 
                                           value="{{ old('pekerjaan', $penghuni->pekerjaan) }}" 
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label for="hp" class="form-label-custom mb-1">
                                        Nomor Telepon / WhatsApp <span class="required-mark">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border">
                                            <i class="fa-brands fa-whatsapp text-success"></i>
                                        </span>
                                        <input type="tel" 
                                               class="form-control-custom" 
                                               id="hp" 
                                               name="hp" 
                                               value="{{ old('hp', $penghuni->hp) }}" 
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: ALOKASI UNIT KAMAR -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 pb-2 border-bottom mb-3">
                                <div class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">2</div>
                                <h5 class="fw-bold text-dark mb-0 fs-6">Penempatan Unit Kamar</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="kamar" class="form-label-custom mb-1">
                                        Pilih Unit Kamar
                                    </label>
                                    @if(isset($kamars) && $kamars->count() > 0)
                                        <select class="form-select-custom py-2" id="kamar" name="kamar">
                                            <option value="">-- Tanpa Alokasi / Kamar Khusus --</option>
                                            @foreach($kamars as $k)
                                                @php
                                                    $val = "Kamar #{$k->id} ({$k->tipe_kamar})";
                                                @endphp
                                                <option value="{{ $val }}" @selected(old('kamar', $penghuni->kamar) == $val)>
                                                    Unit #{{ $k->id }} &bull; {{ $k->tipe_kamar }} &bull; Ukuran {{ $k->ukuran }} &bull; Rp {{ number_format($k->harga, 0, ',', '.') }}/bln
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="text" class="form-control-custom" id="kamar" name="kamar" value="{{ old('kamar', $penghuni->kamar) }}">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: KONTAK DARURAT (EMERGENCY) -->
                        <div class="p-3 rounded mb-4" style="background: #fffbf0; border: 1px solid #fde68a;">
                            <div class="d-flex align-items-center gap-2 pb-2 border-bottom mb-3" style="border-color: #fde68a !important;">
                                <div class="badge bg-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">3</div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-0 fs-6">
                                        <i class="fa-solid fa-phone-volume text-danger me-1"></i> Kontak Darurat (Emergency Contact)
                                    </h5>
                                    <span class="text-muted small">Pihak yang dapat dihubungi saat situasi darurat.</span>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="kd_nama" class="form-label-custom mb-1">
                                        Nama Kontak Darurat <span class="required-mark">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control-custom bg-white" 
                                           id="kd_nama" 
                                           name="kd_nama" 
                                           value="{{ old('kd_nama', $penghuni->kd_nama) }}" 
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label for="kd_hubungan" class="form-label-custom mb-1">
                                        Hubungan Keluarga <span class="required-mark">*</span>
                                    </label>
                                    <select class="form-select-custom bg-white" id="kd_hubungan" name="kd_hubungan" required>
                                        @foreach (['Orang Tua', 'Saudara Kandung', 'Wali', 'Lainnya'] as $rel)
                                            <option value="{{ $rel }}" @selected(old('kd_hubungan', $penghuni->kd_hubungan) == $rel)>{{ $rel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="kd_hp" class="form-label-custom mb-1">
                                        Nomor Telepon Darurat <span class="required-mark">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white text-muted border">
                                            <i class="fa-solid fa-phone-flip text-danger"></i>
                                        </span>
                                        <input type="tel" 
                                               class="form-control-custom bg-white" 
                                               id="kd_hp" 
                                               name="kd_hp" 
                                               value="{{ old('kd_hp', $penghuni->kd_hp) }}" 
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Action Buttons -->
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <a href="{{ route('penghuni.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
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
    function updateKtpCounter(input) {
        const counter = document.getElementById('ktpCounter');
        const len = input.value.length;
        counter.textContent = len + '/16 digit';
        if (len === 16) {
            counter.className = 'text-success small fw-bold';
        } else {
            counter.className = 'text-muted small';
        }
    }
</script>
@endpush
@endsection
