<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}</p>
    <p>You are logged in as admin.</p>

    <p><a href="/admin/comics/create">Tambah Komik Baru</a> | <a href="/logout" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a></p>

    <form id="logout-form" method="POST" action="/logout" style="display:none">@csrf</form>

    <h2>Daftar Komik</h2>

    @if(isset($comics) && $comics->isEmpty())
        <p>Tidak ada komik.</p>
    @else
        <table border="1" cellpadding="6" style="border-collapse:collapse; width:100%">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comics as $comic)
                    <tr>
                        <td>{{ $comic->title }}</td>
                        <td>{{ $comic->author }}</td>
                        <td>{{ $comic->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="/comics/{{ $comic->slug }}">View</a>
                            |
                            <a href="/admin/comics/{{ $comic->id }}/edit">Edit</a>
                            |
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
