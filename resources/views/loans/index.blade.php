<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Data Peminjaman Saya</title>
</head>
<body>
    <h1>Data Peminjaman Saya</h1>
    <p><a href="/home">Kembali</a></p>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    @if($loans->isEmpty())
        <p>Tidak ada data peminjaman.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Komik</th>
                    <th>Jumlah</th>
                    <th>Dipinjam</th>
                    <th>Dikembalikan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td>{{ $loan->comic->title ?? '—' }}</td>
                        <td>{{ $loan->quantity }}</td>
                        <td>{{ $loan->borrowed_at }}</td>
                        <td>{{ $loan->returned_at ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
