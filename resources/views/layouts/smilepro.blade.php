<!DOCTYPE html>
<html lang="nl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SmilePro' }} - SmilePro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset($stylesheet ?? 'css/style.css') }}">
    @stack('styles')
</head>
<body>
    <div class="overlay"></div>

    <div class="sp-shell">
        <aside class="sp-sidebar navbar">
            <div class="d-flex align-items-center justify-content-between w-100 mb-2">
                <a href="{{ route('home') }}" class="sp-sidebar-brand mb-0">
                    <span class="sp-brand-icon"><i class="fa-solid fa-tooth"></i></span>
                    <span>SmilePro</span>
                </a>
                <button type="button" class="close-menu" aria-label="Menu sluiten">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="sp-sidebar-label">Platform</div>

            <ul class="sp-sidebar-nav w-100">
                <li>
                    <a href="{{ route('dashboard') }}" @class(['active' => ($active ?? '') === 'dashboard'])>
                        <i class="fa-solid fa-border-all"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('afspraken.index') }}" @class(['active' => ($active ?? '') === 'afspraken'])>
                        <i class="fa-regular fa-calendar"></i>
                        <span>Mijn afspraken</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('agenda.index') }}" @class(['active' => ($active ?? '') === 'agenda'])>
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Agendaoverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('planning.index') }}" @class(['active' => ($active ?? '') === 'planning'])>
                        <i class="fa-solid fa-clipboard-list"></i>
                        <span>Planningsoverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dossier.index') }}" @class(['active' => ($active ?? '') === 'dossier'])>
                        <i class="fa-regular fa-folder-open"></i>
                        <span>Dossieroverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('patient.index') }}" @class(['active' => ($active ?? '') === 'patient'])>
                        <i class="fa-solid fa-users"></i>
                        <span>Patiëntenoverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('factuur.index') }}" @class(['active' => ($active ?? '') === 'factuur'])>
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Facturenoverzicht</span>
                    </a>
                </li>
            </ul>

            <div class="sp-sidebar-footer w-100">
                @php
                    $ingelogd = session('ingelogde_gebruiker');
                    $user = auth()->user();
                    $naam = $user->name ?? ($ingelogd['naam'] ?? ($defaultNaam ?? 'SmilePro'));
                    $rol = $ingelogd['rol'] ?? ($defaultRol ?? 'Gebruiker');
                    $initialen = collect(explode(' ', $naam))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
                @endphp
                <div class="sp-user-badge">
                    <span class="sp-user-avatar">{{ $initialen }}</span>
                    <div class="text-truncate">
                        <div class="fw-semibold text-truncate">{{ $naam }}</div>
                        <div class="text-muted-dark" style="font-size: 0.72rem;">{{ $rol }}</div>
                    </div>
                </div>
                <a href="{{ route('practice.login') }}" class="btn btn-navy btn-sm w-100 text-start px-3 py-2">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Wissel rol / Inloggen
                </a>
            </div>
        </aside>

        <div class="sp-main-wrapper">
            <header class="sp-topbar">
                <div class="sp-topbar-breadcrumb">
                    <button type="button" class="hamburger me-2" aria-label="Menu openen">&#9776;</button>
                    <i class="fa-solid fa-table-columns text-muted-dark"></i>
                    <span>{{ $breadcrumb ?? $title ?? 'SmilePro' }}</span>
                </div>
                <div>
                    @hasSection('topbar-actions')
                        @yield('topbar-actions')
                    @else
                        <a href="{{ route('home') }}" class="btn btn-sm btn-navy px-3">
                            Homepage <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                        </a>
                    @endif
                </div>
            </header>

            <main class="sp-content">
                @yield('content')
            </main>
        </div>
    </div>

    <x-database-demo />

    <script>
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('.navbar');
        const closeBtn = document.querySelector('.close-menu');
        const overlay = document.querySelector('.overlay');

        function openMenu() {
            navMenu.classList.add('active');
            overlay.style.display = 'block';
        }

        function closeMenu() {
            navMenu.classList.remove('active');
            overlay.style.display = 'none';
        }

        if (hamburger) hamburger.addEventListener('click', openMenu);
        if (closeBtn) closeBtn.addEventListener('click', closeMenu);
        if (overlay) overlay.addEventListener('click', closeMenu);
    </script>
    @stack('scripts')
</body>
</html>
