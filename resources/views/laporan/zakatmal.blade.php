<!DOCTYPE html>
<html>

<head>
    <title>Laporan Zakat Mal</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2 align="center">Laporan Data Zakat Mal</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah Harta</th>
                <th>Jumlah Zakat</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>Rp {{ number_format($item->jumlah_harta, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->jumlah_zakat, 0, ',', '.') }}</td>
                <td>{{ $item->catatan }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" align="right"><strong>Total Orang</strong></td>
                <td>{{ $totalOrang }}</td>
            </tr>
            <tr>
                <td colspan="4" align="right"><strong>Total Harta</strong></td>
                <td>Rp {{ number_format($totalHarta, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="4" align="right"><strong>Total Zakat</strong></td>
                <td>Rp {{ number_format($totalZakat, 0, ',', '.') }}</td>
            </tr>
        </tfoot>


    </table>
</body>

</html>