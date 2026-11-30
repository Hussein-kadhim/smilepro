<!DOCTYPE html>
<html lang="nl">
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
<body class="d-flex flex-column min-vh-100">
    <div class="overlay"></div>

    <!-- Header & Navbar -->
    <header class="bg-navy text-white py-2">
        <div class="container-xxl d-flex align-items-center justify-content-between gap-3">
            <a href="{{ url('/') }}" class="text-white text-decoration-none fw-bold fs-4 d-inline-flex align-items-center gap-2 text-nowrap">
                <i class="fa-solid fa-tooth brand-accent"></i>
                <span>Smile<span class="brand-accent">Pro</span></span>
            </a>

            <button type="button" class="hamburger" aria-label="Menu openen">&#9776;</button>

            <nav class="navbar d-flex align-items-center justify-content-between flex-grow-1 gap-3 py-0">
                <button type="button" class="close-menu align-self-end mb-2" aria-label="Menu sluiten">
                    <i class="fa-solid fa-xmark"></i> Sluiten
                </button>

                <ul class="navbar-links list-unstyled d-flex align-items-center gap-2 gap-xl-3 mb-0 mx-auto">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('agenda.index') }}">Agendaoverzicht</a></li>
                    <li><a href="{{ route('dossier.index') }}" class="active">Dossieroverzicht</a></li>
                    <li><a href="{{ route('patient.index') }}">Patiënten</a></li>
                    <li><a href="{{ route('behandeling.index') }}">Behandelingen</a></li>
                    <li><a href="{{ route('factuur.index') }}">Facturen</a></li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0">
                    @php
                        $ingelogd = session('ingelogde_gebruiker');
                    @endphp
                    @if($ingelogd)
                        <span class="btn btn-profile">
                            <i class="fa-solid fa-user-check"></i> {{ $ingelogd['naam'] }} ({{ $ingelogd['rol'] }})
                        </span>
                        <form method="POST" action="{{ route('practice.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-register">
                                <i class="fa-solid fa-right-from-bracket"></i> Uitloggen
                            </button>
                        </form>
                    @else
                        <span class="btn btn-profile">
                            <i class="fa-solid fa-user-doctor"></i> Tandarts
                        </span>
                        <a href="{{ route('login') }}" class="btn btn-register">
                            <i class="fa-solid fa-right-to-bracket"></i> Inloggen
                        </a>
                    @endif
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container py-4 flex-grow-1">
        <div class="mb-4">
            <h1 class="fw-bold mb-1">Dossieroverzicht</h1>
            <p class="text-muted mb-0">Beheer en bekijk medische dossiers en behandelhistorie van patiënten.</p>
        </div>

        <!-- Overzichtskaarten (Actieve dossiers & Medische alerts volgens wireframe) -->
        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="stat-card h-100 text-center shadow-sm">
                    <div class="stat-card-header">
                        <i class="fa-solid fa-folder-open me-1"></i> Actieve dossiers
                    </div>
                    <div class="stat-card-body">
                        <div class="fs-4 fw-bold">{{ $actieveDossiers }} dossiers</div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="stat-card h-100 text-center shadow-sm">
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
            <div class="input-group">
                <span class="input-group-text bg-white border-navy">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input
                    type="text"
                    name="zoekterm"
                    id="zoekInput"
                    value="{{ $zoekterm }}"
                    class="form-control border-navy py-2"
                    placeholder="Zoek patiënt, dossiernr..."
                    aria-label="Zoek patiënt, dossiernr..."
                    autocomplete="off"
                >
            </div>
        </form>

        <!-- Teller + Knop "+ Dossier toevoegen" -->
        <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 mb-3">
            <div class="fw-semibold order-2 order-md-1">
                <span id="dossierTeller">{{ $dossiers->count() }}</span> dossiers gevonden
            </div>
            <div class="order-1 order-md-2">
                <a href="#dossier-toevoegen" class="btn btn-soft-blue w-100 w-md-auto px-3 py-2">
                    <i class="fa-solid fa-plus"></i> Dossier toevoegen
                </a>
            </div>
        </div>

        @if(!empty($foutmelding))
            <!-- Scenario (unhappy): Geen verbinding / gegevens niet bereikbaar -->
            <div class="unhappy-box rounded p-3 mt-3" role="alert">
                <div class="fw-bold text-danger mb-1">
                    <i class="fa-solid fa-triangle-exclamation"></i> Foutmelding:
                </div>
                <p class="mb-0">{{ $foutmelding }}</p>
            </div>
        @elseif($dossiers->isEmpty())
            <!-- Scenario (unhappy): Geen dossiers gevonden -->
            <div class="unhappy-box rounded p-3 mt-3" role="status">
                <div class="fw-bold text-danger mb-1">
                    <i class="fa-solid fa-circle-exclamation"></i> Geen beschikbare gegevens:
                </div>
                @if(!empty($zoekterm))
                    <p class="mb-0">Geen medische dossiers gevonden voor zoekterm "{{ $zoekterm }}".</p>
                @else
                    <p class="mb-0">Er zijn momenteel geen medische dossiers beschikbaar in het systeem.</p>
                @endif
            </div>
        @else
            <!-- Desktop Tabel (zichtbaar vanaf md) -->
            <div id="dossierTableWrapper" class="table-responsive d-none d-md-block border-navy rounded bg-white overflow-hidden shadow-sm mb-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-soft-blue">
                        <tr>
                            <th class="py-3 px-3 align-middle text-nowrap">PATIËNTGEGEVENS</th>
                            <th class="py-3 px-3 align-middle text-center text-nowrap">ALLERGIE / ALERT</th>
                            <th class="py-3 px-3 align-middle text-nowrap">TANDSTATUS</th>
                            <th class="py-3 px-3 align-middle text-nowrap">LAATSTE BEHANDELING</th>
                            <th class="py-3 px-3 align-middle text-nowrap">BEHANDELAAR</th>
                            <th class="py-3 px-3 align-middle text-center text-nowrap">ACTIES</th>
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
                                <td class="py-3 px-3">
                                    <div class="fw-bold">{{ $dossier->PatientVoornaam }} {{ $dossier->PatientAchternaam }}</div>
                                    <div class="text-muted small">{{ $dossier->Patientnummer }} &bull; Geb. {{ $gebFormatted }}</div>
                                </td>
                                <td class="py-3 px-3 text-center">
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
                                <td class="py-3 px-3">
                                    <div class="fw-semibold small">{{ $dossier->Tandstatus ?? 'Niet ingevuld' }}</div>
                                    <div class="text-muted small">{{ $dossier->Behandelplan ?? '' }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    @if(!empty($dossier->LaatsteBehandeling))
                                        <div class="fw-semibold">{{ $dossier->LaatsteBehandeling }}</div>
                                        @if($laatsteDatum)
                                            <div class="text-muted small">({{ $laatsteDatum }})</div>
                                        @endif
                                    @else
                                        <span class="text-muted small">Geen historie</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    {{ $dossier->BehandelaarNaam ?? 'Niet toegewezen' }}
                                </td>
                                <td class="py-3 px-3 text-center text-nowrap">
                                    <a href="#wijzigen-{{ $dossier->Id }}" class="action-link">Wijzigen</a>
                                    <span class="text-muted mx-1">|</span>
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
                    <div class="card border-navy shadow-sm dossier-card-item">
                        <div class="card-body p-3 d-flex flex-column gap-2">
                            <div class="dossier-field-box fw-bold">
                                {{ $dossier->PatientVoornaam }} {{ $dossier->PatientAchternaam }}
                            </div>

                            <div class="dossier-field-box text-muted">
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
                                    <a href="#wijzigen-{{ $dossier->Id }}" class="btn btn-outline-dark border-navy w-100 btn-sm fw-bold py-2">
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
                    </div>
                @endforeach
            </div>

            <!-- Live zoekmelding als er tijdens het typen geen match is -->
            <div id="liveGeenResultaten" class="unhappy-box rounded p-3 mt-3 mb-3 d-none" role="status">
                <div class="fw-bold text-danger mb-1">
                    <i class="fa-solid fa-circle-exclamation"></i> Geen resultaten:
                </div>
                <p class="mb-0">Geen dossiers gevonden voor "<span id="liveZoekterm"></span>".</p>
            </div>

            <!-- Onderste balk: 1 tot X van X dossiers (volgens wireframe) -->
            <div id="dossierPaginationBar" class="pagination-bar rounded py-2 px-3 text-center small mb-4">
                1 tot <span id="zichtbareCount">{{ $dossiers->count() }}</span> van {{ $dossiers->count() }} dossiers
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top border-navy py-3 mt-auto">
        <div class="container text-center small fw-medium">
            &copy; 2026 Tandartspraktijk SmilePro &ndash; Alle rechten voorbehouden
        </div>
    </footer>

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
