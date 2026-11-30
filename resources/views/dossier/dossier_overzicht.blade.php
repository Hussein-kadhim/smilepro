<!DOCTYPE html>
<html lang="nl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dossieroverzicht' }} - SmilePro</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Specifieke CSS voor Dossieroverzicht -->
    <link rel="stylesheet" href="{{ asset('css/dossier_overzicht.css') }}">
</head>
<body>
    <div class="overlay"></div>

    <div class="sp-shell">
        <!-- Linker Zijbalk (exact hetzelfde als Dashboard & Mijn afspraken) -->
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
                    <a href="{{ route('dashboard') }}">
                        <i class="fa-solid fa-border-all"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('afspraken.index') }}">
                        <i class="fa-regular fa-calendar"></i>
                        <span>Mijn afspraken</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('agenda.index') }}">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Agendaoverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('planning.index') }}">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <span>Planningsoverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('dossier.index') }}" class="active">
                        <i class="fa-regular fa-folder-open"></i>
                        <span>Dossieroverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('patient.index') }}">
                        <i class="fa-solid fa-users"></i>
                        <span>Patiëntenoverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('factuur.index') }}">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Facturenoverzicht</span>
                    </a>
                </li>
            </ul>

            <div class="sp-sidebar-footer w-100">
                @php
                    $ingelogd = session('ingelogde_gebruiker');
                    $user = auth()->user();
                    $naam = $user->name ?? ($ingelogd['naam'] ?? 'Dr. Peter Jansen');
                    $rol = $ingelogd['rol'] ?? 'Tandarts';
                    $initialen = collect(explode(' ', $naam))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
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

        <!-- Rechter Hoofdscherm -->
        <div class="sp-main-wrapper">
            <!-- Bovenste balk met Breadcrumb -->
            <header class="sp-topbar">
                <div class="sp-topbar-breadcrumb">
                    <button type="button" class="hamburger me-2" aria-label="Menu openen">&#9776;</button>
                    <i class="fa-solid fa-table-columns text-muted-dark"></i>
                    <span>Dossieroverzicht</span>
                </div>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-navy px-3">
                        Homepage <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                    </a>
                </div>
            </header>

            <!-- Main Content -->
            <main class="sp-content">
                <!-- Hero Banner in #002941 en #BDF0FD (zoals Mijn afspraken & Dashboard) -->
                <section class="sp-hero-banner">
                    <h1 class="sp-hero-title">Dossieroverzicht</h1>
                    <p class="sp-hero-subtitle">Beheer en bekijk medische dossiers en behandelhistorie van patiënten.</p>
                </section>

                <!-- Overzichtskaarten (Actieve dossiers & Medische alerts volgens wireframe) -->
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">
                                <i class="fa-solid fa-folder-open me-1"></i> Actieve dossiers
                            </div>
                            <div class="stat-card-body">
                                <div class="fs-4 fw-bold">{{ $actieveDossiers }} dossiers</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i> Medische alerts
                            </div>
                            <div class="stat-card-body">
                                <div class="fs-4 fw-bold">{{ $medischeAlerts }} patiënten</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Zoekbalk -->
                <form action="{{ route('dossier.index') }}" method="GET" class="mb-3" id="dossierSearchForm">
                    <div class="input-group sp-search-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input
                            type="text"
                            name="zoekterm"
                            id="zoekInput"
                            value="{{ $zoekterm }}"
                            class="form-control py-2"
                            placeholder="Zoek patiënt, dossiernr..."
                            aria-label="Zoek patiënt, dossiernr..."
                            autocomplete="off"
                        >
                    </div>
                </form>

                <!-- Teller + Knop "+ Dossier toevoegen" -->
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 mb-3">
                    <div class="fw-semibold order-2 order-md-1 text-muted-dark">
                        <span id="dossierTeller" class="text-white">{{ $dossiers->count() }}</span> dossiers gevonden
                    </div>
                    <div class="order-1 order-md-2">
                        <a href="#dossier-toevoegen" class="btn btn-soft-blue w-100 w-md-auto px-3 py-2">
                            <i class="fa-solid fa-plus"></i> Dossier toevoegen
                        </a>
                    </div>
                </div>

                @if(!empty($foutmelding))
                    <!-- Scenario (unhappy): Geen verbinding / gegevens niet bereikbaar -->
                    <div class="unhappy-box p-3 mt-3" role="alert">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:
                        </div>
                        <p class="mb-0">{{ $foutmelding }}</p>
                    </div>
                @elseif($dossiers->isEmpty())
                    <!-- Scenario (unhappy): Geen dossiers gevonden -->
                    <div class="unhappy-box p-3 mt-3" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Geen beschikbare gegevens:
                        </div>
                        @if(!empty($zoekterm))
                            <p class="mb-0">Geen medische dossiers gevonden voor zoekterm "{{ $zoekterm }}".</p>
                        @else
                            <p class="mb-0">Er zijn momenteel geen medische dossiers beschikbaar in het systeem.</p>
                        @endif
                    </div>
                @else
                    <!-- Desktop Tabel (zichtbaar vanaf md) -->
                    <div id="dossierTableWrapper" class="sp-table-wrapper table-responsive d-none d-md-block mb-3">
                        <table class="sp-table">
                            <thead>
                                <tr>
                                    <th>PATIËNTGEGEVENS</th>
                                    <th class="text-center">ALLERGIE / ALERT</th>
                                    <th>TANDSTATUS</th>
                                    <th>LAATSTE BEHANDELING</th>
                                    <th>BEHANDELAAR</th>
                                    <th class="text-center">ACTIES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dossiers as $dossier)
                                    @php
                                        $gebFormatted = \Carbon\Carbon::parse($dossier->PatientGeboortedatum)->format('d-m-Y');
                                        $allergieTekst = trim((string) ($dossier->Allergieen ?? ''));
                                        $heeftAlert = $allergieTekst !== '' && !in_array(mb_strtolower($allergieTekst), ['geen', 'geen bekend', 'geen allergieën', '-'], true);
                                        $laatsteDatum = !empty($dossier->LaatsteBehandelingDatum)
                                            ? \Carbon\Carbon::parse($dossier->LaatsteBehandelingDatum)->format('d-m-Y')
                                            : null;
                                    @endphp
                                    <tr class="dossier-row">
                                        <td>
                                            <div class="fw-bold">{{ $dossier->PatientVoornaam }} {{ $dossier->PatientAchternaam }}</div>
                                            <div class="text-muted-dark small">{{ $dossier->Patientnummer }} &bull; Geb. {{ $gebFormatted }}</div>
                                        </td>
                                        <td class="text-center">
                                            @if($heeftAlert)
                                                <span class="badge rounded-pill px-3 py-2 status-badge badge-alert">
                                                    Allergie: {{ $allergieTekst }}
                                                </span>
                                            @else
                                                <span class="badge rounded-pill px-3 py-2 status-badge badge-ok">
                                                    Geen allergieën
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold small">{{ $dossier->Tandstatus ?? 'Niet ingevuld' }}</div>
                                            <div class="text-muted-dark small">{{ $dossier->Behandelplan ?? '' }}</div>
                                        </td>
                                        <td>
                                            @if(!empty($dossier->LaatsteBehandeling))
                                                <div class="fw-semibold">{{ $dossier->LaatsteBehandeling }}</div>
                                                @if($laatsteDatum)
                                                    <div class="text-muted-dark small">({{ $laatsteDatum }})</div>
                                                @endif
                                            @else
                                                <span class="text-muted-dark small">Geen historie</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $dossier->BehandelaarNaam ?? 'Niet toegewezen' }}
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <a href="#wijzigen-{{ $dossier->Id }}" class="action-link">Wijzigen</a>
                                            <span class="text-muted-dark mx-1">|</span>
                                            <a href="#verwijderen-{{ $dossier->Id }}" class="action-link-danger">Verwijderen</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobiele Cards (zichtbaar op kleine schermen < md exact volgens mobiele wireframe) -->
                    <div id="dossierCardsContainer" class="d-flex flex-column gap-3 d-md-none mb-3">
                        @foreach($dossiers as $dossier)
                            @php
                                $allergieTekst = trim((string) ($dossier->Allergieen ?? ''));
                                $heeftAlert = $allergieTekst !== '' && !in_array(mb_strtolower($allergieTekst), ['geen', 'geen bekend', 'geen allergieën', '-'], true);
                                $laatsteDatum = !empty($dossier->LaatsteBehandelingDatum)
                                    ? \Carbon\Carbon::parse($dossier->LaatsteBehandelingDatum)->format('d-m-Y')
                                    : null;
                            @endphp
                            <div class="sp-mobile-card dossier-card-item d-flex flex-column gap-2">
                                <div class="dossier-field-box fw-bold">
                                    {{ $dossier->PatientVoornaam }} {{ $dossier->PatientAchternaam }}
                                </div>

                                <div class="dossier-field-box text-muted-dark">
                                    {{ $dossier->Patientnummer }}
                                </div>

                                @if($heeftAlert)
                                    <div class="dossier-field-alert">
                                        Allergie: {{ $allergieTekst }}
                                    </div>
                                @else
                                    <div class="dossier-field-box">
                                        Medische alert: Geen allergieën
                                    </div>
                                @endif

                                <div class="dossier-field-box">
                                    Laatste behandeling: {{ $dossier->LaatsteBehandeling ?? 'Geen' }}@if($laatsteDatum) ({{ $laatsteDatum }})@endif
                                </div>

                                <div class="dossier-field-box">
                                    Behandelaar: {{ $dossier->BehandelaarNaam ?? 'Niet toegewezen' }}
                                </div>

                                <div class="row g-2 mt-1">
                                    <div class="col-6">
                                        <a href="#wijzigen-{{ $dossier->Id }}" class="btn btn-navy w-100 btn-sm fw-bold py-2">
                                            Wijzigen
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#verwijderen-{{ $dossier->Id }}" class="btn btn-outline-danger w-100 btn-sm fw-bold py-2">
                                            Verwijderen
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Live zoekmelding als er tijdens het typen geen match is -->
                    <div id="liveGeenResultaten" class="unhappy-box p-3 mt-3 mb-3 d-none" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Geen resultaten:
                        </div>
                        <p class="mb-0">Geen dossiers gevonden voor "<span id="liveZoekterm"></span>".</p>
                    </div>

                    <!-- Onderste balk: 1 tot X van X dossiers (volgens wireframe) -->
                    <div id="dossierPaginationBar" class="pagination-bar py-2 px-3 text-center small mb-4">
                        1 tot <span id="zichtbareCount">{{ $dossiers->count() }}</span> van {{ $dossiers->count() }} dossiers
                    </div>
                @endif
            </main>
        </div>
    </div>

    <x-database-demo />

    <script>
        const hamburger = document.querySelector(".hamburger");
        const navMenu = document.querySelector(".navbar");
        const closeBtn = document.querySelector(".close-menu");
        const overlay = document.querySelector(".overlay");

        function openMenu() {
            navMenu.classList.add("active");
            overlay.style.display = "block";
        }

        function closeMenu() {
            navMenu.classList.remove("active");
            overlay.style.display = "none";
        }

        hamburger.addEventListener("click", openMenu);
        closeBtn.addEventListener("click", closeMenu);
        overlay.addEventListener("click", closeMenu);

        // Live filteren van dossiers tijdens het typen (zonder pagina-glitch)
        const zoekInput = document.getElementById("zoekInput");
        const tableWrapper = document.getElementById("dossierTableWrapper");
        const cardsContainer = document.getElementById("dossierCardsContainer");
        const paginationBar = document.getElementById("dossierPaginationBar");
        const tableRows = document.querySelectorAll(".dossier-row");
        const cardItems = document.querySelectorAll(".dossier-card-item");
        const liveGeenResultaten = document.getElementById("liveGeenResultaten");
        const liveZoekterm = document.getElementById("liveZoekterm");
        const dossierTeller = document.getElementById("dossierTeller");
        const zichtbareCount = document.getElementById("zichtbareCount");

        if (zoekInput) {
            zoekInput.addEventListener("input", function () {
                const term = this.value.toLowerCase().trim();
                let aantalZichtbaar = 0;

                tableRows.forEach((row) => {
                    const match = row.textContent.toLowerCase().includes(term);
                    row.style.display = match ? "" : "none";
                    if (match) aantalZichtbaar++;
                });

                cardItems.forEach((card) => {
                    const match = card.textContent.toLowerCase().includes(term);
                    card.style.display = match ? "" : "none";
                });

                if (dossierTeller) dossierTeller.textContent = aantalZichtbaar;
                if (zichtbareCount) zichtbareCount.textContent = aantalZichtbaar;

                if (liveGeenResultaten && tableRows.length > 0) {
                    if (aantalZichtbaar === 0) {
                        liveZoekterm.textContent = this.value.trim();
                        liveGeenResultaten.classList.remove("d-none");
                        if (tableWrapper) tableWrapper.classList.replace("d-md-block", "d-md-none");
                        if (cardsContainer) cardsContainer.classList.add("d-none");
                        if (paginationBar) paginationBar.classList.add("d-none");
                    } else {
                        liveGeenResultaten.classList.add("d-none");
                        if (tableWrapper) tableWrapper.classList.replace("d-md-none", "d-md-block");
                        if (cardsContainer) cardsContainer.classList.remove("d-none");
                        if (paginationBar) paginationBar.classList.remove("d-none");
                    }
                }
            });
        }
    </script>
</body>
</html>
