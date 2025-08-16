<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Stok Barang</title>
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

        .status-aman {
            color: green;
            font-weight: bold;
        }

        .status-kurang {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Laporan Stok Barang</h2>
    <p style="text-align: center;">Klik Data Tabel Untuk Melihat Detail</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>SKU</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produk as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->kategori->nama ?? '-' }}</td>
                    <td>{{ $item->supplier->nama ?? '-' }}</td>
                    <td>{{ $item->realstok }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>
                        @if ($item->realstok >= $item->stok)
                            <span class="status-aman">Aman</span>
                        @else
                            <span class="status-kurang">Kurang</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
