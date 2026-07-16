@props(['route', 'icon', 'label'])

@php
    $isActive = request()->routeIs($route . '*');
@endphp

<a href="{{ route($route) }}"
   class="sidebar-nav-item {{ $isActive ? 'active' : '' }}">
    <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0 {{ $isActive ? 'text-white' : 'text-slate-500' }}"></i>
    <span>{{ $label }}</span>
</a>
