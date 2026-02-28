<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $comic->title }}</title>
</head>
<body>
    <h1>{{ $comic->title }}</h1>
    @if(!empty($comic->cover))
        @php
            $coverUrl = (strpos($comic->cover, 'uploads/') === 0) ? asset($comic->cover) : asset('storage/'.$comic->cover);
        @endphp
        <div>
            <img src="{{ $coverUrl }}" alt="cover" style="max-width:320px;max-height:480px;" />
        </div>
    @endif
    <p><strong>Author:</strong> {{ $comic->author ?? 'Unknown' }}</p>
    <p><strong>Stock:</strong> {{ $comic->stock ?? 0 }}</p>
    <p>{{ $comic->description }}</p>
    <p><a href="/comics">Kembali ke daftar</a></p>
    @auth
        <p><a href="/comics/{{ $comic->id }}/borrow">Pinjam</a></p>
    @else
        <p><a href="/login">Login untuk meminjam</a></p>
    @endauth
</body>
</html>
