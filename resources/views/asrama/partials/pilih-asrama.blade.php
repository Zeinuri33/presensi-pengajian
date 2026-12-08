@php
    $santri = $santri ?? null;
    $horizontal = $horizontal ?? false;
    $daerahTerpilih = old('filter_daerah', $santri?->asrama?->daerah_id);
    $asramaTerpilih = old('asrama_id', $santri->asrama_id ?? null);
@endphp

<!--begin::Input group-->
<div @class(['row mb-6' => $horizontal, 'fv-row mb-7' => ! $horizontal])>
    <label @class(['fw-semibold fs-6 mb-2', 'col-lg-4 col-form-label' => $horizontal])>Daerah</label>
    <div @class(['col-lg-8 fv-row' => $horizontal])>
        <select class="form-select filter-daerah" name="filter_daerah" data-control="select2"
            data-hide-search="false" data-placeholder="Pilih Daerah">
            <option></option>
            @foreach ($daerah as $itemDaerah)
            <option value="{{ $itemDaerah->id }}"
                {{ (string) $daerahTerpilih === (string) $itemDaerah->id ? 'selected' : '' }}>
                {{ $itemDaerah->nama_daerah }}
            </option>
            @endforeach
        </select>
    </div>
</div>
<!--end::Input group-->
<!--begin::Input group-->
<div @class(['row mb-6' => $horizontal, 'fv-row mb-7' => ! $horizontal])>
    <label @class(['required fw-semibold fs-6 mb-2', 'col-lg-4 col-form-label' => $horizontal])>Asrama</label>
    <div @class(['col-lg-8 fv-row' => $horizontal])>
        <select class="form-select pilih-asrama" name="asrama_id" required>
            <option value="">Pilih Asrama</option>
            @foreach ($asrama as $kamar)
            <option value="{{ $kamar->id }}" data-daerah="{{ $kamar->daerah_id }}"
                {{ (string) $asramaTerpilih === (string) $kamar->id ? 'selected' : '' }}>
                {{ $kamar->asrama . '-' . $kamar->kode }}
            </option>
            @endforeach
        </select>
    </div>
</div>
<!--end::Input group-->
