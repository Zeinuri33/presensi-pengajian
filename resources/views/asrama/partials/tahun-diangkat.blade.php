@php
    $santri = $santri ?? null;
    $horizontal = $horizontal ?? false;
@endphp

<!--begin::Input group-->
<div @class(['row mb-6 field-tahun-diangkat' => $horizontal, 'fv-row mb-7 field-tahun-diangkat' => ! $horizontal])>
    <label @class(['fw-semibold fs-6 mb-2', 'col-lg-4 col-form-label' => $horizontal])>Tahun Diangkat</label>
    <div @class(['col-lg-8 fv-row' => $horizontal])>
        <input type="number" name="tahun_diangkat" class="form-control" placeholder="{{ date('Y') }}"
            min="1900" max="{{ date('Y') + 1 }}"
            value="{{ old('tahun_diangkat', $santri->tahun_diangkat ?? '') }}"/>
    </div>
</div>
<!--end::Input group-->
