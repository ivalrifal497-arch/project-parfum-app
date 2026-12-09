<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - Parfumé Atelier</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #111; padding-bottom: 10px; }
        .header h2 { margin: 0; letter-spacing: 1px; }
        .header p { margin: 4px 0 0; color: #555; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 7px 8px; text-align: left; }
        th { background-color: #181b1f; color: #fff; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PARFUMÉ ATELIER</h2>
        <p>Laporan Data Koleksi Produk Parfum • Dicetak pada {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th>Nama Produk</th>
                <th>Brand</th>
                <th>Kategori Aroma</th>
                <th>Volume</th>
                <th>Gender</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perfumes as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->brand }}</td>
                <td>{{ $item->category }}</td>
                <td>{{ $item->volume }}</td>
                <td>{{ $item->gender }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>