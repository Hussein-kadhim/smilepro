@extends('layouts.smilepro', [
    'title' => $title ?? 'Beschikbaarheid',
    'breadcrumb' => 'Beschikbaarheid',
    'active' => 'beschikbaarheid',
    'defaultNaam' => 'Dr. Peter Jansen',
    'defaultRol' => 'Tandarts',
    'stylesheet' => 'css/agenda_overzicht.css',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Beschikbaarheid</h1>
        <p class="sp-hero-subtitle">Bekijk en beheer beschikbare werkdagen en tijdvakken van alle behandelaren bij Tandartspraktijk SmilePro.</p>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="stat-card h-100 text-center">
                <div class="stat-card-header">
                    <i class="fa-regular fa-clock me-1"></i> Beschikbare tijdvakken
                </div>
                <div class="stat-card-body">
                    <div class="fs-3 fw-bold">{{ $totaalTijdvakken }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card h-100 text-center">
                <div class="stat-card-header">
                    <i class="fa-solid fa-user-doctor me-1"></i> Actieve behandelaren
                </div>
                <div class="stat-card-body">
                    <div class="fs-3 fw-bold">{{ $aantalBehandelaren }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-block">
            <div class="stat-card h-100 text-center">
                <div class="stat-card-header">
                    <i class="fa-solid fa-calendar-plus me-1"></i> Online boekbaarheid
                </div>
                <div class="stat-card-body">
                    <div class="small fw-semibold text-muted-dark">Alleen actieve tijdvakken zijn boekbaar</div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('beschikbaarheid.index') }}" method="GET" class="mb-3">
        <div class="input-group sp-search-group">
            <span class="input-group-text">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input
                type="text"
                name="zoekterm"
                value="{{ $zoekterm }}"
                class="form-control py-2"
                placeholder="Zoek behandelaar, functie, datum of opmerking..."
                aria-label="Zoek in beschikbaarheid"
                autocomplete="off"
            >
        </div>
    </form>

    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 mb-3">
        <div class="fw-semibold order-2 order-md-1 text-muted-dark">
            <span class="text-white">{{ $beschikbaarheden->count() }}</span> tijdvakken gevonden
        </div>
        @if(!empty($magToevoegen))
            <div class="order-1 order-md-2">
                <a href="{{ route('beschikbaarheid.create') }}" class="btn btn-soft-blue w-100 w-md-auto px-3 py-2">
                    <i class="fa-solid fa-plus me-1"></i> Beschikbaarheid toevoegen
                </a>
            </div>
        @endif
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
        <div class="unhappy-box p-3 mt-3" role="alert">
            <div class="fw-bold mb-1">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:
            </div>
            <p class="mb-0">{{ $foutmelding }}</p>
        </div>
    @elseif($beschikbaarheden->isEmpty())
        <div class="unhappy-box p-3 mt-3" role="status">
            <div class="fw-bold mb-1">
                <i class="fa-solid fa-circle-exclamation me-1"></i> Geen beschikbare gegevens:
            </div>
            @if(!empty($zoekterm))
                <p class="mb-0">Geen beschikbaarheid gevonden voor zoekterm "{{ $zoekterm }}".</p>
            @else
                <p class="mb-0">Er zijn momenteel nog geen beschikbare werkdagen of tijdvakken vastgelegd.</p>
            @endif
        </div>
    @else
        <div class="sp-table-wrapper table-responsive d-none d-md-block mb-3">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>DATUM</th>
                        <th>TIJDVAK</th>
                        <th>BEHANDELAAR</th>
                        <th>FUNCTIE</th>
                        <th>OPMERKING</th>
                        <th class="text-center">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($beschikbaarheden as $item)
                        @php
                            $datumFormatted = \Carbon\Carbon::parse($item->Datum)->format('d-m-Y');
                            $startFormatted = substr((string) $item->Starttijd, 0, 5);
                            $eindFormatted = substr((string) $item->Eindtijd, 0, 5);
                            $isBeschikbaar = (bool) $item->IsBeschikbaar;
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $datumFormatted }}</td>
                            <td>{{ $startFormatted }} – {{ $eindFormatted }}</td>
                            <td class="fw-semibold">{{ $item->BehandelaarVoornaam }} {{ $item->BehandelaarAchternaam }}</td>
                            <td class="text-muted-dark">{{ $item->BehandelaarFunctie }}</td>
                            <td>{{ $item->Opmerking ?: '—' }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill px-3 py-2 status-badge {{ $isBeschikbaar ? 'badge-afgerond' : 'badge-geannuleerd' }}">
                                    {{ $isBeschikbaar ? 'Beschikbaar' : 'Niet beschikbaar' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-column gap-3 d-md-none mb-3">
            @foreach($beschikbaarheden as $item)
                @php
                    $datumFormatted = \Carbon\Carbon::parse($item->Datum)->format('d-m-Y');
                    $startFormatted = substr((string) $item->Starttijd, 0, 5);
                    $eindFormatted = substr((string) $item->Eindtijd, 0, 5);
                    $isBeschikbaar = (bool) $item->IsBeschikbaar;
                @endphp
                <div class="sp-mobile-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="fw-bold mb-0">{{ $item->BehandelaarVoornaam }} {{ $item->BehandelaarAchternaam }}</h5>
                            <div class="text-muted-dark small">{{ $item->BehandelaarFunctie }}</div>
                        </div>
                        <span class="badge rounded-pill px-3 py-2 {{ $isBeschikbaar ? 'badge-afgerond' : 'badge-geannuleerd' }}">
                            {{ $isBeschikbaar ? 'Beschikbaar' : 'Niet beschikbaar' }}
                        </span>
                    </div>
                    <div class="dossier-field-box mb-2 text-start">
                        <i class="fa-regular fa-calendar me-1"></i> {{ $datumFormatted }} &nbsp;&bull;&nbsp; {{ $startFormatted }} – {{ $eindFormatted }}
                    </div>
                    @if(!empty($item->Opmerking))
                        <div class="dossier-field-box text-start text-muted-dark">
                            {{ $item->Opmerking }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="pagination-bar py-2 px-3 text-center small mb-4">
            1 tot {{ $beschikbaarheden->count() }} van {{ $beschikbaarheden->count() }} tijdvakken
        </div>
    @endif
@endsection
