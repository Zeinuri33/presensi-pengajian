@extends('layout.sidebar')
@section('konten')

<!--begin::Products-->
<div class="card card-flush">
    <!--begin::Card header-->
    <div class="card-header align-items-center py-5 gap-3 flex-wrap" style="background-image: url('{{ asset('assets/media/ibrahimy/akses.png') }}'); background-size: cover; background-position: center; background-color: rgba(0,0,0,0.3); background-blend-mode: darken; color: white;">
        <!--begin::Card title-->
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold text-white">List Kepala Kamar dan Wakil Kepala Kamar yg Aktif</span>
            <span class="text-muted mt-1 fw-semibold fs-6">pada Pengajian Pengasuh</span>
        </h3>
        <!--end::Card title-->
        <!--begin::Card toolbar-->
        <div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            <div class="d-flex align-items-center position-relative">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari Kepala Kamar" />
            </div>
            <!--begin::Add product-->
            <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <div>
                    <select name="semester_id" class="form-select form-select-sm w-200px" data-control="select2" data-hide-search="true" data-placeholder="Pilih Semester">
                        @foreach($semesters as $s)
                            <option value="{{ $s->id }}" {{ $semester->id == $s->id ? 'selected' : '' }}>
                                Semester {{ $s->semester }} - {{ $s->tapel }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="filter" class="form-select form-select-sm w-200px" data-control="select2" data-hide-search="true">
                        <option value="hadir" {{ request('filter','hadir') == 'hadir' ? 'selected' : '' }}>Yang Aktif</option>
                        <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>Semua</option>
                    </select>
                </div>
                <div>
                    <select name="daerah" class="form-select form-select-sm w-200px" data-control="select2" data-hide-search="true" data-placeholder="Pilih Daerah">
                        <option value="">Semua Daerah</option>
                        @foreach($daerahList as $d)
                            <option value="{{ $d }}" {{ request('daerah') == $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </div>
            </form>

            <a href="{{ route('absensi.ket.cetak', ['semester_id' => $semester->id, 'filter' => request('filter', 'hadir'), 'daerah' => request('daerah')]) }}" target="_blank" class="btn btn-sm btn-light-primary">
                <i class="ki-outline ki-file-up fs-2"></i>Cetak
            </a>
            <!--end::Add product-->
        </div>
        <!--end::Card toolbar-->
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-5">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5" id="kt_ecommerce_products_table">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-220px ps-4 rounded-start">Nama</th>
                        <th class="min-w-150px">Asrama</th>
                        <th class="min-w-160px">Daerah</th>
                        <th class="min-w-130px">Jabatan</th>
                        <th class="text-end min-w-160px pe-4 rounded-end">Opsi</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($kepalakamar as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-45px">
                                    @if($item->foto)
                                        <img src="{{ asset('/storage/kepalakamar/' . $item->foto) }}" alt="{{ $item->nama }}" />
                                    @else
                                        <span class="symbol-label bg-light-primary text-primary fw-bold">
                                            {{ strtoupper(substr($item->nama ?? '?', 0, 1)) }}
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
                            <div class="text-gray-800 fw-bold mb-1">{{ $item->asrama->kode }}</div>
                            <div class="text-muted fs-8">{{ $item->asrama->asrama }}</div>
                        </td>
                        <td>
                            <div class="text-gray-800 fw-semibold">{{ $item->asrama->daerah?->nama_daerah }}</div>
                            <span class="badge badge-light-{{ $item->asrama->daerah?->wilayah === 'Pusat' ? 'primary' : 'info' }} fs-8 mt-1">
                                {{ $item->asrama->daerah?->wilayah }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-light-{{ $item->jabatan == 'Kepala Kamar' ? 'success' : 'warning' }} fs-8">
                                {{ $item->jabatan }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            @php
                                $hadirAbsens = $item->absens->pluck('tanggal')->toArray();
                                $hadirPembinaan = $item->pembinaan->pluck('tanggal')->toArray();

                                $totalHadir = collect($hadirAbsens)
                                    ->merge($hadirPembinaan)
                                    ->unique()
                                    ->values()
                                    ->toArray();
                            @endphp

                            @if (count($totalHadir) === count($dates))
                                <a href="{{ route('absensi.ket.cetak.perkk', $item->id) }}" target="_blank" class="btn btn-sm btn-light-primary me-2 hover-scale">Ket. Aktif</a>
                            @endif
                            <a href="{{ asset('kepalawakilkamar-kehadiran='.$item->id) }}" class="btn btn-sm btn-primary hover-scale">Detail</a>
                        </td>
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
