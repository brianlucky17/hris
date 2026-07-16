@props([
    'name',
    'type' => 'text',
    'label' => null,
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'id' => null,
])

@php $fieldId = $id ?? $name; @endphp

<div>
    @if($label)
        <label for="{{ $fieldId }}" class="ess-label">{{ $label }}</label>
    @endif
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $fieldId }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        class="ess-input @error($name) border-rose-500/50 @enderror"
        {{ $attributes }}
    >
    @error($name)
        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
    @enderror
</div>
