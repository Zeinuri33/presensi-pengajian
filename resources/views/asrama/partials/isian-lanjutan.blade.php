@php($santri = $santri ?? null)

<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Tempat Lahir</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="tempat_lahir" class="form-control" placeholder="Tempat lahir"
            value="{{ old('tempat_lahir', $santri->tempat_lahir ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Wali</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="wali" class="form-control" placeholder="Nama wali"
            value="{{ old('wali', $santri->wali ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Tahun Masuk</label>
    <div class="col-lg-8 fv-row">
        <input type="number" name="tahun_masuk" class="form-control" placeholder="{{ date('Y') }}"
            min="1900" max="{{ date('Y') + 1 }}"
            value="{{ old('tahun_masuk', $santri->tahun_masuk ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Section - Alamat-->
<div class="d-flex align-items-center mb-5">
    <h3 class="fw-bold fs-5 mb-0">Alamat</h3>
    <span class="text-muted fs-7 ms-3">Desa, kecamatan, kabupaten, dan provinsi</span>
</div>
<!--end::Section - Alamat-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Desa</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="desa" class="form-control" placeholder="Desa/Kelurahan"
            value="{{ old('desa', $santri->desa ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Kecamatan</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="kecamatan" class="form-control" placeholder="Kecamatan"
            value="{{ old('kecamatan', $santri->kecamatan ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Kabupaten</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="kabupaten" class="form-control" placeholder="Kabupaten/Kota"
            value="{{ old('kabupaten', $santri->kabupaten ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Provinsi</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="provinsi" class="form-control" placeholder="Provinsi"
            value="{{ old('provinsi', $santri->provinsi ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Section - Pendidikan-->
<div class="d-flex align-items-center mb-5 mt-3">
    <h3 class="fw-bold fs-5 mb-0">Pendidikan</h3>
    <span class="text-muted fs-7 ms-3">Pendidikan pada waktu pagi, sore, dan malam</span>
</div>
<!--end::Section - Pendidikan-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Pendidikan Pagi</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="pagi" class="form-control" placeholder="Pendidikan waktu pagi"
            value="{{ old('pagi', $santri->pagi ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Pendidikan Sore</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="sore" class="form-control" placeholder="Pendidikan waktu sore"
            value="{{ old('sore', $santri->sore ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">Pendidikan Malam</label>
    <div class="col-lg-8 fv-row">
        <input type="text" name="malam" class="form-control" placeholder="Pendidikan waktu malam"
            value="{{ old('malam', $santri->malam ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
