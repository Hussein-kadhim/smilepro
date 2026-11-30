@extends('layouts.smilepro', [
    'title' => 'Beoordelingen',
    'breadcrumb' => 'Beoordelingen',
    'active' => 'beoordelingen',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Beoordelingen en feedback</h1>
        <p class="sp-hero-subtitle">Bekijk de beoordelingen van patiënten.</p>
    </section>

    @if ($fout)
        <div class="unhappy-box p-3 mb-3" role="alert">{{ $fout }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card h-100 text-center">
                <div class="stat-card-header">Gemiddelde score</div>
                <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $gemiddelde !== null ? $gemiddelde : '–' }}</div></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card h-100 text-center">
                <div class="stat-card-header">Aantal beoordelingen</div>
                <div class="stat-card-body"><div class="fs-4 fw-bold">{{ $aantal }}</div></div>
            </div>
        </div>
    </div>

    @if (count($beoordelingen) === 0 && ! $fout)
        <p role="status">Er zijn nog geen beoordelingen ontvangen.</p>
    @else
        <div class="sp-table-wrapper table-responsive">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>PATIËNT</th>
                        <th>SCORE</th>
                        <th>FEEDBACK</th>
                        <th>DATUM</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($beoordelingen as $beoordeling)
                        <tr>
                            <td>{{ $beoordeling['patient'] }}</td>
                            <td>{{ $beoordeling['score'] }} / 5</td>
                            <td>{{ $beoordeling['feedback'] ?? 'Geen feedback' }}</td>
                            <td>{{ $beoordeling['datum'] ? \Carbon\Carbon::parse($beoordeling['datum'])->format('d-m-Y') : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
