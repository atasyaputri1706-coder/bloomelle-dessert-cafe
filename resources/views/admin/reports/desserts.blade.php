
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dessert Bloomelle</title>

    <style>
        @page {
            margin: 35px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #49343b;
            font-size: 11px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #855263;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .brand {
            font-family: DejaVu Serif, serif;
            font-size: 27px;
            font-weight: bold;
            color: #855263;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #987b83;
            font-size: 10px;
            letter-spacing: 2px;
        }

        h2 {
            text-align: center;
            font-size: 17px;
            margin-bottom: 5px;
        }

        .date {
            text-align: center;
            color: #987b83;
            margin-bottom: 25px;
        }

        .summary {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }

        .summary td {
            width: 33.33%;
            background: #f8edef;
            border: 1px solid #ead8dd;
            padding: 13px;
            text-align: center;
        }

        .summary-label {
            color: #987b83;
            font-size: 10px;
            margin-bottom: 7px;
        }

        .summary-value {
            color: #855263;
            font-size: 16px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #855263;
            color: white;
            padding: 10px 7px;
            text-align: center;
            font-size: 10px;
        }

        .image {
            width: 65px;
            height: 55px;
            object-fit: cover;
        }

        table.data td {
            border: 1px solid #eadfe2;
            padding: 7px 5px;
            vertical-align: middle;
        }

        table.data tr:nth-child(even) {
            background: #fff7f8;
        }

        .center {
            text-align: center;
        }

        .price {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #987b83;
            font-size: 9px;
            border-top: 1px solid #ead8dd;
            padding-top: 12px;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="brand">Bloomelle</div>
        <div class="subtitle">DESSERT CAFÉ</div>
    </div>

    <h2>LAPORAN DATA DESSERT</h2>

    <div class="date">
        Dicetak pada: {{ now()->format('d F Y, H:i') }}
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Dessert</div>
                <div class="summary-value">{{ $totalDesserts }}</div>
            </td>

            <td>
                <div class="summary-label">Total Kategori</div>
                <div class="summary-value">{{ $totalCategories }}</div>
            </td>

            <td>
                <div class="summary-label">Total Harga Menu</div>
                <div class="summary-value">
                    Rp {{ number_format($totalValue, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No.</th>
                <th>ID Dessert</th>
                <th>Gambar</th>
                <th>Nama Dessert</th>
                <th>Komposisi</th>
                <th>Kategori</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($desserts as $index => $dessert)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center">
                        {{ $dessert->id_dessert }}
                    </td>
                    <td class="center">
                        @if ($dessert->gambar_pdf)
                            <img
                                src="{{ $dessert->gambar_pdf }}"
                                class="image"
                            >
                        @else
                            Tidak ada gambar
                        @endif
                    </td>
                    <td>{{ $dessert->nama_dessert }}</td>
                    <td>{{ $dessert->komposisi }}</td>
                    <td>{{ $dessert->kategori }}</td>
                    <td class="price">
                        Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data dessert.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">
        Bloomelle Dessert Café — A little sweetness in every bloom.
        <br>
        Laporan ini dibuat secara otomatis oleh sistem.
    </div>

</body>
</html>
