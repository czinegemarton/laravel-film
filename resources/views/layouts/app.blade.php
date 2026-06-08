<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Film Nyilvántartó</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #460000ff; }
        .button { padding: 10px 40px; background-color: #7f0000ff; color: white; text-decoration: none; border-radius: 5px; }
        .button:hover { background-color: #790000ff; }
        form input, form select, form textarea { padding: 5px; margin: 7px 1px; width: 250px; }
        .error { color: #ffd0d0; font-size: 0.9em; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('films.index') }}" class="button">Filmek</a>
        <a href="{{ route('films.create') }}" class="button">Új Film Hozzáadása</a>
    </nav>
    <hr>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>
