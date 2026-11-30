<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmilePro</title>
    <style>
        :root { --navy: #002941; --blue: #BDF0FD; --coral: #FD6E6E; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f6fbfd; color: var(--navy); font: 1rem/1.55 system-ui, sans-serif; }
        a { color: inherit; }
        a:focus-visible { outline: 3px solid currentColor; outline-offset: 5px; }
        .wrap { width: min(72rem, calc(100% - 2.5rem)); margin-inline: auto; }
        header { background: var(--navy); color: white; }
        .bar, nav, .actions { display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; }
        .bar { justify-content: space-between; min-height: 4.5rem; padding-block: .75rem; }
        .brand { font-size: 1.55rem; font-weight: 800; letter-spacing: -.05em; text-decoration: none; }
        .brand span { color: var(--blue); }
        .hero { background: var(--blue); }
        .hero .wrap { padding-block: clamp(3rem, 8vw, 7rem); }
        h1 { max-width: 15ch; font-size: clamp(2.6rem, 6vw, 5.4rem); line-height: 1; letter-spacing: -.065em; margin: .5rem 0 1rem; }
        .hero p { max-width: 36rem; }
        .actions { margin-top: 1.75rem; }
        .button { border: 1px solid var(--navy); border-radius: .55rem; padding: .7rem 1rem; font-weight: 700; text-decoration: none; }
        .primary { background: var(--coral); border-color: transparent; }
        .modules { padding-block: 2.75rem 4rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr)); gap: 1rem; }
        .card { display: flex; flex-direction: column; background: white; border: 1px solid #cbdde5; border-radius: .9rem; padding: 1.4rem; }
        .card h3 { margin: 0; }
        .card p { flex: 1; }
        .card a { font-weight: 700; }
        footer { padding-block: 1.25rem; border-top: 1px solid #cbdde5; }
    </style>
</head>
<body>
    <header>
        <div class="wrap bar">
            <a class="brand" href="{{ route('home') }}">Smile<span>Pro</span></a>
            <nav aria-label="Hoofdnavigatie">
                <a href="{{ route('afspraken.index') }}">Mijn afspraken</a>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @auth
                    <a href="{{ route('profile.edit') }}">Mijn profiel</a>
                @endauth
            </nav>
        </div>
    </header>
    <main>
        <section class="hero" aria-labelledby="home-title">
            <div class="wrap">
                @php($naam = auth()->user()?->name ?? session('ingelogde_gebruiker.naam'))
                <p>{{ filled($naam) ? "Welkom, {$naam}." : 'Je profielgegevens zijn niet beschikbaar.' }}</p>
                <h1 id="home-title">Jouw mondzorg, op één plek</h1>
                <p>Bekijk je afspraken, controleer of ze bevestigd zijn en beheer je SmilePro-account.</p>
                <div class="actions">
                    <a class="button primary" href="{{ route('afspraken.index') }}">Bekijk mijn afspraken</a>
                    <a class="button" href="{{ route('dashboard') }}">Open dashboard</a>
                </div>
            </div>
        </section>
        <section class="wrap modules" aria-labelledby="modules-title">
            <h2 id="modules-title">Jouw portaal</h2>
            <div class="grid">
                <article class="card">
                    <h3>Mijn afspraken</h3>
                    <p>Bekijk de datum, tijd, behandeling en status van je eigen afspraken.</p>
                    <a href="{{ route('afspraken.index') }}">Naar mijn afspraken</a>
                </article>
                <article class="card">
                    <h3>Dashboard</h3>
                    <p>Bekijk je portaaloverzicht. Praktijkmanagers zien hier ook de praktijkcijfers.</p>
                    <a href="{{ route('dashboard') }}">Naar het dashboard</a>
                </article>
                @auth
                    <article class="card">
                        <h3>Mijn profiel</h3>
                        <p>Beheer je naam, e-mailadres en accountinstellingen.</p>
                        <a href="{{ route('profile.edit') }}">Naar mijn profiel</a>
                    </article>
                @endauth
            </div>
        </section>
    </main>
    <footer><div class="wrap">SmilePro · Mondzorgportaal</div></footer>
</body>
</html>
