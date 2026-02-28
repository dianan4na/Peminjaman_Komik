<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Komik</title>
</head>
<body>
    <h1>Tambah Komik</h1>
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

    <form method="POST" action="/admin/comics" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Title</label>
            <input name="title" value="{{ old('title') }}" required />
        </div>
        <div>
            <label>Author</label>
            <input name="author" value="{{ old('author') }}" />
        </div>
        <div>
            <label>Stock</label>
            <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" />
        </div>
        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <div>
            <label>Cover (gambar)</label>
            <input type="file" name="cover" accept="image/*" />
        </div>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
