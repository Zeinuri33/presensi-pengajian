@extends('layout.sidebar')
@section('konten')

<!--begin::Products-->
<div class="card card-flush">
    <!--begin::Card header-->
    <div class="card-header align-items-center py-5 gap-3 flex-wrap" style="background-image: url('{{ asset('assets/media/ibrahimy/akses.png') }}'); background-size: cover; background-position: center; background-color: rgba(0,0,0,0.3); background-blend-mode: darken; color: white;">
       <!--begin::Card title-->
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold text-white">List Ketidakhadiran Kepala Kamar & Wakil Kepala Kamar</span>
            <span class="text-muted mt-1 fw-semibold fs-6">{{ Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</span>
        </h3>
        <!--end::Card title-->
        <!--begin::Card toolbar-->
        <div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            <div class="d-flex align-items-center position-relative">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari" />
            </div>
            <!--begin::Add product-->
            <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <div>
                    <input type="date" name="tanggal" class="form-control form-control-sm w-150px" value="{{ $tanggal }}"  max="{{ now()->toDateString() }}">
                </div>
                <div>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </div>
            </form>
            @can('absen-panggilan')
            <button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_rekap">
                <i class="ki-duotone ki-plus fs-2"></i>Rekap
            </button>
            @endcan
            <!--end::Add product-->
        </div>
        <!--end::Card toolbar-->
    </div>
    @include('absensi.rekap.opsiketidakhadiran')
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-5">
        @if(isset($message))
        <div class="alert alert-info">{{ $message }}</div>
        @elseif($tidakhadir->isEmpty())
        <div class="alert alert-success">Semua Kepala Kamar dan Wakil sudah absen atau izin.</div>
        @else
        <!--begin::Table-->
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5" id="kt_ecommerce_products_table">
                <thead>
                    <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-220px ps-4 rounded-start">Umana'</th>
                        <th class="min-w-150px">Asrama</th>
                        <th class="min-w-160px">Daerah</th>
                        <th class="min-w-130px">Jabatan</th>
                        <th class="min-w-160px">Pembinaan</th>
                        <th class="text-end min-w-110px pe-4 rounded-end">Ket.</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($tidakhadir as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-45px">
                                    @if($item->foto)
                                        <img src="{{ asset('/storage/kepalakamar/' . $item->foto) }}" alt="{{ $item->nama }}" />
                                    @else
                                        <span class="symbol-label bg-light-warning text-warning fw-bold">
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
                        <td>
                            @if($item->pembinaan->isNotEmpty())
                                <span class="badge badge-light-success fs-8">Selesai Pembinaan</span>
                            @else
                                <form action="{{ route('absensi.tandai_pembinaan', ['id' => $item->id]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                    <button type="submit" class="btn btn-sm btn-light-danger hover-scale">Belum Pembinaan</button>
                                </form>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            @if($item->pembinaan->isNotEmpty())
                                <span class="btn btn-sm btn-icon btn-light-success"><i class="ki-outline ki-check-circle fs-2"></i></span>
                            @else
                                <a href="{{ route('panggilan.perhari', ['id' => $item->id, 'tanggal' => $tanggal]) }}" class="btn btn-sm btn-light-info hover-scale"><i class="ki-outline ki-document fs-3"></i> Panggilan</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!--end::Table-->
        @endif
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
