<div class="page-wrapper">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box d-flex align-items-center">
                        <span class="mr-3">
                            <a href="/email-templates">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6" width="20"
                                    height="20">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 19.5 8.25 12l7.5-7.5" />
                                </svg>
                            </a>
                        </span>
                        <h4 class="page-title">
                            @if ($template)
                                Edit Template
                            @else
                                Create Template
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="container">
                    @if ($template)
                        @if (session('email-send'))
                            <div class="alert alert-success">
                                {{ session('email-send') }}
                            </div>
                        @endif

                        <form wire:submit.prevent="sendTestEmail">
                            @csrf
                            <div class="form-group">
                                <label>Test Email</label>
                                <input placeholder="Enter your email to test this template..." type="text"
                                    wire:model.live="test_email" class="form-control" />
                                <button type="submit" class="btn btn-primary mt-3">
                                    Send a test email
                                </button>
                            </div>
                        </form>
                    @endif
                    <form wire:submit.prevent="store">
                        @csrf
                        <div class="form-group">
                            <label for="template_key">Template Key</label>
                            <select wire:model.change="template_key" @if ($template) disabled @endif
                                wire:change="onTemplateKeyChange($event.target.value)" name="template_key"
                                id="template_key" class="form-control">
                                <option value="" selected>-- Select a template key --</option>
                                @foreach ($templateKeys as $templateKey)
                                    <option value="{{ $templateKey['key'] }}">{{ $templateKey['key'] }}</option>
                                @endforeach
                            </select>
                            @error('template_key')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="template_status">Status</label>
                            <select wire:model.change="template_status" name="template_status" id="template_status"
                                class="form-control">
                                <option value="1" selected>Active</option>
                                <option value="0" selected>Inactive</option>
                            </select>
                            @error('template_status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="template_name">Name</label>
                            <input type="text" wire:model.live="template_name" class="form-control">
                            @error('template_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="template_subject">Subject</label>
                            <input type="text" wire:model.live="template_subject" class="form-control">
                            @error('template_subject')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="template_tags">Tags</label>
                            <div class="form-control">{{ $template_tags }}</div>
                            <input type="hidden" wire:model.live="template_tags" class="form-control" disabled>
                        </div>


                        <div id="emailPreview">
                            <label>Email Content Preview</label>
                            <div class="mb-3">
                                <button type="button" class="btn btn-primary" onclick="toggleEditor()">
                                    Click to Edit Content
                                </button>
                            </div>
                            <div class="border border-info rounded p-3" style="height: 400px;" id="previewContent">
                                <div class="default-list" style="all: initial; all: unset;">
                                    {!! $template_content !!}
                                </div>
                            </div>
                        </div>

                        <div wire:ignore id="editorContainer" style="display: none;">
                            <div class="mb-3">
                                <button type="button" class="btn btn-primary" onclick="saveContent()">
                                    Click to Preview Content
                                </button>
                            </div>
                            <div id="editor" style="height: 400px;"></div>
                        </div>

                        <input type="hidden" id="template_content" wire:model.live="template_content">
                        <div>
                            <button type="submit" class="btn btn-primary mt-3">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    const quill = new Quill('#editor', {
        theme: 'snow'
    });

    function toggleEditor() {
        document.getElementById('emailPreview').style.display = 'none';
        document.getElementById('editorContainer').style.display = 'block';

        let content = document.getElementById("template_content").value;
        document.getElementsByClassName('ql-editor')[0].innerHTML = content;
    }

    function saveContent() {
        let content = document.getElementsByClassName('ql-editor')[0].innerHTML;

        // Update hidden input (Livewire will sync this)
        // document.getElementById("template_content").value = content;
        @this.set('template_content', content); // Livewire update

        // Show updated preview
        // document.getElementById('previewContent').innerHTML = content;

        // Toggle back to preview mode
        document.getElementById('emailPreview').style.display = 'block';
        document.getElementById('editorContainer').style.display = 'none';
    }

    // quill.on('text-change', function() {
    //     let value = document.getElementsByClassName('ql-editor')[0].innerHTML;
    //     @this.set('value', value)
    // });

    // function updateQuillFromHiddenInput() {
    //     let content = document.getElementById("template_content").value;
    //     console.log(content);
    //     document.getElementsByClassName('ql-editor')[0].innerHTML = content;
    // }

    // document.getElementById("template_content").addEventListener("input", updateQuillFromHiddenInput);
    // updateQuillFromHiddenInput();
</script>
