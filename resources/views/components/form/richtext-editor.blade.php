@section('headerStyle')
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@endsection

@props(['initialValue' => ''])
<div wire:ignore
     x-data
     @trix-change="$dispatch('input', $event.target.value)"
>
    <input value="{{$initialValue}}" type="hidden">
    <trix-editor  class="form-control"></trix-editor>


</div>
