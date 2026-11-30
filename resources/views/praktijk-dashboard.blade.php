<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | SmilePro</title>
</head>
<body>
    <nav aria-label="Hoofdnavigatie"><a href="{{ route('home') }}">SmilePro</a></nav>
    <main>
        <h1>Dashboard</h1>
        @if ($overzicht === null)
            <p role="status">Er zijn geen dashboardgegevens beschikbaar.</p>
        @else
            <dl>
                <dt>Afspraken</dt>
                <dd>{{ $overzicht['afspraken'] }}</dd>
                <dt>Afgeronde behandelingen</dt>
                <dd>{{ $overzicht['behandelingen'] }}</dd>
                <dt>Omzet uit betaalde facturen</dt>
                <dd>€ {{ number_format((float) $overzicht['omzet'], 2, ',', '.') }}</dd>
            </dl>
        @endif
    </main>
</body>
</html>
