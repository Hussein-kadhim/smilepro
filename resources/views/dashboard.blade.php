@extends('layouts.smilepro', [
    'title' => 'Dashboard',
    'breadcrumb' => 'Dashboard',
    'active' => 'dashboard',
    'defaultNaam' => $naam ?? 'SmilePro',
    'defaultRol' => $rol ?? 'Gebruiker',
    'stylesheet' => 'css/style.css',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">{{ $naam ? 'Welkom, '.$naam : 'Welkom bij SmilePro' }}</h1>
        <p class="sp-hero-subtitle">{{ $praktijkmanager ? 'Praktijkoverzicht' : 'Mijn SmilePro' }}</p>
        <div class="d-flex flex-wrap gap-2 mt-3">
            @if(!empty($isMedewerker))
                <a href="{{ route('agenda.index') }}" class="btn btn-soft-blue btn-sm">Agendaoverzicht</a>
                <a href="{{ route('dossier.index') }}" class="btn btn-soft-blue btn-sm">Dossieroverzicht</a>
            @elseif(($rol ?? '') === 'Patient')
                <a href="{{ route('afspraken.index') }}" class="btn btn-soft-blue btn-sm">Mijn afspraken</a>
            @endif
            <a href="{{ route('home') }}" class="btn btn-navy btn-sm">Homepage</a>
        </div>
    </section>

    @if($overzicht)
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card h-100 text-center">
                    <div class="stat-card-header">Afspraken</div>
                    <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $overzicht['afspraken'] }}</div></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100 text-center">
                    <div class="stat-card-header">Afgeronde behandelingen</div>
                    <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $overzicht['behandelingen'] }}</div></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card h-100 text-center">
                    <div class="stat-card-header">Omzet uit betaalde facturen</div>
                    <div class="stat-card-body">
                        <div class="fs-4 fw-bold">&euro; {{ number_format((float) $overzicht['omzet'], 2, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($praktijkmanager || $gegevensOnbeschikbaar)
        <div class="unhappy-box p-3 mb-4" role="{{ $gegevensOnbeschikbaar ? 'alert' : 'status' }}">
            @if($gegevensOnbeschikbaar)
                <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:</div>
                <p class="mb-0">Gegevens zijn momenteel niet beschikbaar.</p>
            @else
                <p class="mb-0" role="status">Gegevens zijn momenteel niet beschikbaar.</p>
            @endif
        </div>
    @endif

    @if(! $gegevensOnbeschikbaar && (! $praktijkmanager || $recenteAfspraken->isNotEmpty()))
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="sp-table-wrapper p-4 h-100">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h2 class="h5 fw-bold mb-0">Mijn afspraken</h2>
                        <a href="{{ $afsprakenUrl }}" class="action-link">Bekijk alle afspraken</a>
                    </div>

                    @if($recenteAfspraken->isEmpty())
                        <p role="status" class="mb-0 text-muted-dark">Er staan nog geen afspraken bij dit account.</p>
                    @else
                        <div class="table-responsive">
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
                                    @foreach($recenteAfspraken as $afspraak)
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
                    @endif
                </div>
            </div>

            @if($profielUrl)
                <div class="col-lg-4">
                    <div class="sp-table-wrapper p-4 h-100">
                        <h2 class="h5 fw-bold mb-2">Mijn profiel</h2>
                        <p class="text-muted-dark small mb-3">Beheer je naam, e-mailadres en wachtwoord.</p>
                        <a href="{{ $profielUrl }}" class="btn btn-navy btn-sm">Accountinstellingen</a>
                    </div>
                </div>
            @endif
        </div>
    @endif
@endsection
