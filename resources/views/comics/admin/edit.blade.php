<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Komik</title>
</head>
<body>
    <h1>Edit Komik</h1>
    <p><a href="/admin/comics">Kembali</a></p>

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/comics/{{ $comic->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label>Title</label>
            <input name="title" value="{{ old('title', $comic->title) }}" required />
        </div>
        <div>
            <label>Author</label>
            <input name="author" value="{{ old('author', $comic->author) }}" />
        </div>
        <div>
            <label>Stock</label>
            <input type="number" name="stock" value="{{ old('stock', $comic->stock ?? 0) }}" min="0" />
        </div>
        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description', $comic->description) }}</textarea>
        </div>
        <div>
            <label>Current Cover</label>
            @if(!empty($comic->cover))
                <div>
                    @php
                        $coverUrl = (strpos($comic->cover, 'uploads/') === 0) ? asset($comic->cover) : asset('storage/'.$comic->cover);
                    @endphp
                    <img src="{{ $coverUrl }}" alt="cover" style="max-width:200px;max-height:200px;" />
                </div>
            @else
                <div>Tidak ada gambar</div>
            @endif
        </div>
        <div>
            <label>Ganti Cover (gambar)</label>
            <input type="file" name="cover" accept="image/*" />
        </div>
        <button type="submit">Update</button>
    </form>
</body>
</html>
