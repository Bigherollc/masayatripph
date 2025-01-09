<div class="form-group">
    @if(isset($label))
        <label>{{ $label }}</label>
    @endif
    <input
        type="password"
        class="form-control px-4 py-2 {{ $errors->has($name) ? 'border-danger' : '' }}"
        placeholder="{{ $placeholder ?? '' }}"
        name="{{ $name }}"
        wire:model="{{ $name }}">
    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
