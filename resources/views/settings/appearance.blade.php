@extends('layouts.smilepro', [
    'title' => 'Weergave',
    'breadcrumb' => 'Weergave',
    'active' => 'weergave',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Weergave</h1>
        <p class="sp-hero-subtitle">Kies licht, donker of het systeemthema.</p>
    </section>

    @include('settings._nav')

    <div class="d-flex flex-wrap gap-2">
        @foreach (['light' => 'Licht', 'dark' => 'Donker', 'system' => 'Systeem'] as $value => $label)
            <form method="POST" action="{{ route('appearance.update') }}">
                @csrf
                <input type="hidden" name="appearance" value="{{ $value }}">
                <button type="submit" class="btn {{ ($appearance ?? 'dark') === $value ? 'btn-soft-blue' : 'btn-navy' }}">{{ $label }}</button>
            </form>
        @endforeach
    </div>
@endsection
