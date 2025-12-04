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
    <script src="https://cdn.tiny.cloud/1/hvvv2mtmnqxowef9qd9wtof7y2pakpckzv6jrthi7m74t45x/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        function initTinyMCE() {
            if (typeof tinymce !== 'undefined') {
                const ids = ['description', 'policy', 'termsAndConditions'];

                ids.forEach(id => {
                    const el = document.getElementById(id);
                    if (el && !tinymce.get(id)) {
                        tinymce.init({
                            selector: '#' + id,
                            height: 300,
                            plugins: 'link lists image code table',
                            toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code',
                            menubar: false,
                            setup: function(editor) {
                                editor.on('init', function() {
                                    if (el) editor.setContent(el.value);
                                });
                                editor.on('change blur', function() {
                                    editor.save();
                                    if (el) {
                                        el.value = editor.getContent();
                                        el.dispatchEvent(new Event('input'));
                                    }
                                });
                            }
                        });
                    }
                });
            }
        }

        // Refresh editors when tabs are clicked to fix rendering issues in hidden tabs
        document.addEventListener('click', function(e) {
            if (e.target.matches('.nav-link')) {
                setTimeout(() => {
                    initTinyMCE();
                    // Force resize for editors in the newly visible tab
                    tinymce.editors.forEach(editor => {
                        if (editor.getContainer().offsetParent !== null) {
                            editor.theme.resizeTo(null, 300); // Force resize
                        }
                    });
                }, 200);
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            initTinyMCE();
        });

        document.addEventListener('livewire:navigated', function() {
            initTinyMCE();
        });

        // Hook into Livewire updates
        Livewire.hook('message.processed', (message, component) => {
            initTinyMCE();
        });
    </script>
@endsection
