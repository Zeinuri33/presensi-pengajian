@extends('layout.sidebar')
@section('konten')

<!--begin::Santri-->
<div class="card card-flush">
    <!--begin::Card header-->
    <div class="card-header align-items-center py-5 gap-3 flex-wrap" style="background-image: url('{{ asset('assets/media/ibrahimy/akses.png') }}'); background-size: cover; background-position: center; background-color: rgba(0,0,0,0.3); background-blend-mode: darken; color: white;">
        <!--begin::Card title-->
        <div class="card-title">
            <!--begin::Search-->
            <div class="d-flex align-items-center position-relative">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari Santri" />
            </div>
            <!--end::Search-->
        </div>
        <!--end::Card title-->

        <!--begin::Card toolbar-->
        <div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            <form method="GET" action="{{ route('santri.index') }}" class="d-flex flex-wrap gap-2">
                <select name="daerah_id" class="form-select form-select-sm w-200px" onchange="this.form.submit()">
                    <option value="">Semua Daerah</option>
                    @foreach ($daerahFilter as $d)
                        <option value="{{ $d->id }}" {{ request('daerah_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->nama_daerah }}{{ $d->wilayah ? ' (' . $d->wilayah . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <select name="asrama_id" class="form-select form-select-sm w-200px" onchange="this.form.submit()">
                    <option value="">Semua Asrama</option>
                    @foreach ($asramaFilter as $a)
                        <option value="{{ $a->id }}" {{ request('asrama_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->asrama }}{{ $a->kode ? '-' . $a->kode : '' }}
                        </option>
                    @endforeach
                </select>
            </form>

            <!--begin::Add santri-->
            @can('kepala kamar-tambah')
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_tambah_santri">
                <i class="ki-duotone ki-plus fs-2"></i>Tambah
            </button>
            @endcan
            <!--end::Add santri-->
        </div>
        <!--end::Card toolbar-->
    </div>
    @include('asrama.santri.tambah')
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-5">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5" id="kt_ecommerce_products_table">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-250px ps-4 rounded-start">Santri</th>
                        <th class="min-w-120px">KTS / El-Santri</th>
                        <th class="min-w-160px">Jabatan</th>
                        <th class="min-w-150px">Asrama</th>
                        <th class="min-w-180px">Daerah</th>
                        <th class="min-w-100px">Tahun Masuk</th>
                        <th class="text-end min-w-90px pe-4 rounded-end">Opsi</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($santri as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-45px">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/kepalakamar/' . $item->foto) }}" alt="{{ $item->nama }}" />
                                    @else
                                        <span class="symbol-label bg-light-primary text-primary fw-bold">
                                            {{ strtoupper(substr($item->nama, 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <div class="text-gray-800 fw-bold mb-1">{{ $item->nama }}</div>
                                    <div class="text-muted fs-8">NIS {{ $item->nis ?: '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($item->nokartu)
                                <span class="badge badge-light-success fs-8">{{ $item->nokartu }}</span>
                            @else
                                <span class="badge badge-light-warning fs-8">Belum terverifikasi</span>
                            @endif
                        </td>
                        <td>
                            @if ($item->jabatan === 'Kepala Kamar')
                                <span class="badge badge-light-primary fs-8">Kepala Kamar</span>
                            @elseif ($item->jabatan === 'Wakil Kamar')
                                <span class="badge badge-light-info fs-8">Wakil Kepala Kamar</span>
                            @else
                                <span class="badge badge-light fs-8">Santri</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-gray-800 fw-bold mb-1">{{ $item->asrama?->kode }}</div>
                            <div class="text-muted fs-8">{{ $item->asrama?->asrama }}</div>
                        </td>
                        <td>
                            <div class="text-gray-800 fw-semibold">{{ $item->asrama?->daerah?->nama_daerah }}</div>
                            <span class="badge badge-light-{{ $item->asrama?->daerah?->wilayah === 'Pusat' ? 'primary' : 'info' }} fs-8 mt-1">
                                {{ $item->asrama?->daerah?->wilayah }}
                            </span>
                        </td>
                        <td>{{ $item->tahun_masuk ?: '-' }}</td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Opsi
                                <i class="ki-outline ki-down fs-5 ms-1"></i>
                            </button>
                            <!--begin::Menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                @can('kepala kamar-edit')
                                <div class="menu-item px-3">
                                    <a href="{{ route('santri.edit', $item->id) }}" class="menu-link px-3">Edit</a>
                                </div>
                                @endcan
                                @can('kepala kamar-hapus')
                                <div class="menu-item px-3">
                                    <a href="{{ route('santri.hapus', $item->id) }}" class="delete-button menu-link px-3">Hapus</a>
                                </div>
                                @endcan
                            </div>
                            <!--end::Menu-->
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!--end::Card body-->
</div>
<!--end::Santri-->

<!--begin::Javascript-->
<script>var hostUrl = "assets/";</script>
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
<script src="assets/js/widgets.bundle.js"></script>
<script src="assets/js/custom/widgets.js"></script>
@include('layout.table-init')
<!--end::Custom Javascript-->

@endsection
