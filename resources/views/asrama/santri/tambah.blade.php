<!--begin::Modal - Tambah Santri-->
<div class="modal fade" id="kt_modal_tambah_santri" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-800px">
        <!--begin::Modal content-->
        <div class="modal-content">
        <div class="modal-header pb-0 border-0 justify-content-end">
            <!--begin::Close-->
            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                <i class="ki-outline ki-cross fs-1"></i>
            </div>
            <!--end::Close-->
        </div>
        <!--begin::Modal body-->
        <div class="modal-body scroll-y px-15 px-lg-15 pt-0 pb-15">
            <!--begin:Form-->
            <form class="form" method="POST" enctype="multipart/form-data" action="{{ route('santri.store') }}">
                @csrf
                <!--begin::Heading-->
                <div class="mb-13 text-center">
                    <h1 class="mb-3">Tambah Santri</h1>
                    <div class="text-muted fw-semibold fs-5">PP. Salafiyah Syafi'iyah Sukorejo</div>
                </div>
                <!--end::Heading-->
                <!--begin::Tabs-->
                <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-8" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_utama_santri" role="tab">Data Utama</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_lanjutan_santri" role="tab">Isian Lanjutan</a>
                    </li>
                </ul>
                <!--end::Tabs-->
                <div class="tab-content">
                <!--begin::Tab - Data Utama-->
                <div class="tab-pane fade show active" id="kt_tab_utama_santri" role="tabpanel">
                <!--begin::Input group-->
                <div class="text-center fv-row mb-7">
                    <label class="d-block fw-semibold fs-6 mb-5">Foto Santri</label>
                    <div class="image-input image-input-outline image-input-placeholder" data-kt-image-input="true">
                        <div class="image-input-wrapper w-125px h-125px" style="background-image: url(assets/media/avatars/blank.png);"></div>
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
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-7">
                    <label class="fw-semibold fs-6 mb-2">No KTS(El-Santri)</label>
                    <input type="text" name="nokartu" class="form-control" placeholder="No Kartu KTS/El-Santri" autofocus/>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-7">
                    <label class="required fw-semibold fs-6 mb-2">NIS Santri</label>
                    <input type="text" name="nis" class="form-control" placeholder="NIS Santri" maxlength="10" required/>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-7">
                    <label class="required fw-semibold fs-6 mb-2">Nama Santri</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama Santri" required/>
                </div>
                <!--end::Input group-->
                @include('asrama.partials.pilih-asrama', ['santri' => null])
                </div>
                <!--end::Tab - Data Utama-->
                <!--begin::Tab - Isian Lanjutan-->
                <div class="tab-pane fade" id="kt_tab_lanjutan_santri" role="tabpanel">
                    @include('asrama.partials.isian-lanjutan', ['santri' => null])
                </div>
                <!--end::Tab - Isian Lanjutan-->
                </div>
                <div class="text-center">
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="indicator-label">Simpan</span>
                        <span class="indicator-progress">Please wait...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                </div>
            </form>
            <!--end:Form-->
        </div>
        <!--end::Modal body-->
        </div>
    </div>
</div>
<!--end::Modal - Tambah Santri-->

<script src="admin/assets/plugins/global/plugins.bundle.js"></script>
<script src="admin/assets/js/custom/utilities/modals/bidding.js"></script>
