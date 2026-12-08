@extends('layout.sidebar')
@section('konten')

<div class="card card-flush">
    <div class="card-header align-items-center py-5 gap-3 flex-wrap" style="background-image: url('{{ asset('assets/media/ibrahimy/akses.png') }}'); background-size: cover; background-position: center; background-color: rgba(0,0,0,0.3); background-blend-mode: darken; color: white;">
        <div class="card-title">
            <div class="d-flex align-items-center position-relative">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari Data Kunjungan" />
            </div>
        </div>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            <a href="{{ route('kunjungan.export.pdf') }}" class="btn btn-sm btn-light-danger" target="_blank">
                <i class="ki-outline ki-file fs-5"></i> Export PDF
            </a>
            <a href="{{ route('kunjungan.export.excel') }}" class="btn btn-sm btn-light-success">
                <i class="ki-outline ki-file fs-5"></i> Export Excel
            </a>
        </div>
    </div>

    <div class="card-body pt-5">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5" id="kt_ecommerce_products_table">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-130px ps-4 rounded-start">Tanggal</th>
                        <th class="min-w-160px">Nama Wali Santri</th>
                        <th class="min-w-180px">Wali Santri Dari Ananda</th>
                        <th class="min-w-120px">Asrama</th>
                        <th class="min-w-200px">Tujuan Saran</th>
                        <th class="min-w-250px">Isi Saran</th>
                        <th class="text-end min-w-100px pe-4 rounded-end">Opsi</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($kunjungan as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="text-gray-800 fw-semibold">{{ $item->created_at->translatedFormat('d F Y') }}</div>
                            <div class="text-muted fs-8">{{ $item->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td><span class="text-gray-800 fw-bold">{{ $item->nama }}</span></td>
                        <td><span class="text-gray-700 fw-semibold">{{ $item->wali_santri }}</span></td>
                        <td><span class="badge badge-light-info fs-8">{{ $item->asrama }}</span></td>
                        <td><span class="badge badge-light-primary fs-8">{{ $item->tujuan_label }}</span></td>
                        <td>
                            @if ($item->isi_saran)
                                <span class="d-inline-block text-truncate text-gray-700" style="max-width: 340px;">{{ $item->isi_saran }}</span>
                                <a href="#" class="ms-2" data-bs-toggle="modal" data-bs-target="#kt_modal_detail{{ $item->id }}">
                                    <i class="ki-outline ki-eye fs-5 text-primary"></i>
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ asset('kunjungan/'.$item->id.'/hapus') }}" class="btn btn-sm btn-light-danger delete-button">
                                <i class="ki-outline ki-trash fs-5"></i> Hapus
                            </a>
                        </td>
                    </tr>

                <!--begin::Modal Detail-->
                <div class="modal fade" id="kt_modal_detail{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered mw-650px">
                        <div class="modal-content">
                            <div class="modal-header border-0 justify-content-end">
                                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                    <i class="ki-outline ki-cross fs-1"></i>
                                </div>
                            </div>
                            <div class="modal-body scroll-y px-15 px-lg-15 pt-0 pb-15">
                                <div class="mb-13 text-center">
                                    <h1 class="mb-3">Detail Kunjungan Wali Santri</h1>
                                    <div class="text-muted fw-semibold fs-5">
                                        <span class="badge badge-light-info fw-bold fs-6">{{ $item->tujuan_label }}</span>
                                        &middot; {{ $item->created_at->translatedFormat('l, d F Y H:i') }}
                                    </div>
                                </div>
                                <div class="row mb-8">
                                    <div class="col-md-4">
                                        <label class="fw-bold text-gray-700 fs-6 mb-2">Nama Wali Santri</label>
                                        <div class="text-gray-600">{{ $item->nama }}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="fw-bold text-gray-700 fs-6 mb-2">Wali Santri Dari Ananda</label>
                                        <div class="text-gray-600">{{ $item->wali_santri }}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="fw-bold text-gray-700 fs-6 mb-2">Asrama</label>
                                        <div class="text-gray-600">{{ $item->asrama }}</div>
                                    </div>
                                </div>
                                <div class="fv-row mb-8">
                                    <label class="fw-bold text-gray-700 fs-6 mb-2">Isi Saran</label>
                                    <div class="text-gray-600" style="white-space: pre-wrap;">{{ $item->isi_saran ?? '-' }}</div>
                                </div>
                                <div class="text-center pt-10">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Modal Detail-->

                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>

<script>var hostUrl = "assets/";</script>
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
@include('layout.table-init')
<script src="assets/js/widgets.bundle.js"></script>
<script src="assets/js/custom/widgets.js"></script>

@endsection
