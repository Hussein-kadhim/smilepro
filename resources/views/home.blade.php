<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmilePro</title>
    <style>
        body { margin: 0; background: #BDF0FD; color: #002941; font: 1rem system-ui, sans-serif; }
        main { max-width: 48rem; margin: 4rem auto; padding: 2rem; }
        nav { display: flex; flex-wrap: wrap; gap: 1rem; }
        a { padding: .75rem 1rem; border-radius: .5rem; color: #002941; background: #FD6E6E; }
    </style>
</head>
<body>
    <main>
        <h1>SmilePro</h1>
        <p>Welkom, {{ auth()->user()?->name ?? session('ingelogde_gebruiker.naam', 'bij SmilePro') }}.</p>
        <nav aria-label="Hoofdnavigatie">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if (Route::has('afspraken.index') && session('ingelogde_gebruiker.rol') === 'Patient')
                <a href="{{ route('afspraken.index') }}">Mijn afspraken</a>
            @endif
        </nav>
    </main>
</body>
</html>
