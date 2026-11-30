<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmilePro</title>
    <style>
        :root { --navy: #002941; --blue: #BDF0FD; --coral: #FD6E6E; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f8fcfe; color: var(--navy); font: 1rem/1.6 system-ui, sans-serif; }
        a { color: inherit; }
        a:focus-visible { outline: 3px solid currentColor; outline-offset: 5px; }
        .wrap { width: min(72rem, calc(100% - 2.5rem)); margin-inline: auto; }
        header { background: white; border-bottom: 1px solid #dcecf2; }
        .bar, nav, .actions { display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap; }
        .bar { justify-content: space-between; min-height: 4.5rem; padding-block: .75rem; }
        .brand { font-size: 1.55rem; font-weight: 800; letter-spacing: -.05em; text-decoration: none; }
        .brand span { color: #166780; }
        .hero { padding-block: clamp(1rem, 3vw, 2.5rem); }
        .hero-grid { display: grid; grid-template-columns: 1fr 1.12fr; min-height: 30rem; overflow: hidden; border-radius: 1.6rem; background: var(--blue); }
        .hero-copy { display: flex; flex-direction: column; justify-content: center; align-items: flex-start; padding: clamp(1.5rem, 5vw, 4rem); }
        .hero-image { display: block; width: 100%; height: 100%; min-height: 0; object-fit: cover; object-position: center 45%; }
        h1 { font-size: clamp(2.5rem, 5.3vw, 4.7rem); line-height: 1.02; letter-spacing: -.065em; margin: 0 0 1rem; }
        .hero p { max-width: 32ch; margin: 0; font-size: clamp(1rem, 1.6vw, 1.2rem); }
        .actions { margin-top: 1.75rem; }
        .button { border: 1px solid var(--navy); border-radius: .55rem; padding: .7rem 1rem; font-weight: 700; text-decoration: none; }
        .primary { background: var(--coral); border-color: transparent; color: var(--navy); }
        .primary:hover { background: #ff8c8c; }
        .modules { padding-block: clamp(1rem, 4vw, 3rem) 4rem; }
        .modules h2 { margin: 0 0 1.25rem; font-size: clamp(1.8rem, 3vw, 2.65rem); letter-spacing: -.045em; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr)); gap: 1rem; }
        .card { background: white; border: 1px solid #dcecf2; border-radius: 1rem; padding: 1.55rem; box-shadow: 0 .6rem 1.75rem #00294108; }
        .card::before { content: ''; display: block; width: 2rem; height: .3rem; border-radius: 1rem; margin-bottom: 1rem; background: var(--coral); }
        .card h3 { margin: 0; font-size: 1.2rem; }
        .card p { margin: .5rem 0 0; color: #365767; }
        footer { padding-block: 1.5rem 4rem; border-top: 1px solid #cbdde5; }
        .footer-content { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .75rem; font-size: .875rem; }
        .demo { position: fixed; right: 1rem; bottom: 1rem; z-index: 1; }
        .demo summary { cursor: pointer; background: var(--navy); color: white; border-radius: .6rem; padding: .65rem 1rem; font-weight: 700; }
        .demo-panel { position: absolute; right: 0; bottom: calc(100% + .5rem); width: min(17rem, calc(100vw - 2rem)); border: 1px solid #cbdde5; border-radius: .75rem; padding: .8rem; background: white; box-shadow: 0 .4rem 1.2rem #00294125; }
        .demo-panel p { margin: 0 0 .5rem; }
        .demo-panel a { display: block; padding: .5rem; border-radius: .35rem; }
        .demo-panel a[aria-current="true"] { background: var(--blue); font-weight: 700; }
        .demo-notice { border: 1px solid #cbdde5; border-left: .3rem solid var(--coral); border-radius: .6rem; background: white; padding: 1rem; }
        @media (max-width: 760px) {
            .hero-grid { grid-template-columns: 1fr; min-height: 0; border-radius: 1.1rem; }
            .hero-image { height: auto; aspect-ratio: 3 / 2; }
        }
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
            <div class="wrap hero-grid">
                <div class="hero-copy">
                <h1 id="home-title">Welkom bij SmilePro</h1>
                <p>Van een regelmatige controle tot een behandeling: bij SmilePro zorgen we samen voor een gezond gebit.</p>
                <div class="actions">
                    <a class="button primary" href="#mondzorg">Ontdek onze mondzorg <span aria-hidden="true">↓</span></a>
                </div>
                </div>
                <img class="hero-image" src="{{ asset('smilepro-hero.jpg') }}" width="1440" height="960" fetchpriority="high" alt="Een patiënt glimlacht naar haar tandarts tijdens een controle">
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
    <footer>
        <div class="wrap footer-content">
            <span>SmilePro · Mondzorgportaal</span>
            <a href="https://www.pexels.com/photo/a-woman-in-a-dental-chair-looking-at-her-dentist-4971504/">Foto: Gustavo Fring / Pexels</a>
        </div>
    </footer>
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
