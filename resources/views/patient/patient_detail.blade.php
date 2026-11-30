<!DOCTYPE html>
<html lang="nl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Patiëntgegevens' }} - SmilePro</title>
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

        <div class="sp-main-wrapper">
            <header class="sp-topbar">
                <div class="sp-topbar-breadcrumb">
                    <button type="button" class="hamburger me-2" aria-label="Menu openen">&#9776;</button>
                    <i class="fa-solid fa-table-columns text-muted-dark"></i>
                    <span>Patiëntgegevens</span>
                </div>
                <div>
                    <a href="{{ route('patient.index') }}" class="btn btn-sm btn-navy px-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> Terug naar overzicht
                    </a>
                </div>
            </header>

            <main class="sp-content">
                <section class="sp-hero-banner">
                    <h1 class="sp-hero-title">Patiëntgegevens</h1>
                    <p class="sp-hero-subtitle">Bekijk de basisgegevens van een geregistreerde patiënt.</p>
                </section>

                @if(!empty($foutmelding))
                    <div class="unhappy-box p-3 mt-3" role="alert">
                        <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:</div>
                        <p class="mb-0">{{ $foutmelding }}</p>
                    </div>
                @elseif($patient)
                    <div class="sp-table-wrapper p-4">
                        <h2 class="h4 fw-bold mb-3">{{ $patient->Voornaam }} {{ $patient->Achternaam }}</h2>
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted-dark">Patiëntnummer</dt>
                            <dd class="col-sm-8">{{ $patient->Patientnummer }}</dd>

                            <dt class="col-sm-4 text-muted-dark">Geboortedatum</dt>
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($patient->Geboortedatum)->format('d-m-Y') }}</dd>

                            <dt class="col-sm-4 text-muted-dark">Geslacht</dt>
                            <dd class="col-sm-8">{{ $patient->Geslacht ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted-dark">Telefoonnummer</dt>
                            <dd class="col-sm-8">{{ $patient->Telefoonnummer }}</dd>

                            <dt class="col-sm-4 text-muted-dark">E-mail</dt>
                            <dd class="col-sm-8">{{ $patient->Email ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted-dark">Adres</dt>
                            <dd class="col-sm-8">{{ $patient->Adres ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted-dark">Opmerking</dt>
                            <dd class="col-sm-8">{{ $patient->Opmerking ?? '—' }}</dd>
                        </dl>

                        <div class="mt-4 d-flex flex-wrap gap-2">
                            <a href="{{ route('dossier.index', ['zoekterm' => $patient->Patientnummer]) }}" class="btn btn-soft-blue px-3 py-2">
                                <i class="fa-regular fa-folder-open me-1"></i> Open dossier
                            </a>
                            <a href="{{ route('patient.index') }}" class="btn btn-navy px-3 py-2">Terug</a>
                        </div>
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
