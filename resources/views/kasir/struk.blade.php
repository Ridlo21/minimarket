<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Belanja</title>

    <style>
        body {
            font-family: monospace;
            font-size: 12px;
        }

        .struk {
            width: 280px;
            /* ukuran thermal */
            margin: auto;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        @media print {
            body {
                margin: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="struk">

        <div class="center">
            <strong>MINIMARKET</strong><br>
            SEMUA ADA DI SINI<br>
            Jl. KH. Agus Salim<br>
            Banyuwangi
        </div>

        <div class="line"></div>

        <table>
            <tr>
                <td>No. Struk</td>
                <td class="right">{{ \Carbon\Carbon::parse($sale->tanggal)->format('Ymd') . '-' . $sale->id }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td class="right">{{ $sale->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td class="right">{{ $sale->user->name }}</td>
            </tr>
        </table>

        <div class="line"></div>

        <table>
            @foreach ($sale->details as $item)
                <tr>
                    <td colspan="2">{{ $item->product->nama }}</td>
                </tr>
                <tr>
                    <td>{{ $item->qty }} x {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td class="right">
                        {{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </table>

        <div class="line"></div>

        <table>
            <tr>
                <td>Subtotal</td>
                <td class="right">{{ number_format($sale->total, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Bayar</td>
                <td class="right">{{ number_format($sale->bayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td class="right">{{ number_format($sale->kembalian, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="line"></div>

        <div class="center">
            TERIMA KASIH<br>
            ATAS KUNJUNGAN ANDA
        </div>

    </div>
    <script>
        window.onfocus = setTimeout(function() {
            window.close();
        }, 1000);
    </script>
</body>

</html>
