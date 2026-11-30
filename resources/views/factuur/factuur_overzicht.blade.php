<!DOCTYPE html>
<html lang="nl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Facturenoverzicht' }} - SmilePro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
                    <a href="{{ route('patient.index') }}">
                        <i class="fa-solid fa-users"></i>
                        <span>Patiëntenoverzicht</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('factuur.index') }}" class="active">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Facturenoverzicht</span>
                    </a>
                </li>
            </ul>

            <div class="sp-sidebar-footer w-100">
                @php
                    $ingelogd = session('ingelogde_gebruiker');
                    $user = auth()->user();
                    $naam = $user->name ?? ($ingelogd['naam'] ?? 'Mark Vermeer');
                    $rol = $ingelogd['rol'] ?? 'Praktijkmanager';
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

        <div class="sp-main-wrapper">
            <header class="sp-topbar">
                <div class="sp-topbar-breadcrumb">
                    <button type="button" class="hamburger me-2" aria-label="Menu openen">&#9776;</button>
                    <i class="fa-solid fa-table-columns text-muted-dark"></i>
                    <span>Facturenoverzicht</span>
                </div>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-navy px-3">
                        Homepage <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                    </a>
                </div>
            </header>

            <main class="sp-content">
                <section class="sp-hero-banner">
                    <h1 class="sp-hero-title">Facturenoverzicht</h1>
                    <p class="sp-hero-subtitle">Bekijk facturen, betaalstatussen en downloadbare overzichten van Tandartspraktijk SmilePro.</p>
                </section>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header"><i class="fa-solid fa-circle-check me-1"></i> Betaald</div>
                            <div class="stat-card-body">
                                <div class="fs-4 fw-bold">&euro; {{ number_format($totaalBetaald, 2, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header"><i class="fa-regular fa-clock me-1"></i> Openstaand</div>
                            <div class="stat-card-body">
                                <div class="fs-4 fw-bold">&euro; {{ number_format($totaalOpenstaand, 2, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header"><i class="fa-solid fa-triangle-exclamation me-1"></i> Vervallen</div>
                            <div class="stat-card-body">
                                <div class="fs-4 fw-bold">&euro; {{ number_format($totaalVervallen, 2, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('factuur.index') }}" method="GET" class="row g-2 mb-4" id="searchForm">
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
                                placeholder="Zoek op factuurnummer, patiënt of status..."
                                aria-label="Zoek facturen"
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

                @if(!empty($actiefout))
                    <div class="unhappy-box p-3 mb-3" role="alert">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Actie mislukt:
                        </div>
                        <p class="mb-0">{{ $actiefout }}</p>
                    </div>
                @endif

                @if(!empty($actiesucces))
                    <div class="alert alert-success mb-3" role="status">{{ $actiesucces }}</div>
                @endif

                @if(!empty($foutmelding))
                    <div class="unhappy-box p-3 mt-3" role="alert">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:
                        </div>
                        <p class="mb-0">{{ $foutmelding }}</p>
                    </div>
                @elseif($facturen->isEmpty())
                    <div class="unhappy-box p-3 mt-3" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Geen beschikbare gegevens:
                        </div>
                        @if(!empty($zoekterm))
                            <p class="mb-0">Geen facturen gevonden voor zoekterm "{{ $zoekterm }}".</p>
                        @else
                            <p class="mb-0">Er zijn momenteel geen facturen beschikbaar in het systeem.</p>
                        @endif
                    </div>
                @else
                    <div class="sp-table-wrapper table-responsive d-none d-md-block">
                        <table class="sp-table">
                            <thead>
                                <tr>
                                    <th>FACTUURNUMMER</th>
                                    <th>DATUM</th>
                                    <th>PATIËNT</th>
                                    <th>BEHANDELING</th>
                                    <th>BEDRAG</th>
                                    <th>STATUS</th>
                                    <th class="text-center">ACTIE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($facturen as $factuur)
                                    <tr class="factuur-row">
                                        <td class="fw-semibold">{{ $factuur->Factuurnummer }}</td>
                                        <td>{{ \Carbon\Carbon::parse($factuur->Factuurdatum)->format('d-m-Y') }}</td>
                                        <td>{{ $factuur->PatientVoornaam }} {{ $factuur->PatientAchternaam }}<br><span class="small text-muted-dark">{{ $factuur->Patientnummer }}</span></td>
                                        <td>{{ $factuur->BehandelingNaam ?? '—' }}</td>
                                        <td>&euro; {{ number_format((float) $factuur->Bedrag, 2, ',', '.') }}</td>
                                        <td>
                                            <span class="badge @if($factuur->Status === 'Betaald') text-bg-success @elseif($factuur->Status === 'Vervallen') text-bg-danger @else text-bg-warning @endif">
                                                {{ $factuur->Status }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('factuur.download', $factuur->Id) }}" class="action-link" title="Download factuur {{ $factuur->Factuurnummer }}">
                                                <i class="fa-solid fa-download me-1"></i> Download
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-column gap-3 d-md-none">
                        @foreach($facturen as $factuur)
                            <div class="sp-mobile-card factuur-card-item">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <h5 class="fw-bold mb-1">{{ $factuur->Factuurnummer }}</h5>
                                        <p class="text-muted-dark small mb-1">{{ $factuur->PatientVoornaam }} {{ $factuur->PatientAchternaam }}</p>
                                        <p class="text-muted-dark small mb-1">{{ \Carbon\Carbon::parse($factuur->Factuurdatum)->format('d-m-Y') }} · &euro; {{ number_format((float) $factuur->Bedrag, 2, ',', '.') }}</p>
                                        <span class="badge @if($factuur->Status === 'Betaald') text-bg-success @elseif($factuur->Status === 'Vervallen') text-bg-danger @else text-bg-warning @endif">
                                            {{ $factuur->Status }}
                                        </span>
                                    </div>
                                    <a href="{{ route('factuur.download', $factuur->Id) }}" class="action-link">Download</a>
                                </div>
                            </div>
                        @endforeach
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
    </script>
</body>
</html>
