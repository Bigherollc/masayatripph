@props([
    'id' => 'mytextarea',
    'value' => '',
    'label' => null,
    'required' => null,
])

<div class="form-group">
    @if(isset($label))
        <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif
    <div wire:ignore {{ $attributes }}>
        <script src="{{ asset('tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>

        <textarea class="form-control" id="{{ $id }}">{{ $value }}</textarea>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (tinymce.get('{{ $id }}')) {
                    tinymce.get('{{ $id }}').remove();
                }

                tinymce.init({
                    selector: '#{{ $id }}',
                    plugins: 'lists link image table code',
                    toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
                    setup: function (editor) {
                        editor.on('init change', function () {
                            editor.save();
                        });

                        editor.on('change', function () {
                            @this.
                            set('{{ $attributes->wire("model")->value() }}', editor.getContent());
                        });
                    }
                });
            });
        </script>
    </div>

    @error($attributes->wire("model")->value())
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>


<style>
    .tox-promotion, .tox-statusbar__branding {
        display: none !important;
    }
</style>
