<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Тестовое задание</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<nav>
    <a href="{{ route('products.index') }}">Товары</a>
</nav>

<main>
    @yield('content')
</main>
</body>
</html>
