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
        .primary { background: var(--coral); border-color: transparent; color: var(--navy); }
        .modules { padding-block: 2.75rem 4rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr)); gap: 1rem; }
        .card { display: flex; flex-direction: column; background: white; border: 1px solid #cbdde5; border-radius: .9rem; padding: 1.4rem; }
        .card h3 { margin: 0; }
        .card p { flex: 1; }
        footer { padding-block: 1.25rem; border-top: 1px solid #cbdde5; }
        .demo { position: fixed; right: 1rem; bottom: 1rem; z-index: 1; }
        .demo summary { cursor: pointer; background: var(--navy); color: white; border-radius: .6rem; padding: .65rem 1rem; font-weight: 700; }
        .demo-panel { position: absolute; right: 0; bottom: calc(100% + .5rem); width: min(17rem, calc(100vw - 2rem)); border: 1px solid #cbdde5; border-radius: .75rem; padding: .8rem; background: white; box-shadow: 0 .4rem 1.2rem #00294125; }
        .demo-panel p { margin: 0 0 .5rem; }
        .demo-panel a { display: block; padding: .5rem; border-radius: .35rem; }
        .demo-panel a[aria-current="true"] { background: var(--blue); font-weight: 700; }
        .demo-notice { border: 1px solid #cbdde5; border-left: .3rem solid var(--coral); border-radius: .6rem; background: white; padding: 1rem; }
    </style>
</head>
<body>
    @php
        $demoBeschikbaar = app()->environment('local');
        $toonUnhappy = $demoBeschikbaar && request()->query('demo') === 'unhappy';
    @endphp
    <header>
        <div class="wrap bar">
            <a class="brand" href="{{ route('home') }}">Smile<span>Pro</span></a>
            <nav aria-label="Hoofdnavigatie">
                @if (auth()->check() || session()->has('ingelogde_gebruiker'))
                    <a class="button primary" href="{{ route('dashboard') }}">Mijn omgeving</a>
                @else
                    <a class="button primary" href="{{ route('login') }}">Inloggen</a>
                @endif
            </nav>
        </div>
    </header>
    <main>
        <section class="hero" aria-labelledby="home-title">
            <div class="wrap">
                <h1 id="home-title">Welkom bij SmilePro</h1>
                <p>Van een regelmatige controle tot een behandeling: bij SmilePro zorgen we samen voor een gezond gebit.</p>
                <div class="actions">
                    <a class="button primary" href="#mondzorg">Ontdek onze mondzorg</a>
                </div>
            </div>
        </section>
        <section class="wrap modules" id="mondzorg" aria-labelledby="modules-title">
            <h2 id="modules-title">Onze mondzorg</h2>
            @if ($toonUnhappy)
                <p class="demo-notice" role="status">De informatie over onze behandelingen is momenteel niet beschikbaar.</p>
            @else
            <div class="grid">
                <article class="card">
                    <h3>Controle</h3>
                    <p>De tandarts controleert je gebit en tandvlees. Zo kun je eventuele problemen vroeg aanpakken.</p>
                </article>
                <article class="card">
                    <h3>Mondhygiëne</h3>
                    <p>De mondhygiënist helpt je met gebitsreiniging en advies voor de dagelijkse verzorging van je gebit.</p>
                </article>
                <article class="card">
                    <h3>Behandelingen</h3>
                    <p>Als er iets aan je gebit moet gebeuren, bespreekt de tandarts welke behandeling bij je past.</p>
                </article>
            </div>
            @endif
        </section>
    </main>
    <footer><div class="wrap">SmilePro · Mondzorgportaal</div></footer>
    @if ($demoBeschikbaar)
        <details class="demo">
            <summary>Demo scenario</summary>
            <div class="demo-panel">
                <p>Lopend scenario: <strong>{{ $toonUnhappy ? 'Unhappy' : 'Happy' }}</strong></p>
                <a href="{{ route('home', ['demo' => 'happy']) }}#mondzorg" @if (! $toonUnhappy) aria-current="true" @endif>Toon happy</a>
                <a href="{{ route('home', ['demo' => 'unhappy']) }}#mondzorg" @if ($toonUnhappy) aria-current="true" @endif>Toon unhappy</a>
            </div>
        </details>
    @endif
</body>
</html>
