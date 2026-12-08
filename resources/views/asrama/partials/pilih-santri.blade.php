@php($santriTersedia = $santriTersedia ?? collect())

<!--begin::Input group-->
<div class="fv-row mb-7">
    <label class="fw-semibold fs-6 mb-2">Pilih dari Data Santri</label>
    <select class="form-select pilih-santri" name="santri_id" data-control="select2"
        data-hide-search="false" data-placeholder="Cari santri (opsional)">
        <option></option>
        @foreach ($santriTersedia as $pilihan)
        <option value="{{ $pilihan->id }}"
            data-nokartu="{{ $pilihan->nokartu }}"
            data-nis="{{ $pilihan->nis }}"
            data-nama="{{ $pilihan->nama }}"
            data-daerah="{{ $pilihan->asrama?->daerah_id }}"
            data-asrama="{{ $pilihan->asrama_id }}">
            {{ $pilihan->nama }} - {{ $pilihan->nis }}{{ $pilihan->asrama ? ' (' . $pilihan->asrama->asrama . ')' : '' }}
        </option>
        @endforeach
    </select>
    <div class="form-text">Pilih santri yang sudah terdaftar untuk diangkat, isian di bawah akan terisi otomatis.</div>
</div>
<!--end::Input group-->
