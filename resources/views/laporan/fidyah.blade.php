<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Fidyah - {{ date('d/m/Y') }}</title>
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
            vertical-align: middle;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Baris Zebra */
        tbody tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        /* Footer/Total Area */
        .summary-wrapper {
            margin-top: 20px;
            width: 40%;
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
        <h2>Laporan Data Fidyah</h2>
        <p>Aplikasi Zakat Ramadhan - Tahun {{ date('Y') }}</p>
        <p style="font-size: 10px;">Dicetak pada: {{ date('d F Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Muzakki</th>
                <th width="12%">Jenis Bayar</th>
                <th width="10%">Durasi</th>
                <th width="18%">Total Bayar</th>
                <th width="35%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="font-bold">{{ $item->nama }}</td>
                <td class="text-center" style="text-transform: capitalize;">{{ $item->jenis_bayar }}</td>
                <td class="text-center">{{ $item->jumlah_hari }} Hari</td>
                <td class="text-right">
                    @if($item->jenis_bayar === 'beras')
                        {{ number_format($item->jumlah_beras, 1, ',', '.') }} Kg
                    @else
                        Rp {{ number_format($item->jumlah_uang, 0, ',', '.') }}
                    @endif
                </td>
                <td style="color: #64748b; font-size: 10px;">{{ $item->catatan ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Ringkasan Total -->
    <div class="summary-wrapper">
        <table>
            <tr class="total-box">
                <td width="60%">Total Orang</td>
                <td width="40%" class="text-right">{{ $totalOrang }} Jiwa</td>
            </tr>
            <tr class="total-box">
                <td>Total Beras</td>
                <td class="text-right">{{ number_format($totalBeras, 1, ',', '.') }} Kg</td>
            </tr>
            <tr class="total-box">
                <td>Total Uang Tunai</td>
                <td class="text-right">Rp {{ number_format($totalUang, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="clear"></div>

    <div class="timestamp">
        * Dokumen laporan fidyah ini dihasilkan secara otomatis oleh sistem.
    </div>

</body>
</html>