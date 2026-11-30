<!DOCTYPE html>
<html lang="nl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Patiëntenoverzicht' }} - SmilePro</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
                    <a href="{{ route('dossier.index') }}">
                        <i class="fa-regular fa-folder-open"></i>
                        <span>Dossieroverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('patient.index') }}" class="active">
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
                    $naam = $user->name ?? ($ingelogd['naam'] ?? 'Fatima El Amrani');
                    $rol = $ingelogd['rol'] ?? 'Tandartsassistent';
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
                    <span>Patiëntenoverzicht</span>
                </div>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-navy px-3">
                        Homepage <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                    </a>
                </div>
            </header>

            <!-- Main Content -->
            <main class="sp-content">
                <!-- Hero Banner in #002941 en #BDF0FD -->
                <section class="sp-hero-banner">
                    <h1 class="sp-hero-title">Patiëntenoverzicht</h1>
                    <p class="sp-hero-subtitle">Bekijk en doorzoek geregistreerde patiënten van Tandartspraktijk SmilePro.</p>
                </section>

                <!-- Zoekformulier -->
                <form action="{{ route('patient.index') }}" method="GET" class="row g-2 mb-3" id="searchForm">
                    <div class="col-12 col-md">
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
                                placeholder="Zoek op naam of patiëntnummer..."
                                aria-label="Zoek op naam of patiëntnummer"
                                autocomplete="off"
                            >
                        </div>
                    </div>
                    <div class="col-12 col-md-auto d-grid d-md-flex">
                        <button type="submit" class="btn btn-navy px-4 py-2">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Zoeken
                        </button>
                    </div>
                </form>

                <!-- Knop Nieuwe Patiënt onder Zoeken -->
                <div class="d-grid d-md-flex justify-content-md-end mb-4">
                    <a href="{{ route('dossier.index') }}" class="btn btn-soft-blue px-3 py-2">
                        <i class="fa-solid fa-user-plus me-1"></i> Nieuwe patiënt
                    </a>
                </div>

                @if(!empty($actiefout))
                    <div class="unhappy-box p-3 mb-3" role="alert">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Actie mislukt:
                        </div>
                        <p class="mb-0">{{ $actiefout }}</p>
                    </div>
                @endif

                @if(!empty($foutmelding))
                    <div class="unhappy-box p-3 mt-3" role="alert">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:
                        </div>
                        <p class="mb-0">{{ $foutmelding }}</p>
                    </div>
                @elseif($patienten->isEmpty())
                    <div class="unhappy-box p-3 mt-3" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Geen resultaten:
                        </div>
                        @if(!empty($zoekterm))
                            <p class="mb-0">Geen patiënten gevonden voor zoekterm "{{ $zoekterm }}".</p>
                        @else
                            <p class="mb-0">Er zijn momenteel geen patiënten geregistreerd in het systeem.</p>
                        @endif
                    </div>
                @else
                    <!-- Desktop Tabel (zichtbaar vanaf md) -->
                    <div id="patientTableWrapper" class="sp-table-wrapper table-responsive d-none d-md-block">
                        <table class="sp-table">
                            <thead>
                                <tr>
                                    <th>PATIËNTNUMMER</th>
                                    <th>NAAM</th>
                                    <th>GEBOORTEDATUM</th>
                                    <th class="text-center">ACTIE</th>
                                </tr>
                            </thead>
                            <tbody id="patientTableBody">
                                @foreach($patienten as $patient)
                                    <tr class="patient-row">
                                        <td class="fw-semibold">{{ $patient->Patientnummer }}</td>
                                        <td>{{ $patient->Voornaam }} {{ $patient->Achternaam }}</td>
                                        <td>{{ \Carbon\Carbon::parse($patient->Geboortedatum)->format('d-m-Y') }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('patient.show', $patient->Id) }}" class="action-link">Openen</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobiele Cards (zichtbaar op kleine schermen < md) -->
                    <div class="d-flex flex-column gap-3 d-md-none" id="patientCardsContainer">
                        @foreach($patienten as $patient)
                            <div class="sp-mobile-card patient-card-item d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $patient->Voornaam }} {{ $patient->Achternaam }}</h5>
                                    <p class="text-muted-dark small mb-1">Nr: {{ $patient->Patientnummer }}</p>
                                    <p class="text-muted-dark small mb-0">Geb: {{ \Carbon\Carbon::parse($patient->Geboortedatum)->format('d-m-Y') }}</p>
                                </div>
                                <a href="{{ route('patient.show', $patient->Id) }}" class="action-link">Openen</a>
                            </div>
                        @endforeach
                    </div>

                    <!-- Live zoekmelding als er tijdens het typen geen match is -->
                    <div id="liveGeenResultaten" class="unhappy-box p-3 mt-3 d-none" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Geen resultaten:
                        </div>
                        <p class="mb-0">Geen patiënten gevonden voor "<span id="liveZoekterm"></span>".</p>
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

        // Automatisch zoeken tijdens het typen
        const zoekInput = document.getElementById("zoekInput");
        const tableWrapper = document.getElementById("patientTableWrapper");
        const cardsContainer = document.getElementById("patientCardsContainer");
        const tableRows = document.querySelectorAll(".patient-row");
        const cardItems = document.querySelectorAll(".patient-card-item");
        const liveGeenResultaten = document.getElementById("liveGeenResultaten");
        const liveZoekterm = document.getElementById("liveZoekterm");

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

                if (liveGeenResultaten && tableRows.length > 0) {
                    if (aantalZichtbaar === 0) {
                        liveZoekterm.textContent = this.value.trim();
                        liveGeenResultaten.classList.remove("d-none");
                        if (tableWrapper) tableWrapper.classList.replace("d-md-block", "d-md-none");
                        if (cardsContainer) cardsContainer.classList.add("d-none");
                    } else {
                        liveGeenResultaten.classList.add("d-none");
                        if (tableWrapper) tableWrapper.classList.replace("d-md-none", "d-md-block");
                        if (cardsContainer) cardsContainer.classList.remove("d-none");
                    }
                }
            });
        }
    </script>
</body>
</html>
