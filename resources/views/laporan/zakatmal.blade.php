<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Zakat Mal - {{ date('d/m/Y') }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }

        /* Header Laporan */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
        }

        .header h2 {
            text-transform: uppercase;
            margin: 0;
            font-size: 18px;
            color: #000;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }

        /* Tabel Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #f8fafc;
            color: #475569;
            text-transform: uppercase;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 0.5px;
            padding: 10px 8px;
            border: 1px solid #e2e8f0;
        }

        td {
            padding: 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Baris Zebra */
        tbody tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        /* Footer/Total Area (Floating Right) */
        .summary-wrapper {
            margin-top: 20px;
            width: 45%;
            float: right;
        }

        .total-box {
            background-color: #f1f5f9;
            font-weight: bold;
        }

        .clear { clear: both; }

        .timestamp {
            margin-top: 50px;
            font-size: 9px;
            color: #94a3b8;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Data Zakat Mal</h2>
        <p>Aplikasi Zakat Ramadhan - Tahun {{ date('Y') }} / {{ date('Y') - 579 }} H</p>
        <p style="font-size: 10px;">Dicetak pada: {{ date('d F Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Muzakki</th>
                <th width="20%">Jumlah Harta</th>
                <th width="20%">Jumlah Zakat</th>
                <th width="30%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="font-bold">{{ $item->nama }}</td>
                <td class="text-right">Rp {{ number_format($item->jumlah_harta, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($item->jumlah_zakat, 0, ',', '.') }}</td>
                <td style="color: #64748b; font-size: 10px;">{{ $item->catatan ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Ringkasan Total Sesuai Laporan Lain -->
    <div class="summary-wrapper">
        <table>
            <tr class="total-box">
                <td width="60%">Total Muzakki</td>
                <td width="40%" class="text-right">{{ $data->count() }} Jiwa</td>
            </tr>
            <tr class="total-box">
                <td>Total Harta</td>
                <td class="text-right">Rp {{ number_format($totalHarta, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-box">
                <td>Total Zakat Terkumpul</td>
                <td class="text-right">Rp {{ number_format($totalZakat, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="clear"></div>

    <div class="timestamp">
        * Dokumen laporan zakat mal ini dihasilkan secara otomatis oleh sistem.
    </div>

</body>
</html>