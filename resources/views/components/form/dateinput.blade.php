<div class="form-group">
    @if(isset($label))
        <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif
    <input
        type="date"
        class="form-control px-2 py-2 {{ $errors->has($name) ? 'border-danger' : '' }}"
        placeholder="{{ $placeholder ?? '' }}"
        name="{{ $name }}"
        wire:model="{{ $name }}">
    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
