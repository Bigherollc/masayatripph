@props([
    'id' => 'editor-' . uniqid(),
    'value' => '',
    'label' => null,
    'required' => null,
])

<div class="form-group">
    @if (isset($label))
        <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif
    <div wire:ignore {{ $attributes }}>

        <script>
            if (!document.getElementById('quill-css')) {
                var link = document.createElement('link');
                link.id = 'quill-css';
                link.href = 'https://cdn.quilljs.com/1.3.6/quill.snow.css';
                link.rel = 'stylesheet';
                document.head.appendChild(link);
            }
            if (!document.getElementById('quill-js')) {
                var script = document.createElement('script');
                script.id = 'quill-js';
                script.src = 'https://cdn.quilljs.com/1.3.6/quill.js';
                document.head.appendChild(script);
            }
        </script>

        <div id="editor-container-{{ $id }}" style="min-height: 200px;">
            {!! $value !!}
        </div>

        <script>
            (function() {
                var initQuill{{ str_replace(['-', '.'], '_', $id) }} = function() {
                    if (typeof Quill === 'undefined') {
                        setTimeout(initQuill{{ str_replace(['-', '.'], '_', $id) }}, 200);
                        return;
                    }

                    var container = document.getElementById('editor-container-{{ $id }}');
                    if (container && !container.__quill && !container.classList.contains('ql-container')) {

                        var toolbarOptions = [
                            ['bold', 'italic', 'underline', 'strike'],
                            ['blockquote', 'code-block'],
                            ['link', 'image', 'video', 'formula'],
                            [{
                                'header': 1
                            }, {
                                'header': 2
                            }],
                            [{
                                'list': 'ordered'
                            }, {
                                'list': 'bullet'
                            }, {
                                'list': 'check'
                            }],
                            [{
                                'script': 'sub'
                            }, {
                                'script': 'super'
                            }],
                            [{
                                'indent': '-1'
                            }, {
                                'indent': '+1'
                            }],
                            [{
                                'direction': 'rtl'
                            }],
                            [{
                                'size': ['small', false, 'large', 'huge']
                            }],
                            [{
                                'header': [1, 2, 3, 4, 5, 6, false]
                            }],
                            [{
                                'color': []
                            }, {
                                'background': []
                            }],
                            [{
                                'font': []
                            }],
                            [{
                                'align': []
                            }],
                            ['clean']
                        ];

                        var quill = new Quill('#editor-container-{{ $id }}', {
                            modules: {
                                toolbar: toolbarOptions
                            },
                            theme: 'snow'
                        });

                        container.__quill = quill;

                        quill.on('text-change', function() {
                            @this.set('{{ $attributes->wire('model')->value() }}', quill.root.innerHTML);
                        });
                    }
                };

                if (document.readyState === 'complete' || document.readyState === 'interactive') {
                    initQuill{{ str_replace(['-', '.'], '_', $id) }}();
                } else {
                    document.addEventListener('DOMContentLoaded', initQuill{{ str_replace(['-', '.'], '_', $id) }});
                }
            })();

            // Livewire navigation listener
            document.addEventListener('livewire:navigated', function() {
                // Optional: trigger re-init if needed
            });
        </script>
    </div>

    @error($attributes->wire('model')->value())
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
