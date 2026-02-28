<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Home</title>
</head>
<body>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>You are logged in as user.</p>
    <p><a href="/comics">Lihat Daftar Komik</a></p>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
