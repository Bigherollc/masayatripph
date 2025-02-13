<div class="form-group">
    @if(isset($label))
        <label>{{ $label }}</label>
    @endif
    <textarea
        class="form-control px-4 py-2 {{ $errors->has($name) ? 'border-danger' : '' }}"
        placeholder="{{ $placeholder ?? '' }}"
        name="{{ $name }}"
        rows="{{$rows ?? '3'}}"
        wire:model="{{ $name }}"></textarea>
    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
