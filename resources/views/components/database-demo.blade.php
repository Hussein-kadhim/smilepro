@if (app()->environment('local'))
    <link rel="stylesheet" href="{{ asset('database-demo.css') }}">
    <details class="database-demo">
        <summary><span class="database-demo-indicator" aria-hidden="true"></span>Demo scenario</summary>
        <div class="database-demo-panel">
            <div class="database-demo-title">Database testen <span>Lokaal</span></div>
            <a href="?demo=happy">
                <span class="database-demo-icon" aria-hidden="true">✓</span>
                <span><strong>Toon happy</strong><small>Lees de beschikbare gegevens.</small></span>
            </a>
            <a href="?demo=unhappy">
                <span class="database-demo-icon" aria-hidden="true">!</span>
                <span><strong>Toon unhappy</strong><small>Toon een echte databasefout.</small></span>
            </a>
        </div>
    </details>
@endif
