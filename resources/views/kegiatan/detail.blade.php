@extends('layout.sidebar')
@section('konten')


<div class="card mb-5 mb-xxl-8">
	<div class="card-body pt-9 pb-0">
		<!--begin::Details-->
		<div class="d-flex flex-wrap flex-lg-nowrap gap-5 gap-lg-8">
			<!--begin::Info-->
			<div class="flex-grow-1 min-w-0">
				<!--begin::Title-->
				<div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
					<!--begin::User-->
					<div class="d-flex flex-column">
						<!--begin::Name-->
						<div class="d-flex align-items-center mb-2">
							<div class="text-success fs-2 fw-bold me-1 text-break">{{ $kegiatan->kegiatan }}</div>
						</div>
						<!--end::Name-->
						<!--begin::Info-->
						<div class="d-flex flex-wrap fw-semibold fs-6 mb-4 gap-2 gap-md-4">
							<div class="d-flex align-items-start text-gray-800">
							    <i class="ki-outline ki-profile-circle fs-4 me-1"></i><span>{{ $kegiatan->peserta }} {{ $kegiatan->lingkup }}</span>
                            </div>
							<div class="d-flex align-items-start text-gray-800">
							    <i class="ki-outline ki-geolocation fs-4 me-1"></i><span>{{ $kegiatan->tempat }}</span>
                            </div>
							<div class="d-flex align-items-start text-gray-800">
							    <i class="ki-outline ki-calendar fs-4 me-1"></i><span>{{ Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('l, d F Y') }} - {{ $kegiatan->waktu }}</span>
                            </div>
						</div>
						<!--end::Info-->
					</div>
					<!--end::User-->
                    @can('kegiatan-cetak')
                    <form method="GET" action="{{ route('kegiatan.cetak', $kegiatan->id) }}" class="d-flex flex-column gap-2 mb-5 w-100 w-lg-25 flex-shrink-0" onsubmit="return validateCetakForm(this)">
                        <div>
                            <select name="daerah" class="form-select form-select-sm" data-control="select2" data-hide-search="false" data-placeholder="Pilih Daerah">
                                <option value="">Semua</option>
                                @foreach($daerahList as $daerah)
                                    <option value="{{ $daerah }}" {{ request('daerah') == $daerah ? 'selected' : '' }}>
                                        {{ $daerah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if($kegiatan->peserta === 'Kepala dan Wakil')
                            <div>
                                <select name="jabatan" class="form-select form-select-sm" data-control="select2" data-hide-search="true" data-placeholder="Pilih Jabatan">
                                    <option value="">Semua</option>
                                    @foreach($filterableJabatan as $jabatan)
                                        <option value="{{ $jabatan }}" {{ request('jabatan') == $jabatan ? 'selected' : '' }}>
                                            {{ $jabatan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="jabatan" value="{{ $filterableJabatan[0] }}">
                        @endif

                        <div>
                            <button class="btn btn-light-primary btn-sm w-100" type="submit" target="_blank">
                                <i class="ki-outline ki-printer fs-3"></i> Cetak PDF
                            </button>
                        </div>
                    </form>
                    @endcan


				</div>
				<!--end::Title-->
				<!--begin::Stats-->
				<div class="d-flex flex-wrap flex-stack gap-4">
					<!--begin::Wrapper-->
					<div class="d-flex flex-column flex-grow-1 pe-0 pe-lg-8">
						<!--begin::Stats-->
						<div class="d-flex flex-wrap gap-3 mb-5">
							<!--begin::Stat-->
							<div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 flex-grow-1">
                                <!--begin::Label-->
								<div class="fw-semibold fs-7 text-gray-900">Jumlah Keseluruhan<br>Peserta</div>
								<!--end::Label-->
								<!--begin::Number-->
								<div class="d-flex align-items-center">
									<i class="ki-outline ki-profile-circle fs-3 text-primary me-2"></i>
									<div class="fs-2 fw-bold">{{ $jumlahPeserta }}</div>
								</div>
								<!--end::Number-->
							</div>
							<!--end::Stat-->
							<!--begin::Stat Group-->
                            <div class="d-flex flex-wrap gap-3 flex-grow-1">
                                <!-- Kepala Kamar Hadir -->
                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 flex-grow-1">
                                    <div class="fw-semibold fs-7 text-gray-900">Kepala Kamar<br>Hadir</div>
                                    <div class="d-flex align-items-center">
                                        <i class="ki-outline ki-tablet-ok fs-3 text-success me-2"></i>
                                        <div class="fs-2 fw-bold">
                                            {{ $rekapJabatan['Kepala Kamar']['hadir'] ?? 0 }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Kepala Kamar Tidak Hadir -->
                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 flex-grow-1">
                                    <div class="fw-semibold fs-7 text-gray-900">Kepala Kamar<br>Tidak Hadir</div>
                                    <div class="d-flex align-items-center">
                                        <i class="ki-outline ki-tablet-delete fs-3 text-danger me-2"></i>
                                        <div class="fs-2 fw-bold">
                                            {{ $rekapJabatan['Kepala Kamar']['tidak_hadir'] ?? 0 }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Wakil Kamar Hadir -->
                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 flex-grow-1">
                                    <div class="fw-semibold fs-7 text-gray-900">Wakil Kepala Kamar<br>Hadir</div>
                                    <div class="d-flex align-items-center">
                                        <i class="ki-outline ki-tablet-ok fs-3 text-success me-2"></i>
                                        <div class="fs-2 fw-bold">
                                            {{ $rekapJabatan['Wakil Kamar']['hadir'] ?? 0 }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Wakil Kamar Tidak Hadir -->
                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 flex-grow-1">
                                    <div class="fw-semibold fs-7 text-gray-900">Wakil Kepala Kamar<br>Tidak Hadir</div>
                                    <div class="d-flex align-items-center">
                                        <i class="ki-outline ki-tablet-delete fs-3 text-danger me-2"></i>
                                        <div class="fs-2 fw-bold">
                                            {{ $rekapJabatan['Wakil Kamar']['tidak_hadir'] ?? 0 }}
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!--end::Stat Group-->
						</div>
						<!--end::Stats-->
					</div>
					<!--end::Wrapper-->
					<!--begin::Progress-->
					<div class="d-flex align-items-center w-100 w-sm-300px flex-column mt-0 mt-sm-3">
						<div class="d-flex justify-content-between w-100 mt-auto mb-2">
							<span class="fw-semibold fs-6 text-gray-500">Persentase Kehadiran</span>
							<span class="fw-bold fs-6">{{ $persentase }}%</span>
						</div>
						<div class="h-5px w-100 bg-light mb-3">
							<div class="bg-success rounded h-5px" role="progressbar" style="width: {{ $persentase }}%;" aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					</div>
					<!--end::Progress-->
				</div>
				<!--end::Stats-->
			</div>
			<!--end::Info-->
		</div>
		<!--end::Details-->

	</div>
</div>

<!--begin::Products-->
<div class="card card-flush">
    <!--begin::Card header-->
    <div class="card-header align-items-center py-5 gap-3 flex-wrap" style="background-image: url('{{ asset('assets/media/ibrahimy/akses1.png') }}'); background-size: cover; background-position: center;">
        <!--begin::Card title-->
        <div class="card-title">
            <!--begin::Search-->
            <div class="d-flex align-items-center position-relative">
                <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                <input type="text" data-kt-ecommerce-product-filter="search" class="form-control form-control-sm w-250px ps-12" placeholder="Cari" />
            </div>
            <!--end::Search-->
        </div>
        <!--end::Card title-->
        <!--begin::Card toolbar-->
		<div class="card-toolbar flex-row-fluid justify-content-end gap-2 gap-lg-3 flex-wrap">
            <form method="GET" action="{{ route('kegiatan.detail', $kegiatan->id) }}" class="d-flex flex-wrap align-items-end gap-2 gap-md-3">
                <div>
                    <label class="form-label text-white fw-semibold d-none d-md-block">Daerah:</label>
                    <select name="daerah" class="form-select form-select-sm w-200px" data-control="select2" data-hide-search="false" data-placeholder="Pilih Daerah">
                        <option value="">Semua</option>
                        @foreach($daerahList as $daerah)
                            <option value="{{ $daerah }}" {{ request('daerah') == $daerah ? 'selected' : '' }}>{{ $daerah }}</option>
                        @endforeach
                    </select>
                </div>

                @if($kegiatan->peserta === 'Kepala dan Wakil')
                    <div>
                        <label class="form-label text-white fw-semibold d-none d-md-block">Jabatan:</label>
                        <select name="jabatan" class="form-select form-select-sm w-200px" data-control="select2" data-hide-search="true" data-placeholder="Pilih Jabatan">
                            <option value="">Semua</option>
                            @foreach($filterableJabatan as $jabatan)
                                <option value="{{ $jabatan }}" {{ request('jabatan') == $jabatan ? 'selected' : '' }}>
                                    {{ $jabatan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="jabatan" value="{{ $filterableJabatan[0] }}">
                @endif

                <div>
                    <label class="form-label fw-semibold text-white d-none d-md-block">Status:</label>
                    <select name="status" class="form-select form-select-sm w-200px" data-control="select2" data-hide-search="true" data-placeholder="Pilih Status">
                        <option value="">Semua</option>
                        <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="Tidak Hadir" {{ request('status') == 'Tidak Hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                    </select>
                </div>

                <div class="d-flex gap-2 flex-grow-1 flex-md-grow-0">
                    <button class="btn btn-light-success btn-sm" type="submit">
                        <i class="ki-outline ki-filter fs-3 me-1"></i> Filter
                    </button>
                    <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-success btn-sm">
                        <i class="ki-outline ki-chart fs-3 me-1"></i> Reset
                    </a>
                </div>
            </form>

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
                        <th class="min-w-140px">Jabatan</th>
                        <th class="min-w-150px">Asrama</th>
                        <th class="min-w-160px">Daerah</th>
                        <th class="text-end min-w-110px pe-4 rounded-end">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    @foreach ($semuaPeserta as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-45px">
                                    @if ($item['foto'])
                                        <img src="{{ asset('/storage/kepalakamar/' . $item['foto']) }}" alt="{{ $item['nama'] }}" />
                                    @else
                                        <span class="symbol-label bg-light-success text-success fw-bold">
                                            {{ strtoupper(substr($item['nama'] ?? '?', 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <div class="text-gray-800 fw-bold mb-1">{{ $item['nama'] }}</div>
                                    <div class="text-muted fs-8">NIS {{ $item['nis'] ?: '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($item['jabatan'] == 'Kepala Kamar')
                                <span class="badge badge-light-primary fs-8">Kepala Kamar</span>
                            @elseif ($item['jabatan'] == 'Wakil Kamar')
                                <span class="badge badge-light-info fs-8">Wakil Kepala Kamar</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-gray-800 fw-bold mb-1">{{ $item['kode'] }}</div>
                            <div class="text-muted fs-8">{{ $item['asrama'] }}</div>
                        </td>
                        <td><span class="badge badge-light-primary fs-8">{{ $item['daerah'] }}</span></td>
                        <td class="text-end pe-4">
                            @if ($item['status'] == 'Hadir')
                                <span class="badge badge-light-success fs-8">{{ $item['status'] }}</span>
                            @elseif ($item['status'] == 'Tidak Hadir')
                                <span class="badge badge-light-danger fs-8">{{ $item['status'] }}</span>
                            @endif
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
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<!--end::Vendors Javascript-->
<!--begin::Custom Javascript(used for this page only)-->
@include('layout.table-init')
<script src="{{ asset('assets/js/widgets.bundle.js') }}"></script>
<script src="{{ asset('assets/js/custom/widgets.js') }}"></script>

<script>
    function validateCetakForm(form) {
        const daerah = form.querySelector('select[name="daerah"]').value;
        const jabatan = form.querySelector('select[name="jabatan"]')?.value; // aman jika tidak ada

        if (!daerah) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Daerah',
                text: 'Silakan pilih daerah terlebih dahulu sebelum mencetak PDF.',
                confirmButtonText: 'Oke',
                customClass: {
                    confirmButton: 'btn btn-primary'
                }
            });
            return false;
        }

        // Validasi jabatan hanya jika elemen jabatan ada (kegiatan->peserta === 'Kepala dan Wakil')
        if (jabatan === '' && form.querySelector('select[name="jabatan"]')) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Jabatan',
                text: 'Silakan pilih jabatan jika peserta adalah Kepala dan Wakil.',
                confirmButtonText: 'Oke',
                customClass: {
                    confirmButton: 'btn btn-primary'
                }
            });
            return false;
        }

        return true;
    }
</script>

<!--end::Custom Javascript-->

@endsection
