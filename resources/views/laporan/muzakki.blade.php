<!DOCTYPE html>
<html>

<head>
    <title>Laporan Muzakki</title>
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
    <h2 align="center">Laporan Data Muzakki</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Jumlah Jiwa</th>
                <th>Jenis Zakat</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->jumlah_jiwa }}</td>
                <td>{{ $item->jenis_zakat }}</td>
                <td>
                    @if($item->jenis_zakat == 'beras')
                    {{ $item->jumlah_beras }} Kg
                    @else
                    Rp {{ number_format($item->jumlah_uang, 0, ',', '.') }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" align="right"><strong>Total Jiwa</strong></td>
                <td>{{ $totalJiwa }}</td>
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