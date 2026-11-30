<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mijn afspraken | SmilePro</title>
    <style>
        body { margin: 0; color: #002941; background: #f6fbfd; font: 1rem/1.5 system-ui, sans-serif; }
        nav, main { width: min(56rem, calc(100% - 2rem)); margin: 1.5rem auto; }
        nav a { color: inherit; margin-right: 1rem; }
        ul { display: grid; gap: .75rem; list-style: none; padding: 0; }
        li, [role=status] { border: 1px solid #cbdde5; border-radius: .75rem; padding: 1rem; background: white; }
        h2, li p { margin: 0 0 .4rem; }
    </style>
</head>
<body>
    <nav aria-label="Hoofdnavigatie">
        <a href="{{ route('home') }}">SmilePro</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>
    <main>
        <h1>Mijn afspraken</h1>
        @if ($afspraken->isEmpty())
            <p role="status">Er zijn geen afspraken beschikbaar.</p>
        @else
            <ul>
                @foreach ($afspraken as $afspraak)
                    <li>
                        <h2>{{ $afspraak->Naam }}</h2>
                        <p>{{ $afspraak->Datum }} · {{ substr($afspraak->Starttijd, 0, 5) }}–{{ substr($afspraak->Eindtijd, 0, 5) }}</p>
                        <p>Status: {{ $afspraak->Status }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </main>
</body>
</html>
