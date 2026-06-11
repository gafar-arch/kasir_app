<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>

    <style>

        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

    </style>

</head>
<body>

<h2>
    Laporan Penjualan
</h2>

<table>

    <thead>

        <tr>

            <th>No</th>
            <th>Tanggal</th>
            <th>Total</th>

        </tr>

    </thead>

    <tbody>

        @foreach($transaksi as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                {{ $item->created_at->format('d-m-Y') }}
            </td>

            <td>
                Rp {{ number_format($item->total) }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

<h3>

    Total Pendapatan:
    Rp {{ number_format($totalPendapatan) }}

</h3>

</body>
</html>