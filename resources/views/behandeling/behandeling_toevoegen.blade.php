@extends('layouts.smilepro', [
    'title' => $title ?? 'Behandeling toevoegen',
    'breadcrumb' => 'Dossieroverzicht / behandeling toevoegen',
    'active' => 'dossier',
    'defaultNaam' => 'Dr. Peter Jansen',
    'defaultRol' => 'Tandarts',
    'stylesheet' => 'css/dossier_overzicht.css',
])

@section('content')
    @php
        $geselecteerdeMedewerker = old('medewerker_id', $standaardMedewerkerId);
        $geselecteerdeStatus = old('status', 'Afgerond');
        $formAction = !empty($demoScenario)
            ? route('behandeling.store', ['demo' => $demoScenario])
            : route('behandeling.store');
    @endphp

    <div class="sp-form-shell mx-auto">
        <section class="sp-hero-banner">
            <h1 class="sp-hero-title">Behandeling toevoegen</h1>
            <p class="sp-hero-subtitle d-none d-md-block">
                Voeg een uitgevoerde behandeling toe aan het dossier van een patiënt.
            </p>
            <p class="sp-hero-subtitle d-md-none">
                Behandeling vastleggen in patiëntdossier.
            </p>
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
            <h2 class="h5 fw-bold mb-4 d-none d-md-block">Nieuwe behandeling toevoegen</h2>

            <form method="POST" action="{{ $formAction }}" id="behandelingForm" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="patient_id" class="form-label sp-form-label">Patiënt</label>
                    <select
                        id="patient_id"
                        name="patient_id"
                        class="form-select sp-input @error('patient_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Kies een patiënt...</option>
                        @foreach($patientDossiers as $dossier)
                            <option
                                value="{{ $dossier->PatientId }}"
                                @selected((string) old('patient_id') === (string) $dossier->PatientId)
                            >
                                {{ $dossier->Voornaam }} {{ $dossier->Achternaam }} ({{ $dossier->Patientnummer }})
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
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
                    <div class="col-12 col-md-6">
                        <label for="behandeling_id" class="form-label sp-form-label">Behandeling</label>
                        <select
                            id="behandeling_id"
                            name="behandeling_id"
                            class="form-select sp-input @error('behandeling_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Kies een behandeling...</option>
                            @foreach($behandelingen as $behandeling)
                                <option
                                    value="{{ $behandeling->Id }}"
                                    data-duur="{{ $behandeling->DuurMinuten }}"
                                    @selected((string) old('behandeling_id') === (string) $behandeling->Id)
                                >
                                    {{ $behandeling->Naam }} ({{ $behandeling->Code }}) – {{ $behandeling->DuurMinuten }} min
                                </option>
                            @endforeach
                        </select>
                        @error('behandeling_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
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
                    <div class="col-6 col-md-3">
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
                    <div class="col-6 col-md-3">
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
                        <label for="status" class="form-label sp-form-label">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="form-select sp-input @error('status') is-invalid @enderror"
                            required
                        >
                            @foreach($statussen as $statusOptie)
                                <option value="{{ $statusOptie }}" @selected($geselecteerdeStatus === $statusOptie)>
                                    {{ $statusOptie }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tandstatus" class="form-label sp-form-label">
                            Tandstatus bijwerken <span class="text-muted-dark fw-normal">(optioneel)</span>
                        </label>
                        <select
                            id="tandstatus"
                            name="tandstatus"
                            class="form-select sp-input @error('tandstatus') is-invalid @enderror"
                        >
                            <option value="">Niet bijwerken</option>
                            @foreach($tandstatussen as $tandstatusOptie)
                                <option value="{{ $tandstatusOptie }}" @selected(old('tandstatus') === $tandstatusOptie)>
                                    {{ $tandstatusOptie }}
                                </option>
                            @endforeach
                        </select>
                        @error('tandstatus')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="opmerking" class="form-label sp-form-label">
                        Opmerking <span class="text-muted-dark fw-normal">(max. 250 tekens)</span>
                    </label>
                    <textarea
                        id="opmerking"
                        name="opmerking"
                        rows="4"
                        maxlength="250"
                        class="form-control sp-input @error('opmerking') is-invalid @enderror"
                        placeholder="Bijv. Vulling composiet aangebracht op element 16, occlusie gecontroleerd."
                    >{{ old('opmerking') }}</textarea>
                    <div class="text-muted-dark small mt-1">Maximaal 250 tekens</div>
                    @error('opmerking')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Desktop knoppen -->
                <div class="d-none d-md-flex align-items-center justify-content-between gap-2 pt-2">
                    <a href="{{ route('dossier.index') }}" class="btn btn-outline-light-dark px-3 py-2">
                        Terug naar overzicht
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('dossier.index') }}" class="btn btn-ghost-dark px-3 py-2">
                            Annuleren
                        </a>
                        <button type="submit" class="btn btn-soft-blue px-4 py-2" data-submit-btn>
                            <i class="fa-solid fa-plus me-1"></i> Behandeling opslaan
                        </button>
                    </div>
                </div>

                <!-- Mobiele knoppen -->
                <div class="d-flex flex-column gap-2 d-md-none pt-2">
                    <button type="submit" class="btn btn-soft-blue w-100 py-2" data-submit-btn>
                        <i class="fa-solid fa-plus me-1"></i> Behandeling opslaan
                    </button>
                    <a href="{{ route('dossier.index') }}" class="btn btn-cancel-outline w-100 py-2">
                        Annuleren
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const behandelingForm = document.getElementById('behandelingForm');
    const behandelingSelect = document.getElementById('behandeling_id');
    const starttijdInput = document.getElementById('starttijd');
    const eindtijdInput = document.getElementById('eindtijd');

    function berekenEindtijd() {
        if (!behandelingSelect || !starttijdInput || !eindtijdInput) return;
        const selectedOption = behandelingSelect.options[behandelingSelect.selectedIndex];
        const duur = selectedOption ? parseInt(selectedOption.getAttribute('data-duur') || '', 10) : NaN;
        const start = starttijdInput.value;

        if (!start || Number.isNaN(duur)) return;
        const [uren, minuten] = start.split(':').map(Number);
        if (Number.isNaN(uren) || Number.isNaN(minuten)) return;

        const totaalMinuten = uren * 60 + minuten + duur;
        if (totaalMinuten >= 24 * 60) return;

        const eindUren = String(Math.floor(totaalMinuten / 60)).padStart(2, '0');
        const eindMinuten = String(totaalMinuten % 60).padStart(2, '0');
        eindtijdInput.value = `${eindUren}:${eindMinuten}`;
    }

    if (behandelingSelect) behandelingSelect.addEventListener('change', berekenEindtijd);
    if (starttijdInput) starttijdInput.addEventListener('change', berekenEindtijd);

    if (behandelingForm) {
        behandelingForm.addEventListener('submit', function () {
            behandelingForm.querySelectorAll('[data-submit-btn]').forEach(function (button) {
                button.disabled = true;
            });
        });
    }
</script>
@endpush
