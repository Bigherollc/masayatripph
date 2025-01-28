<div class="form-group">
    @if(isset($label))
        <label>{{ $label }}</label>
    @endif
    <select
        class="form-control px-4 py-2 {{ $errors->has($name) ? 'border-danger' : '' }}"
        name="{{ $name }}"
        wire:model="{{ $name }}">
        <option value="" style="display: none">{{ $placeholder ?? 'Select an option' }}</option>
        @foreach($options as $option)
            <option value="{{ $option['value'] }}" {{ $option['value'] == $selected ? 'selected' : '' }}>
                {{ $option['title'] }}
            </option>
        @endforeach
    </select>
    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
