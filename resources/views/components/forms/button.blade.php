@props([
    'type' => 'submit',
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'disabled' => false,
    'full' => false,
])

@php
    $variantClass = match($variant) {
        'primary' => 'btn-primary',
        'success' => 'btn-success',
        'danger'  => 'btn-danger',
        'ghost'   => 'btn-ghost',
        default   => 'btn-primary',
    };
    $sizeClass = match($size) {
        'sm' => 'py-2 px-3 text-xs',
        'lg' => 'py-3.5 px-6 text-sm',
        default => 'py-2.5 px-4 text-[13px]',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $disabled ? 'disabled' : '' }}
    {{ $attributes->merge(['class' => "btn {$variantClass} {$sizeClass}" . ($full ? ' w-full' : '')]) }}
>
    @if($icon)
        <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0"></i>
    @endif
    {{ $slot }}
</button>
