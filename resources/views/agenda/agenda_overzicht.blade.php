<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Agendaoverzicht' }} - SmilePro</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Specifieke CSS voor Agendaoverzicht -->
    <link rel="stylesheet" href="{{ asset('css/agenda_overzicht.css') }}">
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
                    <li><a href="{{ route('agenda.index') }}" class="active">Agendaoverzicht</a></li>
                    @if (session('ingelogde_gebruiker.rol') === 'Praktijkmanager')
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    @endif
                    @if (session('ingelogde_gebruiker.rol') === 'Patient')
                        <li><a href="{{ route('afspraken.index') }}">Mijn afspraken</a></li>
                    @endif
                    <li><a href="{{ route('dossier.index') }}">Dossieroverzicht</a></li>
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
            <h1 class="fw-bold mb-1">Agendaoverzicht</h1>
            <p class="text-muted mb-0">Beheer en bekijk alle ingeplande afspraken en vrije tijdsloten voor Tandartspraktijk SmilePro.</p>
        </div>

        <!-- Desktop Overzichtskaarten (4 blokken volgens wireframe) -->
        <div class="row g-3 mb-4 d-none d-md-flex">
            <div class="col-md-3">
                <div class="stat-card h-100 text-center shadow-sm">
                    <div class="stat-card-header">
                        <i class="fa-solid fa-calendar-check me-1"></i> Afspraken vandaag
                    </div>
                    <div class="stat-card-body">
                        <div class="fs-4 fw-bold">{{ $totaalAfspraken }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card h-100 text-center shadow-sm">
                    <div class="stat-card-header">
                        <i class="fa-solid fa-stethoscope me-1"></i> Behandelingen
                    </div>
                    <div class="stat-card-body">
                        <div class="small fw-semibold">{{ $behandelingSamenvatting }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card h-100 text-center shadow-sm">
                    <div class="stat-card-header">
                        <i class="fa-regular fa-clock me-1"></i> Vrije tijdsloten
                    </div>
                    <div class="stat-card-body">
                        <div class="fs-5 fw-bold">{{ $vrijeTijdsloten }} Vrij</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card h-100 text-center shadow-sm">
                    <div class="stat-card-header">
                        <i class="fa-solid fa-chart-pie me-1"></i> Dagbezetting
                    </div>
                    <div class="stat-card-body">
                        <div class="fs-5 fw-bold">{{ $totaalAfspraken }} / {{ $totaalSloten }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobiele Overzichtskaarten (2 blokken volgens mobiele wireframe) -->
        <div class="row g-2 mb-3 d-flex d-md-none">
            <div class="col-6">
                <div class="stat-card h-100 text-center shadow-sm">
                    <div class="stat-card-header">Afspraken vandaag</div>
                    <div class="stat-card-body p-2">
                        <div class="fs-5 fw-bold">{{ $totaalAfspraken }} / {{ $totaalSloten }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="stat-card h-100 text-center shadow-sm">
                    <div class="stat-card-header">Vrije tijdsloten</div>
                    <div class="stat-card-body p-2">
                        <div class="fs-5 fw-bold">{{ $vrijeTijdsloten }} tijdsloten</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Zoekbalk -->
        <form action="{{ route('agenda.index') }}" method="GET" class="mb-3" id="agendaSearchForm">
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
                    placeholder="Zoek patiënt, behandelaar of behandeling..."
                    aria-label="Zoek patiënt, behandelaar of behandeling"
                    autocomplete="off"
                >
            </div>
        </form>

        <!-- Teller + Knop "+ Afspraak toevoegen" -->
        <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 mb-3">
            <div class="fw-semibold order-2 order-md-1">
                <span id="afspraakTeller">{{ $afspraken->count() }}</span> afspraken gevonden
            </div>
            <div class="order-1 order-md-2">
                <a href="#afspraak-toevoegen" class="btn btn-soft-blue w-100 w-md-auto px-3 py-2">
                    <i class="fa-solid fa-plus"></i> Afspraak toevoegen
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
        @elseif($afspraken->isEmpty())
            <!-- Scenario (unhappy): Geen afspraken gevonden -->
            <div class="unhappy-box rounded p-3 mt-3" role="status">
                <div class="fw-bold text-danger mb-1">
                    <i class="fa-solid fa-circle-exclamation"></i> Geen beschikbare gegevens:
                </div>
                @if(!empty($zoekterm))
                    <p class="mb-0">Geen afspraken gevonden voor zoekterm "{{ $zoekterm }}".</p>
                @else
                    <p class="mb-0">Er zijn momenteel geen geplande afspraken beschikbaar in het agendaoverzicht.</p>
                @endif
            </div>
        @else
            <!-- Desktop Tabel (zichtbaar vanaf md) -->
            <div id="agendaTableWrapper" class="table-responsive d-none d-md-block border-navy rounded bg-white overflow-hidden shadow-sm mb-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-soft-blue">
                        <tr>
                            <th class="py-3 px-3">TIJD &amp; DATUM</th>
                            <th class="py-3 px-3">BEHANDELING</th>
                            <th class="py-3 px-3">BEHANDELAAR</th>
                            <th class="py-3 px-3">PATIËNTGEGEVENS</th>
                            <th class="py-3 px-3 text-center">STATUS</th>
                            <th class="py-3 px-3 text-center">ACTIES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($afspraken as $afspraak)
                            @php
                                $datumFormatted = \Carbon\Carbon::parse($afspraak->Datum)->format('d-m-Y');
                                $startFormatted = substr((string) $afspraak->Starttijd, 0, 5);
                                $eindFormatted = substr((string) $afspraak->Eindtijd, 0, 5);
                                $gebFormatted = \Carbon\Carbon::parse($afspraak->PatientGeboortedatum)->format('d-m-Y');
                                $badgeClass = match($afspraak->Status) {
                                    'Afgerond' => 'badge-afgerond',
                                    'Geannuleerd' => 'badge-geannuleerd',
                                    default => 'badge-ingepland',
                                };
                                $statusLabel = in_array($afspraak->Status, ['Gepland', 'Geaccepteerd']) ? 'Ingepland' : $afspraak->Status;
                            @endphp
                            <tr class="agenda-row">
                                <td class="py-3 px-3 fw-semibold">
                                    {{ $datumFormatted }} {{ $startFormatted }}
                                    <div class="text-muted small fw-normal">{{ $startFormatted }} – {{ $eindFormatted }}</div>
                                </td>
                                <td class="py-3 px-3">{{ $afspraak->BehandelingNaam }}</td>
                                <td class="py-3 px-3">{{ $afspraak->BehandelaarVoornaam }} {{ $afspraak->BehandelaarAchternaam }}</td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold">{{ $afspraak->PatientVoornaam }} {{ $afspraak->PatientAchternaam }}</div>
                                    <div class="text-muted small">{{ $afspraak->Patientnummer }} &bull; Geb. {{ $gebFormatted }}</div>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="badge rounded-pill px-3 py-2 status-badge {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center text-nowrap">
                                    <a href="#wijzigen-{{ $afspraak->Id }}" class="action-link">Wijzigen</a>
                                    <span class="text-muted mx-1">|</span>
                                    <a href="#verwijderen-{{ $afspraak->Id }}" class="action-link-danger">Verwijderen</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobiele Cards (zichtbaar op kleine schermen < md volgens mobiele wireframe) -->
            <div id="agendaCardsContainer" class="d-flex flex-column gap-3 d-md-none mb-3">
                @foreach($afspraken as $afspraak)
                    @php
                        $datumObj = \Carbon\Carbon::parse($afspraak->Datum);
                        $dagen = ['Zo', 'Ma', 'Di', 'Wo', 'Do', 'Vr', 'Za'];
                        $dagKort = $dagen[$datumObj->dayOfWeek] ?? '';
                        $startFormatted = substr((string) $afspraak->Starttijd, 0, 5);
                        $eindFormatted = substr((string) $afspraak->Eindtijd, 0, 5);
                        $badgeClass = match($afspraak->Status) {
                            'Afgerond' => 'badge-afgerond',
                            'Geannuleerd' => 'badge-geannuleerd',
                            default => 'badge-ingepland',
                        };
                        $statusLabel = in_array($afspraak->Status, ['Gepland', 'Geaccepteerd']) ? 'Ingepland' : $afspraak->Status;
                    @endphp
                    <div class="card border-navy shadow-sm agenda-card-item">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="card-title fw-bold mb-0">{{ $afspraak->PatientVoornaam }} {{ $afspraak->PatientAchternaam }}</h5>
                                    <div class="text-muted small">{{ $afspraak->Patientnummer }}</div>
                                </div>
                                <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">{{ $statusLabel }}</span>
                            </div>

                            <div class="border border-navy rounded p-2 mb-2 bg-light small fw-semibold">
                                {{ $startFormatted }} – {{ $eindFormatted }} ({{ $dagKort }}) &nbsp; {{ $afspraak->BehandelingNaam }}
                            </div>

                            <div class="border border-navy rounded p-2 mb-3 bg-white small">
                                <i class="fa-solid fa-user-doctor me-1"></i> {{ $afspraak->BehandelaarVoornaam }} {{ $afspraak->BehandelaarAchternaam }}
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="#wijzigen-{{ $afspraak->Id }}" class="btn btn-outline-dark border-navy w-100 btn-sm fw-bold py-2">
                                        Wijzigen
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#verwijderen-{{ $afspraak->Id }}" class="btn btn-outline-danger w-100 btn-sm fw-bold py-2">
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
                <p class="mb-0">Geen afspraken gevonden voor "<span id="liveZoekterm"></span>".</p>
            </div>

            <!-- Onderste balk: 1 tot X van X afspraken (volgens wireframe) -->
            <div id="agendaPaginationBar" class="pagination-bar rounded py-2 px-3 text-center small mb-4">
                1 tot <span id="zichtbareCount">{{ $afspraken->count() }}</span> van {{ $afspraken->count() }} afspraken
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

        // Live filteren van afspraken tijdens het typen (zonder pagina-glitch)
        const zoekInput = document.getElementById("zoekInput");
        const tableWrapper = document.getElementById("agendaTableWrapper");
        const cardsContainer = document.getElementById("agendaCardsContainer");
        const paginationBar = document.getElementById("agendaPaginationBar");
        const tableRows = document.querySelectorAll(".agenda-row");
        const cardItems = document.querySelectorAll(".agenda-card-item");
        const liveGeenResultaten = document.getElementById("liveGeenResultaten");
        const liveZoekterm = document.getElementById("liveZoekterm");
        const afspraakTeller = document.getElementById("afspraakTeller");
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

                if (afspraakTeller) afspraakTeller.textContent = aantalZichtbaar;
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
