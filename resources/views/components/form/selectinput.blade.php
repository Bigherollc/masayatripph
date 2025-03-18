<div class="form-group">
    @if(isset($label))
        <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif
    <select
        wire:key="{{$name}}-{{now()->timestamp}}"
        class="form-control px-2 pe-4 py-2 {{ $errors->has($name) ? 'border-danger' : '' }}"
        name="{{ $name }}"
        wire:model.live.debounce.300ms="{{ $name }}">
        <option value="" style="display: none">{{ $placeholder ?? 'Select an option' }}</option>
        @foreach($options as $option)
            <option value="{{ $option['value'] }}">{{ $option['title'] }}</option>
        @endforeach
    </select>
    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>



