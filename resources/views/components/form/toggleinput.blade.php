@props(['name', 'label'])

<div class="form-group">
    <div class="form-check form-switch">
        <input 
            type="checkbox" 
            class="form-check-input" 
            id="{{ $name }}" 
            name="{{ $name }}" 
            {{ $attributes->whereStartsWith('wire:model') }} 
        >
        <label class="form-check-label" for="{{ $name }}">{{ $label }}</label>
    </div>
</div>
