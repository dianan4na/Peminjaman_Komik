<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - Komik</title>
</head>
<body>
    <h1>Admin - Daftar Komik</h1>
    <p><a href="/admin">Dashboard</a> | <a href="/admin/comics/create">Tambah Komik</a></p>

    @if($comics->isEmpty())
        <p>Tidak ada komik.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Stock</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comics as $comic)
                    <tr>
                        <td>
                            @if(!empty($comic->cover))
                                @php
                                    $coverUrl = (strpos($comic->cover, 'uploads/') === 0) ? asset($comic->cover) : asset('storage/'.$comic->cover);
                                @endphp
                                <img src="{{ $coverUrl }}" alt="cover" style="max-width:80px;max-height:80px;" />
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $comic->title }}</td>
                        <td>{{ $comic->author }}</td>
                        <td>{{ $comic->stock ?? 0 }}</td>
                        <td>{{ $comic->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="/admin/comics/{{ $comic->id }}/edit">Edit</a>
                            <form action="/admin/comics/{{ $comic->id }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus komik?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
