<div class="form-group">
    @if(!empty($label))
        <label>{{ $label }}</label>
    @endif
    <select
        class="form-control px-4 py-2 {{ $errors->has($name ?? '') ? 'border-danger' : '' }}"
        name="{{ $name ?? '' }}"
        wire:model="{{ $name ?? '' }}">
        <option value="" style="display: none">{{ $placeholder ?? 'Select an option' }}</option>
        @if(!empty($options) && is_array($options))
            @foreach($options as $option)
                <option value="{{ $option['value'] ?? '' }}"
                    {{ isset($selected) && ($option['value'] ?? '') == $selected ? 'selected' : '' }}>
                    {{ $option['title'] ?? 'Unknown' }}
                </option>
            @endforeach
        @endif
    </select>
    @if(isset($name) && $errors->has($name))
        <small class="text-danger">{{ $errors->first($name) }}</small>
    @endif
</div>
