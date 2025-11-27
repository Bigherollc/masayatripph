<div class="form-group">
    @if(isset($label))
        <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif
    <input
        wire:key="{{$name}}-{{now()->timestamp}}"
        class="form-control px-3 py-2  {{$name}} {{ $errors->has($name) ? 'border-danger' : '' }}"
        placeholder="{{ $placeholder ?? '' }}"
        name="{{ $name }}"
        type="number"
        id="{{$name}}"
        @if(isset($readonly)) readonly @endif
        @if(isset($disabled) && (! $disabled)) disabled @endif
        value="{{isset($value) ? $value : ''}}"
        wire:model="{{ $name }}">
        @if(isset($link))
          <div class="mt-1">
              <a href="{{$link}}" target="_" class="underline mt-1 tw-text-blue-500">Click here to view all free icon here</a>
          </div>
        @endif

    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
