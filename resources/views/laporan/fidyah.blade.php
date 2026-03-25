<!DOCTYPE html>
<html>

<head>
    <title>Laporan Fidyah</title>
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
    <h2 align="center">Laporan Data Fidyah</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis Bayar</th>
                <th>Jumlah Hari</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ ucfirst($item->jenis_bayar) }}</td>
                <td>{{ $item->jumlah_hari }}</td>
                <td>
                    @if($item->jenis_bayar === 'beras')
                    {{ $item->jumlah_beras }} Kg
                    @else
                    Rp {{ number_format($item->jumlah_uang, 0, ',', '.') }}
                    @endif
                </td>
                <td>{{ $item->catatan }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" align="right"><strong>Total Orang</strong></td>
                <td>{{ $totalOrang }}</td>
            </tr>
            <tr>
                <td colspan="5" align="right"><strong>Total Beras</strong></td>
                <td>{{ $totalBeras }} Kg</td>
            </tr>
            <tr>
                <td colspan="5" align="right"><strong>Total Uang</strong></td>
                <td>Rp {{ number_format($totalUang, 0, ',', '.') }}</td>
            </tr>
        </tfoot>


    </table>
</body>

</html>