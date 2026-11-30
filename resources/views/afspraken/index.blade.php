@extends('layouts.smilepro', [
    'title' => 'Mijn afspraken',
    'breadcrumb' => 'Mijn afspraken',
    'active' => 'afspraken',
    'defaultNaam' => 'Mark Vermeer',
    'defaultRol' => 'Patient',
    'stylesheet' => 'css/style.css',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Mijn afspraken</h1>
        <p class="sp-hero-subtitle">Bekijk je behandelingen, tijden en bevestigingsstatus.</p>
    </section>

    @php
        $aantal = $afspraken->count();
        $aantalBevestigd = $afspraken->whereIn('Status', ['Geaccepteerd', 'Bevestigd'])->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-6">
            <div class="stat-card h-100 text-center">
                <div class="stat-card-header"><i class="fa-regular fa-calendar me-1"></i> Afspraken</div>
                <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $aantal }} afspraken</div></div>
            </div>
        </div>
        <div class="col-6 col-md-6">
            <div class="stat-card h-100 text-center">
                <div class="stat-card-header"><i class="fa-solid fa-circle-check me-1"></i> Bevestigd</div>
                <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $aantalBevestigd }} bevestigd</div></div>
            </div>
        </div>
    </div>

    <div class="sp-table-wrapper p-4">
        <h2 class="h5 fw-bold mb-3">Afsprakenoverzicht</h2>

        @if(!empty($databasefout))
            <div class="unhappy-box p-3" role="alert">
                <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:</div>
                <p class="mb-0">Afspraken konden momenteel niet worden opgehaald.</p>
            </div>
        @elseif($afspraken->isEmpty())
            <p role="status" class="mb-0 text-muted-dark">Er zijn geen afspraken beschikbaar.</p>
        @else
            <div class="table-responsive d-none d-md-block">
                <table class="sp-table">
                    <thead>
                        <tr>
                            <th>BEHANDELING</th>
                            <th>DATUM</th>
                            <th>TIJD</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($afspraken as $afspraak)
                            <tr>
                                <td class="fw-semibold">{{ $afspraak->Naam }}</td>
                                <td>{{ \Carbon\Carbon::parse($afspraak->Datum)->format('d-m-Y') }}</td>
                                <td>{{ substr((string) $afspraak->Starttijd, 0, 5) }}–{{ substr((string) $afspraak->Eindtijd, 0, 5) }}</td>
                                <td><span class="badge text-bg-secondary">{{ $afspraak->Status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column gap-3 d-md-none">
                @foreach($afspraken as $afspraak)
                    <div class="sp-mobile-card">
                        <h5 class="fw-bold mb-1">{{ $afspraak->Naam }}</h5>
                        <p class="small text-muted-dark mb-1">
                            {{ \Carbon\Carbon::parse($afspraak->Datum)->format('d-m-Y') }}
                            · {{ substr((string) $afspraak->Starttijd, 0, 5) }}–{{ substr((string) $afspraak->Eindtijd, 0, 5) }}
                        </p>
                        <span class="badge text-bg-secondary">{{ $afspraak->Status }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
