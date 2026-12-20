@props(['route', 'active' => null])
@php
    // Menu aktif jika nama route saat ini cocok dengan pola $active (atau $route)
    $isActive = request()->routeIs($active ?? $route);
@endphp
<li class="nav-item">
    <a href="{{ route($route) }}" class="nav-link text-white {{ $isActive ? 'active' : '' }}">
        {{ $slot }}
    </a>
</li>
