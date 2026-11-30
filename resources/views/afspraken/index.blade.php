<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mijn afspraken | SmilePro</title>
</head>
<body>
    <nav aria-label="Hoofdnavigatie"><a href="{{ route('home') }}">SmilePro</a></nav>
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
