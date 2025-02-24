<div class="form-group">
    @if(isset($label))
        <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif
    <div class="d-flex flex-row align-items-center">
        @foreach($options as $option)
           <div class="mx-2 d-flex flex-row">
               <input name="{{$name}}" wire:model="{{ $name }}" value="{{$option['value']}}" type="checkbox" class="mr-1">
               <h4>{{$option['title']}}</h4>
           </div>
        @endforeach
    </div>
    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

