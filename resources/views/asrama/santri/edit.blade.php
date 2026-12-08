@extends('layout.sidebar')
@section('konten')

<!--begin::Card-->
<div class="card mb-5 mb-xl-10">
    <!--begin::Card header-->
    <div class="card-header border-0" style="background-image: url('{{ asset('assets/media/ibrahimy/akses.png') }}'); background-size: cover; background-position: center; background-color: rgba(0,0,0,0.3); background-blend-mode: darken; color: white;">
        <div class="card-title m-0">
            <h3 class="fw-bold m-0 text-white">Edit Data Santri</h3>
        </div>
    </div>
    <!--end::Card header-->
    <!--begin::Content-->
    <div class="collapse show">
        <!--begin::Form-->
        <form class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate" method="POST" enctype="multipart/form-data" action="{{ route('santri.update', $santri->id) }}">
            @csrf
            @method('PUT')
            <!--begin::Card body-->
            <div class="card-body border-top p-9">
                <!--begin::Tabs-->
                <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-8" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_utama_santri_edit" role="tab">Data Utama</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_lanjutan_santri_edit" role="tab">Isian Lanjutan</a>
                    </li>
                </ul>
                <!--end::Tabs-->
                <div class="tab-content">
                <!--begin::Tab - Data Utama-->
                <div class="tab-pane fade show active" id="kt_tab_utama_santri_edit" role="tabpanel">
                <!--begin::Input group-->
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label fw-semibold fs-6">Foto</label>
                    <div class="col-lg-8 fv-row">
                        <div class="image-input image-input-outline image-input-placeholder" data-kt-image-input="true">
                            @if($santri->foto == null)
                            <div class="image-input-wrapper w-125px h-125px" style="background-image: url(assets/media/avatars/blank.png);"></div>
                            @else
                            <div class="image-input-wrapper w-125px h-125px" style="background-image: url({{ asset('/storage/kepalakamar/' . $santri->foto) }});"></div>
                            @endif
                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Upload Foto">
                                <i class="ki-outline ki-pencil fs-7"></i>
                                <input type="file" name="foto" id="foto" value="blank.png" accept=".png, .jpg, .jpeg">
                                <input type="hidden" name="avatar_remove" />
                            </label>
                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Foto">
                                <i class="ki-outline ki-cross fs-2"></i>
                            </span>
                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Hapus foto">
                                <i class="ki-outline ki-cross fs-2"></i>
                            </span>
                        </div>
                        <div class="form-text">File memiliki format: png, jpg, jpeg.</div>
                    </div>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label fw-semibold fs-6">NO. KTS(El-Santri)</label>
                    <div class="col-lg-8 fv-row">
                        <input type="text" name="nokartu" class="form-control" placeholder="Nomor Kartu Tanda Santri" value="{{ $santri->nokartu }}" autofocus/>
                    </div>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label fw-semibold fs-6 required">Nomor Induk Santri(NIS)</label>
                    <div class="col-lg-8 fv-row">
                        <input type="text" name="nis" class="form-control" placeholder="Nomor Induk Santri(NIS)" value="{{ $santri->nis }}" maxlength="10" required/>
                    </div>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label fw-semibold fs-6 required">Nama</label>
                    <div class="col-lg-8 fv-row">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Santri" value="{{ $santri->nama }}" required/>
                    </div>
                </div>
                <!--end::Input group-->
                @include('asrama.partials.pilih-asrama', ['santri' => $santri, 'horizontal' => true])
                </div>
                <!--end::Tab - Data Utama-->
                <!--begin::Tab - Isian Lanjutan-->
                <div class="tab-pane fade" id="kt_tab_lanjutan_santri_edit" role="tabpanel">
                    @include('asrama.partials.isian-lanjutan', ['santri' => $santri])
                </div>
                <!--end::Tab - Isian Lanjutan-->
                </div>
            </div>
            <!--end::Card body-->
            <!--begin::Actions-->
            <div class="card-footer d-flex justify-content-end py-6 px-9">
                <a href="{{ url('/santri') }}" class="btn btn-light-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
            <!--end::Actions-->
        </form>
        <!--end::Form-->
    </div>
    <!--end::Content-->
</div>
<!--end::Card-->
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>

@endsection
