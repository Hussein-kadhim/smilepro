@extends('layouts.smilepro', [
    'title' => $title ?? 'Planningsoverzicht',
    'breadcrumb' => 'Planningsoverzicht',
    'active' => 'planning',
    'defaultNaam' => 'Fatima El Amrani',
    'defaultRol' => 'Tandartsassistent',
    'stylesheet' => 'css/agenda_overzicht.css',
])

@section('content')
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
@endsection
