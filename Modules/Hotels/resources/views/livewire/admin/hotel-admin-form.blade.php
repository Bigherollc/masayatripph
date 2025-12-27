<div class="row">
    <div class="col">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            @foreach ($tabs as $tab)
                <li class="nav-item" role="presentation">
                    <button wire:click="setTab('{{ $tab['value'] }}')"
                        class="nav-link {{ $activeTab === $tab['value'] ? 'active show' : '' }}" type="button"
                        role="tab" aria-controls="pills-{{ $tab['value'] }}-tab"
                        aria-selected="{{ $activeTab === $tab['value'] ? 'true' : 'false' }}">
                        {{ $tab['title'] }}
                    </button>
                </li>
            @endforeach

        </ul>


        <div class="tab-content" id="pills-tabContent">
            @foreach ($tabs as $tab)
                <div class="tab-pane fade {{ $activeTab === $tab['value'] ? 'active show' : '' }}">
                    @include('hotels::components.' . $tab['value'])
                </div>
            @endforeach
        </div>
    </div>
</div>
@section('customPageJS')
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <script>
        const toolbarOptions = [
            ['bold', 'italic', 'underline', 'strike'], // toggled buttons
            ['blockquote', 'code-block'],
            ['link', 'image', 'video', 'formula'],

            [{
                'header': 1
            }, {
                'header': 2
            }], // custom button values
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
            }], // superscript/subscript
            [{
                'indent': '-1'
            }, {
                'indent': '+1'
            }], // outdent/indent
            [{
                'direction': 'rtl'
            }], // text direction

            [{
                'size': ['small', false, 'large', 'huge']
            }], // custom dropdown
            [{
                'header': [1, 2, 3, 4, 5, 6, false]
            }],

            [{
                'color': []
            }, {
                'background': []
            }], // dropdown with defaults from theme
            [{
                'font': []
            }],
            [{
                'align': []
            }],

            ['clean'] // remove formatting button
        ];

        function initQuill() {
            const ids = ['description', 'policy', 'termsAndConditions'];
            ids.forEach(id => {
                const containerId = 'editor-' + id;
                const container = document.getElementById(containerId);
                const hiddenInput = document.getElementById(id);

                if (container && !container.classList.contains('ql-container')) {
                    // Quill initialization
                    const quill = new Quill('#' + containerId, {
                        modules: {
                            toolbar: toolbarOptions
                        },
                        theme: 'snow'
                    });

                    // Sync changes to hidden input
                    quill.on('text-change', function() {
                        if (hiddenInput) {
                            hiddenInput.value = quill.root.innerHTML;
                            hiddenInput.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));
                        }
                    });

                    // If hidden input has value but editor is empty (edge case), sync back
                    // This creates a potential loop if not careful, but usually safe if checks match
                    if (hiddenInput && hiddenInput.value && quill.getText().trim().length === 0 && !container
                        .innerHTML.includes(hiddenInput.value)) {
                        // Careful with this. The blade view should have populated the innerHTML.
                        // But if we navigated away and back, maybe not?
                        // quill.clipboard.dangerouslyPasteHTML(hiddenInput.value);
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            initQuill();
        });

        document.addEventListener('livewire:navigated', function() {
            initQuill();
        });

        // Hook into Livewire updates
        Livewire.hook('message.processed', (message, component) => {
            initQuill();
        });

        // Refresh/Re-init on tab click if needed, though Quill is usually robust.
        document.addEventListener('click', function(e) {
            if (e.target.matches('.nav-link')) {
                setTimeout(initQuill, 200);
            }
        });
    </script>
@endsection
