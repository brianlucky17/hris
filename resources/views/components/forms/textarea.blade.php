@props([
    'name',
    'label' => null,
    'value' => '',
    'placeholder' => '',
    'rows' => 3,
    'required' => false,
    'id' => null,
])

@php $fieldId = $id ?? $name; @endphp

<div>
    @if($label)
        <label for="{{ $fieldId }}" class="ess-label">{{ $label }}</label>
    @endif
    <textarea
        name="{{ $name }}"
        id="{{ $fieldId }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        class="ess-input resize-none @error($name) border-rose-500/50 @enderror"
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
    @enderror
</div>
