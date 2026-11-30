@extends('layouts.smilepro', [
    'title' => 'Meldingen en tips',
    'breadcrumb' => 'Meldingen en tips',
    'active' => 'meldingen',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Meldingen en tips</h1>
        <p class="sp-hero-subtitle">Bekijk je meldingen, behandeladvies en tips.</p>
    </section>

    @if ($fout)
        <div class="unhappy-box p-3 mb-3" role="alert">{{ $fout }}</div>
    @endif

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('meldingen.index') }}" class="btn btn-sm {{ $actiefType ? 'btn-navy' : 'btn-soft-blue' }}">Alles</a>
        @foreach ($types as $type)
            <a href="{{ route('meldingen.index', ['type' => $type]) }}" class="btn btn-sm {{ $actiefType === $type ? 'btn-soft-blue' : 'btn-navy' }}">{{ $type }}</a>
        @endforeach
    </div>

    @if (count($meldingen) === 0 && ! $fout)
        <p role="status">Er zijn op dit moment geen meldingen of tips voor u.</p>
    @endif

    <div class="d-flex flex-column gap-3">
        @foreach ($meldingen as $melding)
            <article class="sp-table-wrapper p-4" data-testid="melding">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <h2 class="h5 mb-0">{{ $melding['titel'] }}</h2>
                    <span class="badge text-bg-secondary">{{ $melding['type'] }}</span>
                </div>
                <p class="mt-2 mb-2">{{ $melding['bericht'] }}</p>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="small text-muted-dark">{{ $melding['datum'] ? \Carbon\Carbon::parse($melding['datum'])->locale('nl')->isoFormat('D MMMM YYYY') : '' }}</span>
                    @if (! $melding['is_gelezen'])
                        <form method="POST" action="{{ route('meldingen.gelezen', $melding['id']) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-navy">Markeer als gelezen</button>
                        </form>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endsection
