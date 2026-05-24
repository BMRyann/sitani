<!DOCTYPE html>
<html>
<head>
    <title>Laporan Produksi Jagung</title>

    <style>

        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
        }

        h2 {
            text-align: center;
        }

    </style>

</head>

<body>

    <h2>Laporan Produksi Jagung</h2>

    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>Periode</th>
                <th>Total Produksi</th>
                <th>Persentase Dinas</th>
                <th>Persentase Penjualan</th>
            </tr>

        </thead>

        <tbody>

            @foreach($laporans as $laporan)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $laporan->periode }}</td>

                    <td>{{ $laporan->total_produksi }} Kg</td>

                    <td>{{ number_format($laporan->persentase_dinas, 2) }}%</td>

                    <td>{{ number_format($laporan->persentase_jual, 2) }}%</td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>