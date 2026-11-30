<!DOCTYPE html>
<html lang="nl">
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
<body class="d-flex flex-column min-vh-100">
    <div class="overlay"></div>

    <!-- Header & Navbar -->
    <header class="bg-navy text-white py-2">
        <div class="container-xxl d-flex align-items-center justify-content-between gap-3">
            <a href="{{ route('home') }}" class="text-white text-decoration-none fw-bold fs-4 d-inline-flex align-items-center gap-2 text-nowrap">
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
                    <li><a href="{{ route('dossier.index') }}">Dossieroverzicht</a></li>
                    <li><a href="{{ route('patient.index') }}" class="active">Patiënten</a></li>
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
        <h1 class="fw-bold mb-3">Patiëntenoverzicht</h1>

        <!-- Zoekformulier -->
        <form action="{{ route('patient.index') }}" method="GET" class="row g-2 mb-3" id="searchForm">
            <div class="col-12 col-md">
                <input
                    type="text"
                    name="zoekterm"
                    id="zoekInput"
                    value="{{ $zoekterm }}"
                    class="form-control border-navy py-2"
                    placeholder="Zoek op naam of patiëntnummer..."
                    aria-label="Zoek op naam of patiëntnummer"
                    autocomplete="off"
                >
            </div>
            <div class="col-12 col-md-auto d-grid d-md-flex">
                <button type="submit" class="btn btn-navy px-4 py-2">
                    <i class="fa-solid fa-magnifying-glass"></i> Zoeken
                </button>
            </div>
        </form>

        <!-- Knop Nieuwe Patiënt onder Zoeken -->
        <div class="d-grid d-md-flex justify-content-md-end mb-4">
            <a href="{{ route('dossier.index') }}" class="btn btn-soft-blue px-3 py-2">
                <i class="fa-solid fa-user-plus"></i> Nieuwe patiënt
            </a>
        </div>

        @if(!empty($foutmelding))
            <div class="unhappy-box rounded p-3 mt-3" role="alert">
                <div class="fw-bold text-danger mb-1">
                    <i class="fa-solid fa-triangle-exclamation"></i> Foutmelding:
                </div>
                <p class="mb-0">{{ $foutmelding }}</p>
            </div>
        @elseif($patienten->isEmpty())
            <div class="unhappy-box rounded p-3 mt-3" role="status">
                <div class="fw-bold text-danger mb-1">
                    <i class="fa-solid fa-circle-exclamation"></i> Geen resultaten:
                </div>
                @if(!empty($zoekterm))
                    <p class="mb-0">Geen patiënten gevonden voor zoekterm "{{ $zoekterm }}".</p>
                @else
                    <p class="mb-0">Er zijn momenteel geen patiënten geregistreerd in het systeem.</p>
                @endif
            </div>
        @else
            <!-- Desktop Tabel (zichtbaar vanaf md) -->
            <div id="patientTableWrapper" class="table-responsive d-none d-md-block border-navy rounded bg-white overflow-hidden shadow-sm">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-soft-blue">
                        <tr>
                            <th class="py-3 px-3">Patiëntnummer</th>
                            <th class="py-3 px-3">Naam</th>
                            <th class="py-3 px-3">Geboortedatum</th>
                            <th class="py-3 px-3">Actie</th>
                        </tr>
                    </thead>
                    <tbody id="patientTableBody">
                        @foreach($patienten as $patient)
                            <tr class="patient-row">
                                <td class="py-3 px-3">{{ $patient->Patientnummer }}</td>
                                <td class="py-3 px-3">{{ $patient->Voornaam }} {{ $patient->Achternaam }}</td>
                                <td class="py-3 px-3">{{ \Carbon\Carbon::parse($patient->Geboortedatum)->format('d-m-Y') }}</td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('dossier.index', ['zoekterm' => $patient->Patientnummer]) }}" class="action-link">Openen</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobiele Cards (zichtbaar op kleine schermen < md) -->
            <div class="d-flex flex-column gap-3 d-md-none" id="patientCardsContainer">
                @foreach($patienten as $patient)
                    <div class="card border-navy shadow-sm patient-card-item">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="card-title fw-bold mb-1">{{ $patient->Voornaam }} {{ $patient->Achternaam }}</h5>
                                <p class="card-text text-muted small mb-1">Nr: {{ $patient->Patientnummer }}</p>
                                <p class="card-text text-muted small mb-0">Geb: {{ \Carbon\Carbon::parse($patient->Geboortedatum)->format('d-m-Y') }}</p>
                            </div>
                            <a href="{{ route('dossier.index', ['zoekterm' => $patient->Patientnummer]) }}" class="action-link">Openen</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Live zoekmelding als er tijdens het typen geen match is -->
            <div id="liveGeenResultaten" class="unhappy-box rounded p-3 mt-3 d-none" role="status">
                <div class="fw-bold text-danger mb-1">
                    <i class="fa-solid fa-circle-exclamation"></i> Geen resultaten:
                </div>
                <p class="mb-0">Geen patiënten gevonden voor "<span id="liveZoekterm"></span>".</p>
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
