<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="/register">
        @csrf
        <div>
            <label>Name</label>
            <input name="name" value="{{ old('name') }}" required />
        </div>
        <div>
            <label>Username</label>
            <input name="username" value="{{ old('username') }}" required />
        </div>
        <div>
            <label>Password</label>
            <input name="password" type="password" required />
        </div>
        <div>
            <label>Confirm Password</label>
            <input name="password_confirmation" type="password" required />
        </div>
        <button type="submit">Register</button>
    </form>
    <p>Already have account? <a href="/login">Login</a></p>
</body>
</html>
