<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Kunjungan Wali Santri - PP. Salafiyah Syafi'iyah Sukorejo</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; font-size: 11px; }
        th { background-color: #1b84ff; color: white; font-weight: bold; }
        td.wrap { word-wrap: break-word; max-width: 250px; }
        .footer { margin-top: 20px; text-align: right; font-size: 11px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h2>DATA KUNJUNGAN WALI SANTRI</h2>
        <p>PP. Salafiyah Syafi'iyah Sukorejo</p>
        <p>Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:30px;">No</th>
                <th style="width:110px;">Nama Wali Santri</th>
                <th style="width:110px;">Wali Santri Dari Ananda</th>
                <th style="width:90px;">Asrama</th>
                <th style="width:110px;">Tujuan Saran</th>
                <th>Isi Saran</th>
                <th style="width:110px;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->wali_santri }}</td>
                <td>{{ $item->asrama }}</td>
                <td>{{ $item->tujuan_label }}</td>
                <td class="wrap">{{ $item->isi_saran ?? '-' }}</td>
                <td>{{ $item->created_at->translatedFormat('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;">Belum ada data kunjungan wali santri.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Sukorejo, {{ now()->translatedFormat('d F Y') }}<br>
        Total: {{ $kunjungan->count() }} data
    </div>
</body>
</html>
