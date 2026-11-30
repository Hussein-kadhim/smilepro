@extends('layouts.smilepro', [
    'title' => 'Profiel',
    'breadcrumb' => 'Profiel',
    'active' => 'profiel',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Profiel</h1>
        <p class="sp-hero-subtitle">Beheer je naam en e-mailadres.</p>
    </section>

    @include('settings._nav')

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success" role="status">Profiel opgeslagen.</div>
    @endif

    <div class="sp-table-wrapper p-4 mb-4">
        <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
            @csrf
            @method('PATCH')
            <div class="col-12">
                <label for="name" class="form-label">Naam</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="form-control" required autocomplete="name">
                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="email" class="form-label">E-mailadres</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="form-control" required autocomplete="username">
                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-soft-blue">Opslaan</button>
            </div>
        </form>
    </div>

    <div class="unhappy-box p-4">
        <h2 class="h5 fw-bold">Account verwijderen</h2>
        <p class="mb-3">Dit kan niet ongedaan worden gemaakt.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" class="row g-3">
            @csrf
            @method('DELETE')
            <div class="col-md-6">
                <label for="password" class="form-label">Wachtwoord</label>
                <input id="password" name="password" type="password" class="form-control" required autocomplete="current-password">
                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-danger">Account verwijderen</button>
            </div>
        </form>
    </div>
@endsection
