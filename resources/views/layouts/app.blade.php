<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel App</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>

        body { font-family: sans-serif; line-height: 1.6; margin: 0; padding: 0; }
        nav { background: #333; padding: 1rem; color: white; display: flex; gap: 20px; }
        nav a { color: #fff; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        nav a.active { color: #ffca28; }
        .container { padding: 20px; max-width: 1200px; margin: auto; }
        form { display: inline; }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('posts.index') }}" class="{{ request()->routeIs('posts.*') ? 'active' : '' }}">
            Visi ieraksti
        </a>
        <a href="{{ route('contacts.index') }}" class="{{ request()->routeIs('contacts.*') ? 'active' : '' }}">
            Kontakti
        </a>
        <a href="{{ route('about.index') }}" class="{{ request()->routeIs('about.*') ? 'active' : '' }}">
            About
        </a>
        <a href="/colors" class="{{ request()->is('colors') ? 'active' : '' }}">Krāsas</a>
    </nav>

    <div class="container">
        {{ $slot }}
    </div>

</body>
</html>