<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Komik</title>
</head>
<body>
    <h1>Daftar Komik</h1>
    <p><a href="/">Beranda</a> | <a href="/login">Login</a></p>
    @if($comics->isEmpty())
        <p>Tidak ada komik.</p>
    @else
        <ul>
            @foreach($comics as $comic)
                <li style="margin-bottom:12px;">
                    @if(!empty($comic->cover))
                        @php
                            $coverUrl = (strpos($comic->cover, 'uploads/') === 0) ? asset($comic->cover) : asset('storage/'.$comic->cover);
                        @endphp
                        <img src="{{ $coverUrl }}" alt="cover" style="max-width:120px;max-height:120px;vertical-align:middle;margin-right:8px;" />
                    @endif
                    <a href="/comics/{{ $comic->slug }}">{{ $comic->title }}</a>
                    <small>oleh {{ $comic->author ?? 'Unknown' }}</small>
                    <div><strong>Stock:</strong> {{ $comic->stock ?? 0 }}</div>
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
