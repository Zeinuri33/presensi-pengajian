@extends('layout.sidebar')
@section('konten')

<!--begin::Products-->
<div class="card card-flush">
    <!--begin::Card header-->
    <div class="card-header align-items-center py-5 gap-3 flex-wrap" style="background-image: url('{{ asset('assets/media/ibrahimy/akses.png') }}'); background-size: cover; background-position: center; background-color: rgba(0,0,0,0.3); background-blend-mode: darken; color: white;">
        <!--begin::Card title-->
        <div class="card-title">
            <!--begin::Search-->
            <div class="d-flex align-items-center position-relative">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari Izin" />
            </div>
            <!--end::Search-->
        </div>
        <!--end::Card title-->
        <!--begin::Card toolbar-->
        <div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            {{-- <div class="w-100 mw-150px">
                <!--begin::Select2-->
                <select class="form-select form-select-sm w-200px" data-control="select2" data-hide-search="true" data-placeholder="Jabatan" data-kt-ecommerce-product-filter="status">
                    <option></option>
                    <option value="all">Semua</option>
                    <option value="Kepala Kamar">Kepala Kamar</option>
                    <option value="Wakil Kamar">Wakil Kamar</option>
                </select>
                <!--end::Select2-->
            </div> --}}
            <!--begin::Add product-->
            <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <div>
                    <input type="date" name="tanggal" class="form-control form-control-sm w-150px" value="{{ $tanggal }}">
                </div>
                <div>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </div>
            </form>
            @can('izin-tambah')
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_tambah">
                <i class="ki-duotone ki-plus fs-2"></i>Tambah
            </button>
            @endcan
            <!--end::Add product-->
        </div>
        <!--end::Card toolbar-->
    </div>
    @include('absensi.izin.tambah')
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-5">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5" id="kt_ecommerce_products_table">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-150px ps-4 rounded-start">Tanggal</th>
                        <th class="min-w-220px">Umana'</th>
                        <th class="min-w-150px">Asrama</th>
                        <th class="min-w-130px">Jabatan</th>
                        <th class="min-w-180px">Keterangan</th>
                        <th class="text-end min-w-90px pe-4 rounded-end">Opsi</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($izin as $item)
                    <tr>
                        <td class="ps-4"><span class="badge badge-light-primary fs-8">{{ Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-45px">
                                    @if($item->kepalakamar->foto)
                                        <img src="{{ asset('/storage/kepalakamar/' . $item->kepalakamar->foto) }}" alt="{{ $item->kepalakamar->nama }}" />
                                    @else
                                        <span class="symbol-label bg-light-primary text-primary fw-bold">
                                            {{ strtoupper(substr($item->kepalakamar->nama ?? '?', 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <div class="text-gray-800 fw-bold mb-1">{{ $item->kepalakamar->nama }}</div>
                                    <div class="text-muted fs-8">NIS {{ $item->kepalakamar->nis ?: '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-gray-800 fw-bold mb-1">{{ $item->kepalakamar->asrama->kode }}</div>
                            <div class="text-muted fs-8">{{ $item->kepalakamar->asrama->asrama }}</div>
                        </td>
                        <td>
                            <span class="badge badge-light-{{ $item->kepalakamar->jabatan == 'Kepala Kamar' ? 'success' : 'warning' }} fs-8">
                                {{ $item->kepalakamar->jabatan }}
                            </span>
                        </td>
                        <td><span class="text-gray-700 fw-semibold">{{ $item->keterangan ?: '-' }}</span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Opsi
                                <i class="ki-outline ki-down fs-5 ms-1"></i>
                            </button>
                            <!--begin::Menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                <!--begin::Menu item-->
                                @can('izin-edit')
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#kt_modal_edit{{ $item->id }}">Edit</a>
                                </div>
                                @endcan
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                @can('izin-hapus')
                                <div class="menu-item px-3">
                                    <a href="{{ asset('izin/'.$item->id.'/hapus') }}" class="menu-link px-3 delete-button">Hapus</a>
                                </div>
                                @endcan
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu-->
                        </td>
                        @include('absensi.izin.edit')
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!--end::Card body-->
</div>
<!--end::Products-->


<!--begin::Javascript-->
<script>var hostUrl = "assets/";</script>
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<!--end::Global Javascript Bundle-->
<!--begin::Vendors Javascript(used for this page only)-->
<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
<!--end::Vendors Javascript-->
<!--begin::Custom Javascript(used for this page only)-->
@include('layout.table-init')
<script src="assets/js/widgets.bundle.js"></script>
<script src="assets/js/custom/widgets.js"></script>
<!--end::Custom Javascript-->

@endsection
