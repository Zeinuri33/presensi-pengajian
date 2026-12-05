<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 18pt 22pt 16pt 22pt; }
        body { font-family: Arial, sans-serif; font-size: 9.5pt; line-height: 1.15; margin: 0; }
        h2, h3 { text-align: center; margin: 0; }
        h2 { font-size: 13pt; }
        h3 { font-size: 10pt; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6pt;
        }
        th, td {
            border: 1px solid #000;
            padding: 5pt 3pt;
            text-align: center;
        }
        th { background: #f2f2f2; }
        .ttd {
            page-break-inside: avoid;
        }
        .ttd td {
            border: none; /* hapus border di bagian ttd */
            padding: 0;
        }
    </style>
</head>
<body>

<h2>JADWAL KHIDMAT KETUA KAMAR DAN WAKIL</h2>
<h3>DI PENDOPO PENGASUH</h3>
<h3>BIDANG KEPESANTRENAN</h3>
<h3>Bulan {{ $bulanTahun }}</h3>

<table>
    <thead>
        <tr>
            <th>TANGGAL</th>
            <th>PAGI</th>
            <th>SIANG</th>
            <th>MALAM</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jadwal as $tanggal => $shift)
        <tr>
            <td>{{ $tanggal }}</td>
            <td>{{ $shift['Pagi'] }}</td>
            <td>{{ $shift['Siang'] }}</td>
            <td>{{ $shift['Malam'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Bagian TTD -->
<table class="ttd" style="width: 100%; margin-top: 27px; margin-bottom: 45px;">
    <tr>
        <td style="width: 50%; text-align: left; vertical-align: bottom;">
            @php
                $url = $url ?? url()->full(); // dari controller atau default url saat ini
                $qr = base64_encode(QrCode::format('svg')->size(100)->generate($url));
            @endphp

            <img src="data:image/svg+xml;base64, {!! $qr !!}" width="70" alt="QR Code"><br>
            <small style="font-size: 8px; line-height: 1.2;">
                Dokumen ini dicetak dari Sistem Absensi Pengajian<br>
                Sub Bag. Asrama Putra P2S3.<br>
                Scan QR untuk membuka halaman ini
            </small>
        </td>
        <td style="width: 50%; vertical-align: top; text-align: left; padding-left: 50px;">
            Sukorejo, {{ now()->translatedFormat('d F Y') }}<br>
            Kasubag. Asrama,<br>
            <br>
            <br>
            <br>
            <br>
            <b>Iyus Ramdhani, S.Pd.I</b>
        </td>
    </tr>
</table>

</body>
</html>
