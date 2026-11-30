@if (app()->environment('local'))
    <link rel="stylesheet" href="{{ asset('database-demo.css') }}">
    <details class="database-demo">
        <summary>Demo scenario</summary>
        <div class="database-demo-panel">
            <strong>Database testen</strong>
            <a href="?demo=happy"><strong>Toon happy</strong><span>Lees uit de normale database.</span></a>
            <a href="?demo=unhappy"><strong>Toon unhappy</strong><span>Laat een lokale databasequery mislukken.</span></a>
        </div>
    </details>
@endif
