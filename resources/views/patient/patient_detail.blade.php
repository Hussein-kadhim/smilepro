@extends('layouts.smilepro', [
    'title' => $title ?? 'Patiëntgegevens',
    'breadcrumb' => 'Patiëntgegevens',
    'active' => 'patient',
    'defaultNaam' => 'Fatima El Amrani',
    'defaultRol' => 'Tandartsassistent',
    'stylesheet' => 'css/style.css',
])

@section('topbar-actions')
    <a href="{{ route('patient.index') }}" class="btn btn-sm btn-navy px-3">
        <i class="fa-solid fa-arrow-left me-1"></i> Terug naar overzicht
    </a>
@endsection

@section('content')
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
@endsection
