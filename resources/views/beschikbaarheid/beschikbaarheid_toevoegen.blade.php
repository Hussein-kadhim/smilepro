@extends('layouts.smilepro', [
    'title' => $title ?? 'Beschikbaarheid toevoegen',
    'breadcrumb' => 'Beschikbaarheid / toevoegen',
    'active' => 'beschikbaarheid',
    'defaultNaam' => 'Dr. Peter Jansen',
    'defaultRol' => 'Tandarts',
    'stylesheet' => 'css/agenda_overzicht.css',
])

@section('content')
    @php
        $ingelogdeNaam = auth()->user()?->name;
        $geselecteerdeMedewerker = old('medewerker_id', $standaardMedewerkerId);
        $formAction = !empty($demoScenario)
            ? route('beschikbaarheid.store', ['demo' => $demoScenario])
            : route('beschikbaarheid.store');
    @endphp

    <div class="sp-form-shell mx-auto">
        <section class="sp-hero-banner">
            <h1 class="sp-hero-title">Beschikbaarheid toevoegen</h1>
            <p class="sp-hero-subtitle d-none d-md-block">
                @if(!empty($ingelogdeNaam))
                    Voeg een nieuwe beschikbare werkdag of tijdvak toe voor {{ $ingelogdeNaam }}.
                @else
                    Voeg een nieuwe beschikbare werkdag of tijdvak toe zodat patiënten op deze momenten kunnen boeken.
                @endif
            </p>
            <p class="sp-hero-subtitle d-md-none">Nieuwe werkdag of tijdvak vastleggen.</p>
        </section>

        @if(!empty($foutmelding))
            <div class="unhappy-box p-3 mb-4" role="alert">
                <div class="fw-bold mb-1">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Foutmelding:
                </div>
                <p class="mb-0">{{ $foutmelding }}</p>
            </div>
        @endif

        @if(!empty($actiefout))
            <div class="unhappy-box p-3 mb-4" role="alert">
                <div class="fw-bold mb-1">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Opslaan mislukt:
                </div>
                <p class="mb-0">{{ $actiefout }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="unhappy-box p-3 mb-4" role="alert">
                <div class="fw-bold mb-1">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> Controleer uw invoer:
                </div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="sp-form-card">
            <h2 class="h5 fw-bold mb-4 d-none d-md-block">Nieuwe beschikbaarheid toevoegen</h2>

            <form method="POST" action="{{ $formAction }}" id="beschikbaarheidForm" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="medewerker_id" class="form-label sp-form-label">Behandelaar</label>
                    <select
                        id="medewerker_id"
                        name="medewerker_id"
                        class="form-select sp-input @error('medewerker_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Kies een behandelaar...</option>
                        @foreach($behandelaren as $behandelaar)
                            <option
                                value="{{ $behandelaar->Id }}"
                                @selected((string) $geselecteerdeMedewerker === (string) $behandelaar->Id)
                            >
                                {{ $behandelaar->Voornaam }} {{ $behandelaar->Achternaam }} ({{ $behandelaar->Functie }})
                            </option>
                        @endforeach
                    </select>
                    @error('medewerker_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="datum" class="form-label sp-form-label">Datum</label>
                    <input
                        id="datum"
                        name="datum"
                        type="date"
                        value="{{ old('datum') }}"
                        class="form-control sp-input @error('datum') is-invalid @enderror"
                        required
                    >
                    @error('datum')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="starttijd" class="form-label sp-form-label">Starttijd</label>
                        <input
                            id="starttijd"
                            name="starttijd"
                            type="time"
                            value="{{ old('starttijd') }}"
                            class="form-control sp-input @error('starttijd') is-invalid @enderror"
                            required
                        >
                        @error('starttijd')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label for="eindtijd" class="form-label sp-form-label">Eindtijd</label>
                        <input
                            id="eindtijd"
                            name="eindtijd"
                            type="time"
                            value="{{ old('eindtijd') }}"
                            class="form-control sp-input @error('eindtijd') is-invalid @enderror"
                            required
                        >
                        @error('eindtijd')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="is_beschikbaar" class="form-label sp-form-label">Status</label>
                        <select
                            id="is_beschikbaar"
                            name="is_beschikbaar"
                            class="form-select sp-input @error('is_beschikbaar') is-invalid @enderror"
                            required
                        >
                            <option value="1" @selected((string) old('is_beschikbaar', '1') === '1')>Beschikbaar</option>
                            <option value="0" @selected((string) old('is_beschikbaar', '1') === '0')>Niet beschikbaar</option>
                        </select>
                        @error('is_beschikbaar')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6 d-none d-md-block">
                        <label for="behandelkamer" class="form-label sp-form-label">
                            Behandelkamer <span class="text-muted-dark fw-normal">(optioneel)</span>
                        </label>
                        <select
                            id="behandelkamer"
                            name="behandelkamer"
                            class="form-select sp-input @error('behandelkamer') is-invalid @enderror"
                        >
                            <option value="">Geen specifieke kamer</option>
                            @foreach($behandelkamers as $kamer)
                                <option value="{{ $kamer }}" @selected(old('behandelkamer') === $kamer)>
                                    {{ $kamer }}
                                </option>
                            @endforeach
                        </select>
                        @error('behandelkamer')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="opmerking" class="form-label sp-form-label">
                        Opmerking <span class="text-muted-dark fw-normal">(optioneel, max. 250 tekens)</span>
                    </label>
                    <textarea
                        id="opmerking"
                        name="opmerking"
                        rows="4"
                        maxlength="250"
                        class="form-control sp-input @error('opmerking') is-invalid @enderror"
                        placeholder="Bijv. Spreekuur ochtend en middag"
                    >{{ old('opmerking') }}</textarea>
                    @error('opmerking')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Desktop knoppen -->
                <div class="d-none d-md-flex align-items-center justify-content-between gap-2 pt-2">
                    <a href="{{ route('beschikbaarheid.index') }}" class="btn btn-outline-light-dark px-3 py-2">
                        Terug naar overzicht
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('beschikbaarheid.index') }}" class="btn btn-ghost-dark px-3 py-2">
                            Annuleren
                        </a>
                        <button type="submit" class="btn btn-soft-blue px-4 py-2" data-submit-btn>
                            <i class="fa-solid fa-plus me-1"></i> Beschikbaarheid opslaan
                        </button>
                    </div>
                </div>

                <!-- Mobiele knoppen -->
                <div class="d-flex flex-column gap-2 d-md-none pt-2">
                    <button type="submit" class="btn btn-soft-blue w-100 py-2" data-submit-btn>
                        <i class="fa-solid fa-plus me-1"></i> Beschikbaarheid opslaan
                    </button>
                    <a href="{{ route('beschikbaarheid.index') }}" class="btn btn-cancel-outline w-100 py-2">
                        Annuleren
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('beschikbaarheidForm');
    if (form) {
        form.addEventListener('submit', function () {
            form.querySelectorAll('[data-submit-btn]').forEach(function (button) {
                button.disabled = true;
            });
        });
    }
</script>
@endpush
