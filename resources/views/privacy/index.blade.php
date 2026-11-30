@extends('layouts.smilepro', [
    'title' => 'Privacy en rechten',
    'breadcrumb' => 'Privacy en rechten',
    'active' => 'privacy',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Privacy en rechten</h1>
        <p class="sp-hero-subtitle">Bekijk welke gegevens wij verwerken, je AVG-rechten en je toestemming.</p>
    </section>

    @if ($fout)
        <div class="unhappy-box p-3 mb-3" role="alert">{{ $fout }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="sp-table-wrapper p-4 h-100">
                <h2 class="h5 fw-bold">Welke gegevens wij verwerken</h2>
                @foreach ($gegevens as $gegeven)
                    <div class="mb-3">
                        <div class="fw-semibold">{{ $gegeven['naam'] }}</div>
                        <p class="small text-muted-dark mb-0">{{ $gegeven['doel'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sp-table-wrapper p-4 h-100">
                <h2 class="h5 fw-bold">Mijn rechten (AVG)</h2>
                @foreach ($rechten as $recht)
                    <div class="mb-3">
                        <div class="fw-semibold">{{ $recht['naam'] }}</div>
                        <p class="small text-muted-dark mb-0">{{ $recht['uitleg'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sp-table-wrapper p-4 h-100">
                <h2 class="h5 fw-bold">Mijn toestemming</h2>
                @if ($toestemming)
                    <p class="mb-1"><strong>Gegevensverwerking:</strong> {{ $toestemming['gegevensverwerking'] ? 'Ja' : 'Nee' }}</p>
                    <p class="mb-1"><strong>Communicatie:</strong> {{ $toestemming['communicatie'] ? 'Ja' : 'Nee' }}</p>
                    <p class="small text-muted-dark mb-0">Datum akkoord: {{ \Carbon\Carbon::parse($toestemming['datum_akkoord'])->format('d-m-Y') }}</p>
                @elseif (! $fout)
                    <p role="status" class="mb-0">U heeft nog geen toestemming vastgelegd.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
