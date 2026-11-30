@extends('layouts.smilepro', [
    'title' => $title ?? 'Agendaoverzicht',
    'breadcrumb' => 'Agendaoverzicht',
    'active' => 'agenda',
    'defaultNaam' => 'Dr. Peter Jansen',
    'defaultRol' => 'Tandarts',
    'stylesheet' => 'css/agenda_overzicht.css',
])

@section('content')
<section class="sp-hero-banner">
                    <h1 class="sp-hero-title">Agendaoverzicht</h1>
                    <p class="sp-hero-subtitle">Beheer en bekijk alle ingeplande afspraken en vrije tijdsloten voor Tandartspraktijk SmilePro.</p>
                </section>

                <!-- Desktop Overzichtskaarten (4 blokken volgens wireframe) -->
                <div class="row g-3 mb-4 d-none d-md-flex">
                    <div class="col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">
                                <i class="fa-solid fa-calendar-check me-1"></i> Afspraken vandaag
                            </div>
                            <div class="stat-card-body">
                                <div class="fs-3 fw-bold">{{ $totaalAfspraken }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">
                                <i class="fa-solid fa-stethoscope me-1"></i> Behandelingen
                            </div>
                            <div class="stat-card-body">
                                <div class="small fw-semibold">{{ $behandelingSamenvatting }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">
                                <i class="fa-regular fa-clock me-1"></i> Vrije tijdsloten
                            </div>
                            <div class="stat-card-body">
                                <div class="fs-4 fw-bold">{{ $vrijeTijdsloten }} Vrij</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">
                                <i class="fa-solid fa-chart-pie me-1"></i> Dagbezetting
                            </div>
                            <div class="stat-card-body">
                                <div class="fs-4 fw-bold">{{ $totaalAfspraken }} / {{ $totaalSloten }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobiele Overzichtskaarten (2 blokken volgens mobiele wireframe) -->
                <div class="row g-2 mb-3 d-flex d-md-none">
                    <div class="col-6">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">Afspraken vandaag</div>
                            <div class="stat-card-body p-2">
                                <div class="fs-5 fw-bold">{{ $totaalAfspraken }} / {{ $totaalSloten }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card h-100 text-center">
                            <div class="stat-card-header">Vrije tijdsloten</div>
                            <div class="stat-card-body p-2">
                                <div class="fs-5 fw-bold">{{ $vrijeTijdsloten }} tijdsloten</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Zoekbalk -->
                <form action="{{ route('agenda.index') }}" method="GET" class="mb-3" id="agendaSearchForm">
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
                            placeholder="Zoek patiënt, behandelaar of behandeling..."
                            aria-label="Zoek patiënt, behandelaar of behandeling"
                            autocomplete="off"
                        >
                    </div>
                </form>

                <!-- Teller + Knop "+ Afspraak toevoegen" -->
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 mb-3">
                    <div class="fw-semibold order-2 order-md-1 text-muted-dark">
                        <span id="afspraakTeller" class="text-white">{{ $afspraken->count() }}</span> afspraken gevonden
                    </div>
                    <div class="order-1 order-md-2">
                        <a href="#afspraak-toevoegen" class="btn btn-soft-blue w-100 w-md-auto px-3 py-2">
                            <i class="fa-solid fa-plus"></i> Afspraak toevoegen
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
                @elseif($afspraken->isEmpty())
                    <!-- Scenario (unhappy): Geen afspraken gevonden -->
                    <div class="unhappy-box p-3 mt-3" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Geen beschikbare gegevens:
                        </div>
                        @if(!empty($zoekterm))
                            <p class="mb-0">Geen afspraken gevonden voor zoekterm "{{ $zoekterm }}".</p>
                        @else
                            <p class="mb-0">Er zijn momenteel geen geplande afspraken beschikbaar in het agendaoverzicht.</p>
                        @endif
                    </div>
                @else
                    <!-- Desktop Tabel (zichtbaar vanaf md) -->
                    <div id="agendaTableWrapper" class="sp-table-wrapper table-responsive d-none d-md-block mb-3">
                        <table class="sp-table">
                            <thead>
                                <tr>
                                    <th>TIJD &amp; DATUM</th>
                                    <th>BEHANDELING</th>
                                    <th>BEHANDELAAR</th>
                                    <th>PATIËNTGEGEVENS</th>
                                    <th class="text-center">STATUS</th>
                                    <th class="text-center">ACTIES</th>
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
                                        <td class="fw-semibold">
                                            {{ $datumFormatted }} {{ $startFormatted }}
                                            <div class="text-muted-dark small fw-normal">{{ $startFormatted }} – {{ $eindFormatted }}</div>
                                        </td>
                                        <td>{{ $afspraak->BehandelingNaam }}</td>
                                        <td>{{ $afspraak->BehandelaarVoornaam }} {{ $afspraak->BehandelaarAchternaam }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $afspraak->PatientVoornaam }} {{ $afspraak->PatientAchternaam }}</div>
                                            <div class="text-muted-dark small">{{ $afspraak->Patientnummer }} &bull; Geb. {{ $gebFormatted }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill px-3 py-2 status-badge {{ $badgeClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <a href="#wijzigen-{{ $afspraak->Id }}" class="action-link">Wijzigen</a>
                                            <span class="text-muted-dark mx-1">|</span>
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
                            <div class="sp-mobile-card agenda-card-item">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="fw-bold mb-0">{{ $afspraak->PatientVoornaam }} {{ $afspraak->PatientAchternaam }}</h5>
                                        <div class="text-muted-dark small">{{ $afspraak->Patientnummer }}</div>
                                    </div>
                                    <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">{{ $statusLabel }}</span>
                                </div>

                                <div class="dossier-field-box mb-2 text-start">
                                    {{ $startFormatted }} – {{ $eindFormatted }} ({{ $dagKort }}) &nbsp; {{ $afspraak->BehandelingNaam }}
                                </div>

                                <div class="dossier-field-box mb-3 text-start">
                                    <i class="fa-solid fa-user-doctor me-1"></i> {{ $afspraak->BehandelaarVoornaam }} {{ $afspraak->BehandelaarAchternaam }}
                                </div>

                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="#wijzigen-{{ $afspraak->Id }}" class="btn btn-navy w-100 btn-sm fw-bold py-2">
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
                        @endforeach
                    </div>

                    <!-- Live zoekmelding als er tijdens het typen geen match is -->
                    <div id="liveGeenResultaten" class="unhappy-box p-3 mt-3 mb-3 d-none" role="status">
                        <div class="fw-bold mb-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Geen resultaten:
                        </div>
                        <p class="mb-0">Geen afspraken gevonden voor "<span id="liveZoekterm"></span>".</p>
                    </div>

                    <!-- Onderste balk: 1 tot X van X afspraken (volgens wireframe) -->
                    <div id="agendaPaginationBar" class="pagination-bar py-2 px-3 text-center small mb-4">
                        1 tot <span id="zichtbareCount">{{ $afspraken->count() }}</span> van {{ $afspraken->count() }} afspraken
                    </div>
                @endif
@endsection

@push('scripts')
<script>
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
@endpush
