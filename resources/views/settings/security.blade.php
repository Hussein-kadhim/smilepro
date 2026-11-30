@extends('layouts.smilepro', [
    'title' => 'Beveiliging',
    'breadcrumb' => 'Beveiliging',
    'active' => 'beveiliging',
])

@section('content')
    <section class="sp-hero-banner">
        <h1 class="sp-hero-title">Beveiliging</h1>
        <p class="sp-hero-subtitle">Wijzig je wachtwoord.</p>
    </section>

    @include('settings._nav')

    @if (session('status') === 'password-updated')
        <div class="alert alert-success" role="status">Wachtwoord opgeslagen.</div>
    @endif

    <div class="sp-table-wrapper p-4">
        <h2 class="h5 fw-bold mb-3">Wachtwoord wijzigen</h2>
        <form method="POST" action="{{ route('user-password.update') }}" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-12">
                <label for="current_password" class="form-label">Huidig wachtwoord</label>
                <input id="current_password" name="current_password" type="password" class="form-control" required autocomplete="current-password">
                @error('current_password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="password" class="form-label">Nieuw wachtwoord</label>
                <input id="password" name="password" type="password" class="form-control" required autocomplete="new-password">
                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="password_confirmation" class="form-label">Bevestig wachtwoord</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required autocomplete="new-password">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-soft-blue">Wachtwoord opslaan</button>
            </div>
        </form>
    </div>
@endsection
