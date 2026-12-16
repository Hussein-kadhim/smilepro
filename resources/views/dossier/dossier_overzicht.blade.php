@extends('layouts.smilepro', [
    'title' => $title ?? 'Dossieroverzicht',
    'breadcrumb' => 'Dossieroverzicht',
    'active' => 'dossier',
    'defaultNaam' => 'Dr. Peter Jansen',
    'defaultRol' => 'Tandarts',
    'stylesheet' => 'css/dossier_overzicht.css',
])

@section('content')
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

                <!-- Teller + Knoppen "+ Behandeling toevoegen" en "+ Dossier toevoegen" -->
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 mb-3">
                    <div class="fw-semibold order-2 order-md-1 text-muted-dark">
                        <span id="dossierTeller" class="text-white">{{ $dossiers->count() }}</span> dossiers gevonden
                    </div>
                    <div class="order-1 order-md-2 d-flex flex-wrap align-items-center gap-2">
                        @if(!empty($magBehandelingToevoegen))
                            <a href="{{ route('behandeling.create') }}" class="btn btn-soft-blue btn-sm text-nowrap px-3 py-2">
                                <i class="fa-solid fa-plus me-1"></i> Behandeling toevoegen
                            </a>
                        @endif
                        <a href="#dossier-toevoegen" class="btn btn-navy btn-sm text-nowrap px-3 py-2">
                            <i class="fa-solid fa-plus me-1"></i> Dossier toevoegen
                        </a>
                    </div>
                </div>

                @if(!empty($actiesucces))
                    <div class="sp-success-box p-3 mb-3" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-check me-1"></i> Bevestiging:
                        </div>
                        <p class="mb-0">{{ $actiesucces }}</p>
                    </div>
                @endif

                @if(!empty($actiefout))
                    <div class="unhappy-box p-3 mb-3" role="alert">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Actie mislukt:
                        </div>
                        <p class="mb-0">{{ $actiefout }}</p>
                    </div>
                @endif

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
@endsection

@push('scripts')
<script>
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
@endpush
