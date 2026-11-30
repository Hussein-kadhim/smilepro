<!DOCTYPE html>
<html lang="nl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Planningsoverzicht' }} - SmilePro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/agenda_overzicht.css') }}">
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
                    <a href="{{ route('planning.index') }}" class="active">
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

        <div class="sp-main-wrapper">
            <header class="sp-topbar">
                <div class="sp-topbar-breadcrumb">
                    <button type="button" class="hamburger me-2" aria-label="Menu openen">&#9776;</button>
                    <i class="fa-solid fa-table-columns text-muted-dark"></i>
                    <span>Planningsoverzicht</span>
                </div>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-navy px-3">
                        Homepage <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                    </a>
                </div>
            </header>

            <main class="sp-content">
                <section class="sp-hero-banner">
                    <h1 class="sp-hero-title">Planningsoverzicht</h1>
                    <p class="sp-hero-subtitle">Bekijk alle afspraken en planningsstatussen van Tandartspraktijk SmilePro.</p>
                </section>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">Gepland</div>
                            <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $aantalGepland }}</div></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">Geaccepteerd</div>
                            <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $aantalGeaccepteerd }}</div></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">Afgerond</div>
                            <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $aantalAfgerond }}</div></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">Geannuleerd</div>
                            <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $aantalGeannuleerd }}</div></div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('planning.index') }}" method="GET" class="row g-2 mb-4">
                    <div class="col-12 col-md">
                        <div class="input-group sp-search-group">
                            <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" name="zoekterm" value="{{ $zoekterm }}" class="form-control py-2" placeholder="Zoek patiënt, behandelaar of behandeling..." aria-label="Zoek in planning">
                        </div>
                    </div>
                    <div class="col-12 col-md-auto">
                        <select name="status" class="form-select py-2" aria-label="Filter op status">
                            <option value="">Alle statussen</option>
                            <option value="Gepland" @selected($status === 'Gepland')>Gepland</option>
                            <option value="Geaccepteerd" @selected($status === 'Geaccepteerd')>Geaccepteerd</option>
                            <option value="Afgerond" @selected($status === 'Afgerond')>Afgerond</option>
                            <option value="Geannuleerd" @selected($status === 'Geannuleerd')>Geannuleerd</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-auto d-grid">
                        <button type="submit" class="btn btn-navy px-4 py-2">Filteren</button>
                    </div>
                </form>

                @if(!empty($actiefout))
                    <div class="unhappy-box p-3 mb-3" role="alert">
                        <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Actie mislukt:</div>
                        <p class="mb-0">{{ $actiefout }}</p>
                    </div>
                @endif

                @if(!empty($actiesucces))
                    <div class="alert alert-success mb-3" role="status">{{ $actiesucces }}</div>
                @endif

                @if(!empty($foutmelding))
                    <div class="unhappy-box p-3 mt-3" role="alert">
                        <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:</div>
                        <p class="mb-0">{{ $foutmelding }}</p>
                    </div>
                @elseif($afspraken->isEmpty())
                    <div class="unhappy-box p-3 mt-3" role="status">
                        <div class="fw-bold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Geen beschikbare gegevens:</div>
                        <p class="mb-0">Er zijn geen afspraken gevonden voor de huidige filters.</p>
                    </div>
                @else
                    <div class="sp-table-wrapper table-responsive d-none d-md-block">
                        <table class="sp-table">
                            <thead>
                                <tr>
                                    <th>DATUM</th>
                                    <th>TIJD</th>
                                    <th>PATIËNT</th>
                                    <th>BEHANDELAAR</th>
                                    <th>BEHANDELING</th>
                                    <th>STATUS</th>
                                    <th class="text-center">ACTIE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($afspraken as $afspraak)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($afspraak->Datum)->format('d-m-Y') }}</td>
                                        <td>{{ substr((string) $afspraak->Starttijd, 0, 5) }} - {{ substr((string) $afspraak->Eindtijd, 0, 5) }}</td>
                                        <td>{{ $afspraak->PatientVoornaam }} {{ $afspraak->PatientAchternaam }}<br><span class="small text-muted-dark">{{ $afspraak->Patientnummer }}</span></td>
                                        <td>{{ $afspraak->BehandelaarVoornaam }} {{ $afspraak->BehandelaarAchternaam }}</td>
                                        <td>{{ $afspraak->BehandelingNaam }}</td>
                                        <td><span class="badge text-bg-secondary">{{ $afspraak->Status }}</span></td>
                                        <td class="text-center">
                                            <form action="{{ route('planning.bevestigen', $afspraak->Id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="action-link border-0 bg-transparent p-0">Bevestigen</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-column gap-3 d-md-none">
                        @foreach($afspraken as $afspraak)
                            <div class="sp-mobile-card">
                                <h5 class="fw-bold mb-1">{{ $afspraak->PatientVoornaam }} {{ $afspraak->PatientAchternaam }}</h5>
                                <p class="small text-muted-dark mb-1">{{ \Carbon\Carbon::parse($afspraak->Datum)->format('d-m-Y') }} · {{ substr((string) $afspraak->Starttijd, 0, 5) }}</p>
                                <p class="small mb-1">{{ $afspraak->BehandelingNaam }} · {{ $afspraak->BehandelaarVoornaam }} {{ $afspraak->BehandelaarAchternaam }}</p>
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="badge text-bg-secondary">{{ $afspraak->Status }}</span>
                                    <form action="{{ route('planning.bevestigen', $afspraak->Id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="action-link border-0 bg-transparent p-0">Bevestigen</button>
                                    </form>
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
        hamburger.addEventListener("click", () => { navMenu.classList.add("active"); overlay.style.display = "block"; });
        closeBtn.addEventListener("click", () => { navMenu.classList.remove("active"); overlay.style.display = "none"; });
        overlay.addEventListener("click", () => { navMenu.classList.remove("active"); overlay.style.display = "none"; });
    </script>
</body>
</html>
