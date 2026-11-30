@extends('layouts.smilepro', [
    'title' => $title ?? 'Facturenoverzicht',
    'breadcrumb' => 'Facturenoverzicht',
    'active' => 'factuur',
    'defaultNaam' => 'Mark Vermeer',
    'defaultRol' => 'Praktijkmanager',
    'stylesheet' => 'css/style.css',
])

@section('content')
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
@endsection
