<!DOCTYPE html>
<html lang="nl" @class(['dark' => ($appearance ?? 'dark') !== 'light'])>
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
    @php
        $user = auth()->user();
        $naam = $user->name ?? ($defaultNaam ?? 'SmilePro');
        $rol = $user?->weergaveRol() ?? ($defaultRol ?? 'Gebruiker');
        $isPatient = $rol === 'Patient';
        $isMedewerker = in_array($rol, \App\Models\User::MEDEWERKER_ROLLEN, true);
        $initialen = collect(explode(' ', $naam))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
    @endphp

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

                @if($isPatient)
                    <li>
                        <a href="{{ route('afspraken.index') }}" @class(['active' => ($active ?? '') === 'afspraken'])>
                            <i class="fa-regular fa-calendar"></i>
                            <span>Mijn afspraken</span>
                        </a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('meldingen.index') }}" @class(['active' => ($active ?? '') === 'meldingen'])>
                                <i class="fa-regular fa-bell"></i>
                                <span>Meldingen en tips</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('privacy.index') }}" @class(['active' => ($active ?? '') === 'privacy'])>
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>Privacy en rechten</span>
                            </a>
                        </li>
                    @endauth
                @endif

                @if($isMedewerker)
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
                        <a href="{{ route('beschikbaarheid.index') }}" @class(['active' => ($active ?? '') === 'beschikbaarheid'])>
                            <i class="fa-regular fa-clock"></i>
                            <span>Beschikbaarheid</span>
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
                    @auth
                        <li>
                            <a href="{{ route('beoordelingen.index') }}" @class(['active' => ($active ?? '') === 'beoordelingen'])>
                                <i class="fa-regular fa-star"></i>
                                <span>Beoordelingen</span>
                            </a>
                        </li>
                    @endauth
                @endif
            </ul>

            <div class="sp-sidebar-footer w-100">
                <a href="{{ route('profile.edit') }}" class="sp-user-badge text-decoration-none">
                    <span class="sp-user-avatar">{{ $initialen }}</span>
                    <div class="text-truncate">
                        <div class="fw-semibold text-truncate">{{ $naam }}</div>
                        <div class="text-muted-dark" style="font-size: 0.72rem;">{{ $rol }}</div>
                    </div>
                </a>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-navy btn-sm w-100 text-start px-3 py-2">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Uitloggen
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-navy btn-sm w-100 text-start px-3 py-2">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Inloggen
                    </a>
                @endauth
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
