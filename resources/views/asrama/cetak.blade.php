<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <h2 class="text-center" style="margin: 0; line-height: 1.3;">Data Asrama</h2>

    @if($daerah)
        <h3 class="text-center" style="margin: 0; line-height: 1.3;">
            {{ $daerah->nama_daerah }} ({{ $daerah->wilayah }})
        </h3>
    @endif

    <h3 class="text-center" style="margin: 0; line-height: 1.3;">
        Pondok Pesantren Salafiyah Syafi'iyah Sukorejo
    </h3>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Kode</th>
                <th>Daerah</th>
                <th width="10%">Wilayah</th>
                <th>Kepala Kamar</th>
                <th>Wakil Kepala Kamar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($asrama as $i => $item)
                @php
                    $kepala = $item->kepalakamar->firstWhere('jabatan', 'Kepala Kamar');
                    $wakil = $item->kepalakamar->firstWhere('jabatan', 'Wakil Kamar');
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">{{ $item->kode }}</td>
                    <td>{{ $item->daerah?->nama_daerah }}</td>
                    <td class="text-center">{{ $item->daerah?->wilayah }}</td>
                    <td>
                        {{ $kepala?->nama ?? '-' }}
                        @if($kepala?->nis)
                            <span style="color: #666;">({{ $kepala->nis }})</span>
                        @endif
                    </td>
                    <td>
                        {{ $wakil?->nama ?? '-' }}
                        @if($wakil?->nis)
                            <span style="color: #666;">({{ $wakil->nis }})</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Data tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
