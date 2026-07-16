@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => '',
    'placeholder' => 'Pilih...',
    'required' => false,
    'disabled' => false,
    'id' => null,
])

@php $fieldId = $id ?? $name; @endphp

<div>
    @if($label)
        <label for="{{ $fieldId }}" class="ess-label">{{ $label }}</label>
    @endif
    <select
        name="{{ $name }}"
        id="{{ $fieldId }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        class="ess-input @error($name) border-rose-500/50 @enderror"
        {{ $attributes }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $val => $label_text)
            <option value="{{ $val }}" {{ old($name, $selected) == $val ? 'selected' : '' }}>{{ $label_text }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
    @enderror
</div>
