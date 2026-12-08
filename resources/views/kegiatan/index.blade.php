@extends('layout.sidebar')
@section('konten')

<!--begin::Products-->
<div class="card card-flush">
    <!--begin::Card header-->
    <div class="card-header align-items-center py-5 gap-3 flex-wrap" style="background-image: url('{{ asset('assets/media/ibrahimy/akses1.png') }}'); background-size: cover; background-position: center;">
        <!--begin::Card title-->
        <div class="card-title">
            <!--begin::Search-->
            <div class="d-flex align-items-center position-relative">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari Kegiatan" />
            </div>
            <!--end::Search-->
        </div>
        <!--end::Card title-->
        <!--begin::Card toolbar-->
        <div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            <!--begin::Add product-->
            @can('kegiatan-tambah')
            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#kt_modal_tambah">
                <i class="ki-duotone ki-plus fs-2"></i>Tambah
            </button>
            @endcan
            <!--end::Add product-->
        </div>
        <!--end::Card toolbar-->
    </div>
    @include('kegiatan.tambah')
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-5">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5" id="kt_ecommerce_products_table">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-220px ps-4 rounded-start">Kegiatan</th>
                        <th class="min-w-150px">Peserta</th>
                        <th class="min-w-150px">Lokasi</th>
                        <th class="min-w-90px">Hadir</th>
                        <th class="min-w-100px">Tidak Hadir</th>
                        <th class="min-w-100px">Persentase</th>
                        <th class="text-end min-w-90px pe-4 rounded-end">Opsi</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($kegiatan as $item)
                    @php
                        $persen = (int) $item->persentase;
                        $warnaPersen = $persen >= 80 ? 'success' : ($persen >= 50 ? 'warning' : 'danger');
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-40px">
                                    <span class="symbol-label bg-light-success">
                                        <i class="ki-outline ki-notepad fs-2 text-success"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-gray-800 fw-bold mb-1">{{ \Illuminate\Support\Str::words($item->kegiatan, 4, '...') }}</div>
                                    <div class="text-muted fs-8">{{ Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-gray-800 fw-semibold">
                                @if ($item->peserta == 'Kepala Kamar')
                                    Kepala Kamar
                                @elseif ($item->peserta == 'Wakil Kamar')
                                    Wakil Kepala Kamar
                                @else
                                    Kepala & Wakil Kepala Kamar
                                @endif
                            </div>
                            <span class="badge badge-light-dark fs-8 mt-1">{{ $item->lingkup }}</span>
                        </td>
                        <td><span class="text-gray-700 fw-semibold">{{ $item->tempat }}</span></td>
                        <td><span class="badge badge-light-success fs-8">{{ $item->hadir }} hadir</span></td>
                        <td><span class="badge badge-light-danger fs-8">{{ $item->tidak_hadir }} tidak hadir</span></td>
                        <td><span class="badge badge-light-{{ $warnaPersen }} fs-8">{{ $item->persentase }}%</span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light-success" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Opsi
                                <i class="ki-outline ki-down fs-5 ms-1"></i>
                            </button>
                            <!--begin::Menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <a href="{{ asset('kegiatan/'.$item->id.'/presensi') }}" class="menu-link px-3">Presensi</a>
                                </div>
                                <!--begin::Menu item-->
                                @can('kegiatan-detail')
                                <div class="menu-item px-3">
                                    <a href="{{ route('kegiatan.detail', $item->id) }}" class="menu-link px-3">Detail</a>
                                </div>
                                @endcan
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                @can('kegiatan-edit')
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#kt_modal_edit{{ $item->id }}">Edit</a>
                                </div>
                                @endcan
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                @can('kegiatan-hapus')
                                <div class="menu-item px-3">
                                    <a href="{{ asset('kegiatan/'.$item->id.'/hapus') }}" class="menu-link px-3 delete-button">Hapus</a>
                                </div>
                                @endcan
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu-->
                        </td>
                    </tr>
                    @include('kegiatan.edit')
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
