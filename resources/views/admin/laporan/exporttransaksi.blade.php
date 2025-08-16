<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Barang</title>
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

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #d0f0c0;
        }

        h2 {
            text-align: center;
            margin-bottom: 0;
        }

        .masuk {
            color: green;
            font-weight: bold;
        }

        .keluar {
            color: red;
            font-weight: bold;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }
    </style>
</head>

<body>
    <h2>Laporan Transaksi Barang</h2>
    <p style="text-align: center;">Data Transaksi Masuk & Keluar</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $tr)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($tr->tanggal_transaksi)->format('d-m-Y') }}</td>
                    <td class="{{ $tr->jenis_transaksi === 'masuk' ? 'masuk' : 'keluar' }}">
                        {{ ucfirst($tr->jenis_transaksi) }}
                    </td>
                    <td>{{ $tr->produk->nama ?? '-' }}</td>
                    <td>{{ $tr->jumlah }}</td>
                    <td class="status">{{ $tr->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
