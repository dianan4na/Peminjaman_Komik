<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pinjam: {{ $comic->title }}</title>
</head>
<body>
    <h1>Pinjam: {{ $comic->title }}</h1>
    <p><a href="/comics/{{ $comic->slug }}">Kembali</a></p>

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/comics/{{ $comic->id }}/borrow">
        @csrf
        <div>
            <label>Quantity (tersedia: {{ $comic->stock ?? 0 }})</label>
            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ $comic->stock ?? 0 }}" required />
        </div>
        <button type="submit">Pinjam</button>
    </form>
</body>
</html>
