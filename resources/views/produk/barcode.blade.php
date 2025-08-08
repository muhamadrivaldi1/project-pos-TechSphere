<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Barcode</title>

    <style>
        .text-center {
            text-align: center;
        }

        .barcode-box {
            border: 1px solid #333;
            padding: 10px;
            width: 33%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            @php $no = 1; @endphp
            @foreach ($dataproduk as $produk)
                <td class="text-center barcode-box">
                    <p><strong>{{ $produk->nama_produk }}</strong><br>
                    Rp {{ format_uang($produk->harga_jual) }}</p>
                    
                    {!! DNS1D::getBarcodeHTML($produk->kode_produk, 'C128', 2, 60) !!}
                    
                    <div>{{ $produk->kode_produk }}</div>
                </td>

                @if ($no++ % 3 == 0)
                    </tr><tr>
                @endif
            @endforeach
        </tr>
    </table>
</body>
</html>
