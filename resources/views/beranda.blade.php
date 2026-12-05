@extends('layout.sidebar')
@section('konten')

@php
    $persenBulanIni = (float) $ringkasanBulanIni['persen'];
    $warnaKehadiran = $persenBulanIni >= 75 ? 'success' : ($persenBulanIni >= 50 ? 'warning' : 'danger');
    $semesterTampil = $semesterAktif ?? $semesterTerakhir;
    $rataRataKehadiran = collect($persentase)->avg('persen');
    $maksAsramaDaerah = max((int) ($topDaerah->max('asramas_count') ?? 0), 1);
@endphp

<style>
    .dashboard-stat-card {
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .dashboard-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .08) !important;
    }
    .dashboard-activity-item {
        transition: background-color .2s ease;
    }
    .dashboard-activity-item:hover {
        background-color: #f8f9fa;
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4 mb-6">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1">Dashboard Asrama</h1>
        <div class="text-muted fw-semibold">Ringkasan kehadiran, data asrama, dan aktivitas kepesantrenan.</div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="d-flex align-items-center gap-2 bg-white rounded px-4 py-2 shadow-sm">
            <i class="ki-outline ki-calendar fs-4 text-primary"></i>
            <span class="fw-semibold text-gray-700 fs-7">{{ now()->translatedFormat('d F Y') }}</span>
        </div>
        @if($semesterTampil)
            <div class="d-flex align-items-center gap-2 bg-white rounded px-4 py-2 shadow-sm">
                <i class="ki-outline ki-book-open fs-4 {{ $semesterAktif ? 'text-success' : 'text-warning' }}"></i>
                <div>
                    <div class="fw-semibold text-gray-700 fs-8">{{ $semesterTampil->semester }} &middot; {{ $semesterTampil->tapel }}</div>
                    <div class="text-muted fs-8">
                        {{ \Carbon\Carbon::parse($semesterTampil->dari_tgl)->translatedFormat('d M Y') }}
                        -
                        {{ \Carbon\Carbon::parse($semesterTampil->sampai_tgl)->translatedFormat('d M Y') }}
                    </div>
                </div>
                <span class="badge badge-light-{{ $semesterAktif ? 'success' : 'warning' }} fs-8">
                    {{ $semesterAktif ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </div>
        @endif
    </div>
</div>

<div class="row g-5 gx-xl-6 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="card card-flush h-100 border-0 shadow-sm dashboard-stat-card">
            <div class="card-body p-6">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <div class="text-muted fw-semibold fs-7 text-uppercase">Kehadiran Bulan Ini</div>
                        <div class="d-flex align-items-end gap-2 mt-2">
                            <span class="fs-2hx fw-bold text-gray-800">{{ number_format($persenBulanIni, 1) }}%</span>
                            <span class="badge badge-light-{{ $warnaKehadiran }} fs-8 mb-2">
                                {{ $persenBulanIni >= 75 ? 'Baik' : ($persenBulanIni >= 50 ? 'Cukup' : 'Perlu Perhatian') }}
                            </span>
                        </div>
                    </div>
                    <div class="rounded-circle bg-light-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ki-outline ki-chart fs-2x text-primary"></i>
                    </div>
                </div>
                <div class="progress h-8px bg-light-primary mb-3">
                    <div class="progress-bar bg-{{ $warnaKehadiran }}" style="width: {{ min($persenBulanIni, 100) }}%"></div>
                </div>
                <div class="d-flex justify-content-between text-muted fs-8 fw-semibold">
                    <span>{{ number_format($ringkasanBulanIni['hadir']) }} / {{ number_format($ringkasanBulanIni['target']) }} absen</span>
                    <span>{{ $ringkasanBulanIni['hari_aktif'] }} hari aktif</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-flush h-100 border-0 shadow-sm dashboard-stat-card">
            <div class="card-body p-6">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <div class="text-muted fw-semibold fs-7 text-uppercase">Total Petugas</div>
                        <div class="fs-2hx fw-bold text-gray-800 mt-2">{{ number_format($totalPetugas) }}</div>
                    </div>
                    <div class="rounded-circle bg-light-info d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ki-outline ki-profile-circle fs-2x text-info"></i>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-gray-200">
                    <span class="text-muted fs-7 fw-semibold">Kepala Kamar</span>
                    <span class="badge badge-light-primary fs-7">{{ number_format($totalKepala) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <span class="text-muted fs-7 fw-semibold">Wakil Kepala Kamar</span>
                    <span class="badge badge-light-info fs-7">{{ number_format($totalWakil) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-flush h-100 border-0 shadow-sm dashboard-stat-card">
            <div class="card-body p-6">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted fw-semibold fs-7 text-uppercase">Data Asrama</div>
                        <div class="fs-2hx fw-bold text-gray-800 mt-2">{{ number_format($totalAsrama) }}</div>
                    </div>
                    <div class="rounded-circle bg-light-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ki-outline ki-home fs-2x text-success"></i>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge badge-light-primary fs-8 py-2 px-3">Pusat &middot; {{ number_format($asramaPusat) }}</span>
                    <span class="badge badge-light-info fs-8 py-2 px-3">Cabang &middot; {{ number_format($asramaCabang) }}</span>
                </div>
                <div class="separator my-3"></div>
                <div class="text-muted fs-8">
                    <span class="fw-bold text-danger">{{ number_format($asramaTanpaKepala) }}</span> asrama belum punya kepala,
                    <span class="fw-bold text-danger">{{ number_format($asramaTanpaWakil) }}</span> belum punya wakil
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-flush h-100 border-0 shadow-sm dashboard-stat-card">
            <div class="card-body p-6">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted fw-semibold fs-7 text-uppercase">Data Daerah</div>
                        <div class="fs-2hx fw-bold text-gray-800 mt-2">{{ number_format($totalDaerah) }}</div>
                    </div>
                    <div class="rounded-circle bg-light-warning d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="ki-outline ki-geolocation fs-2x text-warning"></i>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge badge-light-primary fs-8 py-2 px-3">Pusat &middot; {{ number_format($daerahPusat) }}</span>
                    <span class="badge badge-light-info fs-8 py-2 px-3">Cabang &middot; {{ number_format($daerahCabang) }}</span>
                </div>
                <div class="separator my-3"></div>
                <div class="text-muted fs-8">Daerah terdaftar pada sistem asrama.</div>
            </div>
        </div>
    </div>
</div>

<div class="card card-flush mb-5">
    <div class="card-header pt-5">
        <h3 class="card-title fw-bold fs-3">Aktivitas Bulan Ini</h3>
        <div class="card-toolbar">
            <span class="badge badge-light-primary fs-8 py-2 px-3">{{ now()->translatedFormat('F Y') }}</span>
        </div>
    </div>
    <div class="card-body pt-3">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center gap-3 p-4 rounded bg-light-primary h-100">
                    <i class="ki-outline ki-calendar fs-2x text-primary"></i>
                    <div>
                        <div class="fs-2 fw-bold text-gray-800">{{ number_format($kegiatanBulanIni) }}</div>
                        <div class="text-muted fs-8 fw-semibold">Kegiatan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center gap-3 p-4 rounded bg-light-info h-100">
                    <i class="ki-outline ki-message-text fs-2x text-info"></i>
                    <div>
                        <div class="fs-2 fw-bold text-gray-800">{{ number_format($aktivitasBulanIni['kunjungan']) }}</div>
                        <div class="text-muted fs-8 fw-semibold">Kunjungan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center gap-3 p-4 rounded bg-light-success h-100">
                    <i class="ki-outline ki-verify fs-2x text-success"></i>
                    <div>
                        <div class="fs-2 fw-bold text-gray-800">{{ number_format($aktivitasBulanIni['pembinaan']) }}</div>
                        <div class="text-muted fs-8 fw-semibold">Pembinaan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center gap-3 p-4 rounded bg-light-warning h-100">
                    <i class="ki-outline ki-information-4 fs-2x text-warning"></i>
                    <div>
                        <div class="fs-2 fw-bold text-gray-800">{{ number_format($aktivitasBulanIni['izin']) }}</div>
                        <div class="text-muted fs-8 fw-semibold">Izin</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-5 mb-5">
    <div class="col-xl-8">
        <div class="card card-flush h-100">
            <div class="card-header pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-3 mb-1">Tren Kehadiran 12 Bulan</span>
                    <span class="text-muted mt-1 fw-semibold fs-7">Persentase kehadiran petugas asrama per bulan</span>
                </h3>
                <div class="card-toolbar">
                    <span class="badge badge-light-success fs-8 py-2 px-3">Rata-rata {{ number_format($rataRataKehadiran, 1) }}%</span>
                </div>
            </div>
            <div class="card-body pt-2">
                <canvas id="grafikKehadiran" style="height: 280px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-flush h-100">
            <div class="card-header pt-5">
                <h3 class="card-title fw-bold fs-3">Kunjungan per Tujuan</h3>
            </div>
            <div class="card-body pt-2">
                @if($kunjunganPerTujuan->sum('total') > 0)
                    <canvas id="grafikKunjunganTujuan" style="height: 260px;"></canvas>
                @else
                    <div class="text-center text-muted py-10">Belum ada data kunjungan.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-5 mb-5">
    <div class="col-xl-7">
        <div class="card card-flush h-100">
            <div class="card-header pt-5">
                <h3 class="card-title fw-bold fs-3">Aktivitas 6 Bulan Terakhir</h3>
            </div>
            <div class="card-body pt-2">
                <canvas id="grafikAktivitas" style="height: 280px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card card-flush h-100">
            <div class="card-header pt-5">
                <h3 class="card-title fw-bold fs-3">Daerah dengan Asrama Terbanyak</h3>
            </div>
            <div class="card-body pt-3">
                @forelse($topDaerah as $item)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="fw-semibold text-gray-800">{{ $item->nama_daerah }}</div>
                            <span class="badge badge-light-primary fs-8">{{ $item->asramas_count }} asrama</span>
                        </div>
                        <div class="progress h-6px bg-light">
                            <div class="progress-bar bg-primary" style="width: {{ round($item->asramas_count / $maksAsramaDaerah * 100) }}%"></div>
                        </div>
                        <div class="text-muted fs-8 mt-1">{{ $item->kode_daerah }} &middot; {{ $item->wilayah }}</div>
                    </div>
                @empty
                    <div class="text-center text-muted py-10">Belum ada data asrama.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-5 mb-5">
    <div class="col-xl-6">
        <div class="card card-flush h-100">
            <div class="card-header pt-5">
                <h3 class="card-title fw-bold fs-3">Kegiatan Terbaru</h3>
                <div class="card-toolbar">
                    @can('kegiatan-lihat')
                        <a href="/kegiatan" class="btn btn-sm btn-light-primary">Lihat semua</a>
                    @endcan
                </div>
            </div>
            <div class="card-body pt-3">
                @forelse($kegiatanTerbaru as $item)
                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom border-gray-200 gap-3 dashboard-activity-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-light-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="ki-outline ki-calendar fs-4 text-primary"></i>
                            </div>
                            <div>
                                <div class="fw-semibold text-gray-800">{{ $item->kegiatan }}</div>
                                <div class="text-muted fs-8">
                                    {{ $item->tempat ?? '-' }} &middot;
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                </div>
                            </div>
                        </div>
                        <span class="badge badge-light-info fs-8">{{ $item->lingkup ?? '-' }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted py-8">Belum ada kegiatan.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card card-flush h-100">
            <div class="card-header pt-5">
                <h3 class="card-title fw-bold fs-3">Kunjungan Terbaru</h3>
                <div class="card-toolbar">
                    @can('saran-lihat')
                        <a href="{{ route('kunjungan.admin') }}" class="btn btn-sm btn-light-primary">Lihat semua</a>
                    @endcan
                </div>
            </div>
            <div class="card-body pt-3">
                @forelse($kunjunganTerbaru as $item)
                    <div class="d-flex align-items-start justify-content-between py-3 border-bottom border-gray-200 gap-3 dashboard-activity-item">
                        <div>
                            <div class="fw-semibold text-gray-800">{{ $item->nama }}</div>
                            <div class="text-muted fs-8">{{ $item->wali_santri }} &middot; {{ $item->asrama }}</div>
                            <div class="text-muted fs-8">{{ $item->tujuan_label }}</div>
                        </div>
                        <span class="text-muted fs-8 text-nowrap">{{ $item->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted py-8">Belum ada kunjungan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const persenKehadiran = @json(array_column($persentase, 'persen'));
    const hadirKehadiran = @json(array_column($persentase, 'hadir'));
    const targetKehadiran = @json(array_column($persentase, 'target'));

    const ctxKehadiran = document.getElementById('grafikKehadiran').getContext('2d');
    const gradientKehadiran = ctxKehadiran.createLinearGradient(0, 0, 0, 300);
    gradientKehadiran.addColorStop(0, 'rgba(56, 53, 220, 0.28)');
    gradientKehadiran.addColorStop(1, 'rgba(56, 53, 220, 0)');

    new Chart(ctxKehadiran, {
        type: 'line',
        data: {
            labels: @json(array_column($persentase, 'bulan')),
            datasets: [{
                label: 'Persentase Kehadiran',
                data: persenKehadiran,
                fill: true,
                backgroundColor: gradientKehadiran,
                borderColor: '#3835dc',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 3,
                pointHoverRadius: 6,
                pointBackgroundColor: '#3835dc',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: { callback: value => value + '%' },
                    grid: { color: 'rgba(0, 0, 0, 0.05)' }
                },
                x: {
                    grid: { display: false },
                    ticks: { maxRotation: 0, minRotation: 0 }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: context => ' Kehadiran: ' + context.parsed.y + '%',
                        afterLabel: context => {
                            const index = context.dataIndex;
                            return ' ' + hadirKehadiran[index] + ' dari ' + targetKehadiran[index] + ' target absen';
                        }
                    }
                }
            }
        }
    });

    @if($kunjunganPerTujuan->sum('total') > 0)
    new Chart(document.getElementById('grafikKunjunganTujuan'), {
        type: 'doughnut',
        data: {
            labels: @json($kunjunganPerTujuan->pluck('label')),
            datasets: [{
                data: @json($kunjunganPerTujuan->pluck('total')),
                backgroundColor: ['#3835dc', '#50cd89', '#ffc700', '#f1416c', '#7239ea', '#009ef7', '#b5b5c3'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, boxWidth: 8, padding: 14, font: { size: 11 } }
                },
                tooltip: {
                    callbacks: {
                        label: context => ' ' + context.label + ': ' + context.parsed
                    }
                }
            }
        }
    });
    @endif

    new Chart(document.getElementById('grafikAktivitas'), {
        type: 'bar',
        data: {
            labels: @json(array_column($aktivitasBulanan, 'bulan')),
            datasets: [
                {
                    label: 'Kegiatan',
                    data: @json(array_column($aktivitasBulanan, 'kegiatan')),
                    backgroundColor: '#3835dc',
                    borderRadius: 4
                },
                {
                    label: 'Pembinaan',
                    data: @json(array_column($aktivitasBulanan, 'pembinaan')),
                    backgroundColor: '#50cd89',
                    borderRadius: 4
                },
                {
                    label: 'Kunjungan',
                    data: @json(array_column($aktivitasBulanan, 'kunjungan')),
                    backgroundColor: '#7239ea',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(0, 0, 0, 0.05)' }
                },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } }
            }
        }
    });
});
</script>

@endsection
