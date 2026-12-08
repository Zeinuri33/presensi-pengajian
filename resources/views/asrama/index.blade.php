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
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari Asrama" />
            </div>
            <form method="GET" action="/asrama">
                <select name="daerah_id" class="form-select form-select-sm w-200px" onchange="this.form.submit()">
                    <option value="">Semua Daerah</option>
                    @foreach ($daerah as $d)
                        <option value="{{ $d->id }}" {{ request('daerah_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->nama_daerah }}{{ $d->wilayah ? ' (' . $d->wilayah . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </form>
            <!--end::Search-->
        </div>
        <!--end::Card title-->
        <!--begin::Card toolbar-->
        <div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            <div class="d-flex gap-2">
                <a href="{{ route('asrama.cetak', request()->only('daerah_id')) }}" target="_blank" class="btn btn-sm btn-danger">
                    <i class="ki-outline ki-file-up fs-2"></i>PDF
                </a>
                <a href="{{ route('asrama.excel', request()->only('daerah_id')) }}" class="btn btn-sm btn-success">
                    <i class="ki-outline ki-file-up fs-2"></i>Excel
                </a>
            </div>
            <!--begin::Add product-->
            @can('asrama-tambah')
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_tambah">
                <i class="ki-duotone ki-plus fs-2"></i>Tambah
            </button>
            @endcan
            <!--end::Add product-->
        </div>
        <!--end::Card toolbar-->
    </div>
    @include('asrama.tambah')
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-5">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5" id="kt_ecommerce_products_table">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-200px ps-4 rounded-start">Asrama</th>
                        <th class="min-w-150px">Daerah</th>
                        <th class="min-w-200px">Kepala Kamar</th>
                        <th class="min-w-200px">Wakil Kepala Kamar</th>
                        <th class="min-w-100px">Status</th>
                        <th class="text-end min-w-90px pe-4 rounded-end">Opsi</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($asrama as $item)
                    @php
                        $kepala = $item->kepalakamar->where('jabatan', 'Kepala Kamar')->first();
                        $wakil  = $item->kepalakamar->where('jabatan', 'Wakil Kamar')->first();
                        $status = $kepala && $wakil
                            ? ['Lengkap', 'success']
                            : (($kepala || $wakil) ? ['Sebagian', 'warning'] : ['Kosong', 'danger']);
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-45px">
                                    <span class="symbol-label bg-light-primary">
                                        <i class="ki-outline ki-home fs-2 text-primary"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-gray-800 fw-bold mb-1">{{ $item->daerah?->nama_daerah }} No. {{ $item->no_urut }}</div>
                                    <span class="badge badge-light-primary fs-8">{{ $item->kode }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-gray-800 fw-semibold">{{ $item->daerah?->nama_daerah }}</div>
                            <span class="badge badge-light-{{ $item->daerah?->wilayah === 'Pusat' ? 'primary' : 'info' }} fs-8 mt-1">
                                {{ $item->daerah?->wilayah }}
                            </span>
                        </td>
                        <td>
                            @if ($kepala)
                                <div class="d-flex align-items-center gap-3">
                                    <div class="symbol symbol-40px">
                                        @if ($kepala->foto)
                                            <img src="{{ asset('storage/kepalakamar/' . $kepala->foto) }}" alt="{{ $kepala->nama }}" />
                                        @else
                                            <span class="symbol-label bg-light-primary text-primary fw-bold">
                                                {{ strtoupper(substr($kepala->nama, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-gray-800 fw-bold text-truncate" style="max-width: 180px;">{{ $kepala->nama }}</div>
                                        <div class="text-muted fs-8">{{ $kepala->nis ?: '-' }}</div>
                                    </div>
                                </div>
                            @else
                                <span class="badge badge-light-warning fs-8">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            @if ($wakil)
                                <div class="d-flex align-items-center gap-3">
                                    <div class="symbol symbol-40px">
                                        @if ($wakil->foto)
                                            <img src="{{ asset('storage/kepalakamar/' . $wakil->foto) }}" alt="{{ $wakil->nama }}" />
                                        @else
                                            <span class="symbol-label bg-light-info text-info fw-bold">
                                                {{ strtoupper(substr($wakil->nama, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-gray-800 fw-bold text-truncate" style="max-width: 180px;">{{ $wakil->nama }}</div>
                                        <div class="text-muted fs-8">{{ $wakil->nis ?: '-' }}</div>
                                    </div>
                                </div>
                            @else
                                <span class="badge badge-light-warning fs-8">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-light-{{ $status[1] }} fs-8">{{ $status[0] }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Opsi
                                <i class="ki-outline ki-down fs-5 ms-1"></i>
                            </button>
                            <!--begin::Menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                <!--begin::Menu item-->
                                @can('asrama-edit')
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#kt_modal_edit{{ $item->id }}">Edit</a>
                                </div>
                                @endcan
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                @can('asrama-hapus')
                                <div class="menu-item px-3">
                                    <a href="{{ asset('asrama/'.$item->id.'/hapus') }}" class="menu-link px-3 delete-button">Hapus</a>
                                </div>
                                @endcan
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu-->
                        </td>
                        @include('asrama.edit')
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
<script src="assets/js/widgets.bundle.js"></script>
<script src="assets/js/custom/widgets.js"></script>
@include('layout.table-init')
<!--end::Custom Javascript-->

@endsection
