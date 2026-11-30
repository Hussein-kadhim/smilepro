<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('profile.edit') }}" class="btn btn-sm {{ request()->routeIs('profile.edit') ? 'btn-soft-blue' : 'btn-navy' }}">Profiel</a>
    <a href="{{ route('security.edit') }}" class="btn btn-sm {{ request()->routeIs('security.edit') ? 'btn-soft-blue' : 'btn-navy' }}">Beveiliging</a>
    <a href="{{ route('appearance.edit') }}" class="btn btn-sm {{ request()->routeIs('appearance.edit') ? 'btn-soft-blue' : 'btn-navy' }}">Weergave</a>
</div>
