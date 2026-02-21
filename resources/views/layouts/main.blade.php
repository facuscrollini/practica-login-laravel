<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <nav>
        <button type="button">
            <a href="/">Index</a>
        </button>
        <button type="button">
            <a href="/login">Login</a>
        </button>
        <button type="button">
            <a href="/register">Register</a>
        </button>

        @yield('content')
        
    </nav>
</body>

</html>