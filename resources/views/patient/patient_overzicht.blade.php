@extends('layouts.smilepro', [
    'title' => $title ?? 'Patiëntenoverzicht',
    'breadcrumb' => 'Patiëntenoverzicht',
    'active' => 'patient',
    'defaultNaam' => 'Fatima El Amrani',
    'defaultRol' => 'Tandartsassistent',
    'stylesheet' => 'css/style.css',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Patiëntenoverzicht</h1>
        <p class="sp-hero-subtitle">Bekijk en doorzoek geregistreerde patiënten van Tandartspraktijk SmilePro.</p>
    </section>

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

        <div id="liveGeenResultaten" class="unhappy-box p-3 mt-3 d-none" role="status">
            <div class="fw-bold mb-1">
                <i class="fa-solid fa-circle-exclamation me-1"></i> Geen resultaten:
            </div>
            <p class="mb-0">Geen patiënten gevonden voor "<span id="liveZoekterm"></span>".</p>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    const zoekInput = document.getElementById('zoekInput');
    const tableWrapper = document.getElementById('patientTableWrapper');
    const cardsContainer = document.getElementById('patientCardsContainer');
    const tableRows = document.querySelectorAll('.patient-row');
    const cardItems = document.querySelectorAll('.patient-card-item');
    const liveGeenResultaten = document.getElementById('liveGeenResultaten');
    const liveZoekterm = document.getElementById('liveZoekterm');

    if (zoekInput) {
        zoekInput.addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();
            let aantalZichtbaar = 0;

            tableRows.forEach((row) => {
                const match = row.textContent.toLowerCase().includes(term);
                row.style.display = match ? '' : 'none';
                if (match) aantalZichtbaar++;
            });

            cardItems.forEach((card) => {
                const match = card.textContent.toLowerCase().includes(term);
                card.style.display = match ? '' : 'none';
            });

            if (liveGeenResultaten && tableRows.length > 0) {
                if (aantalZichtbaar === 0) {
                    liveZoekterm.textContent = this.value.trim();
                    liveGeenResultaten.classList.remove('d-none');
                    if (tableWrapper) tableWrapper.classList.replace('d-md-block', 'd-md-none');
                    if (cardsContainer) cardsContainer.classList.add('d-none');
                } else {
                    liveGeenResultaten.classList.add('d-none');
                    if (tableWrapper) tableWrapper.classList.replace('d-md-none', 'd-md-block');
                    if (cardsContainer) cardsContainer.classList.remove('d-none');
                }
            }
        });
    }
</script>
@endpush
