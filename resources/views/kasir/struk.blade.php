<!DOCTYPE html>
<html>
<head>

    <title>Struk</title>

    <style>

        body{
            font-family: monospace;
            width: 300px;
            margin: auto;
        }

        .center{
            text-align:center;
        }

        hr{
            border:1px dashed black;
        }

        table{
            width:100%;
        }

    </style>

</head>
<body onload="window.print()">

<div class="center">

    <h3>MITRA KASIR</h3>

    <p>
        Jl. Toko No.123 <br>
        Telp: 08123456789
    </p>

</div>

<hr>

<table>

    <tr>
        <td>No Transaksi</td>
        <td>: #{{ $transaksi->id }}</td>
    </tr>

    <tr>
        <td>Tanggal</td>
        <td>: {{ date('d-m-Y', strtotime($transaksi->tanggal)) }}</td>
    </tr>

    <tr>
        <td>Jam</td>
        <td>: {{ date('H:i', strtotime($transaksi->tanggal)) }}</td>
    </tr>

    <tr>
        <td>Kasir</td>
        <td>: {{ $transaksi->kasir }}</td>
    </tr>

    <tr>
        <td>Pelanggan</td>
        <td>: {{ $transaksi->nama_pelanggan }}</td>
    </tr>

    <tr>
        <td>Pembayaran</td>
        <td>: {{ $transaksi->metode_pembayaran }}</td>
    </tr>

</table>

<hr>

@foreach($transaksi->detailTransaksi as $item)

<div>

    <strong>

        {{ $item->produk->nama_produk }}

    </strong>

    <table>

        <tr>

            <td>

                {{ $item->qty }}
                x
                {{ number_format($item->harga) }}

            </td>

            <td align="right">

                Rp {{ number_format($item->subtotal) }}

            </td>

        </tr>

    </table>

</div>

@endforeach

<hr>

<table>

    <tr>
        <td>Total Item</td>
        <td align="right">

            {{ $transaksi->total_item }}

        </td>
    </tr>

    <tr>
        <td><strong>TOTAL</strong></td>

        <td align="right">

            <strong>

                Rp {{ number_format($transaksi->total) }}

            </strong>

        </td>
    </tr>

    <tr>
        <td>BAYAR</td>

        <td align="right">

            Rp {{ number_format($transaksi->bayar) }}

        </td>
    </tr>

    <tr>
        <td>KEMBALI</td>

        <td align="right">

            Rp {{ number_format($transaksi->kembalian) }}

        </td>
    </tr>

</table>

<hr>

<div class="center">

    <p>

        TERIMA KASIH <br>
        SUDAH BERBELANJA!

    </p>

</div>

</body>
</html>