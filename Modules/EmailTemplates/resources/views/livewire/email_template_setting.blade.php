<div class="page-wrapper">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <div class="page-content-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Email Templates</h4>
                        <p class="text-warning">Under Development</p>
                    </div>
                </div>
            </div>
            {{-- <button wire:click="showTemplate(0)" class="btn btn-primary btn-sm ml-2 mb-3">
                Create
            </button> --}}
            <div class="row">
                <div class="container">

                    <table id="hotelTable" class="table tw-bg-white table-striped">
                        <thead class="thead-light">
                            <tr>
                                @foreach ($columns as $column)
                                    <th style="width: {{ optional($column)['width'] }}">{{ $column['title'] }}</th>
                                @endforeach
                                {{-- <th style="width: 10%">Actions</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @if (empty($emailTemplates))
                                <p>No Records Found!</p>
                            @else
                                @foreach ($emailTemplates as $template)
                                    <tr>
                                        @foreach ($columns as $column)
                                            <td>
                                                @if ($column['key'] == 'tags')
                                                    {{ implode(', ', json_decode($template[$column['key']], true)) }}
                                                @elseif ($column['key'] == 'status')
                                                    <p
                                                        class="{{ $template[$column['key']] == 1 ? 'text-success' : 'text-warning' }}">
                                                        {{ $template[$column['key']] == 1 ? 'Active' : 'Under Development' }}
                                                    </p>
                                                @else
                                                    {{ $template[$column['key']] }}
                                                @endif
                                            </td>
                                        @endforeach
                                        {{-- <td>
                                            <button wire:click="showTemplate({{ $template->id }})"
                                                class="btn btn-primary btn-sm">
                                                Edit
                                            </button>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Edit Template</h4>
                                <p class="text-warning">Under Development</p>
                            </div>
                        </div>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="store">
                        @csrf
                        <div class="form-group">
                            <label for="template_key">Template Key</label>
                            <select wire:model="template_key" wire:change="onTemplateKeyChange($event.target.value)"
                                name="template_key" id="template_key" class="form-control">
                                <option value="" selected>-- Select a template key --</option>
                                @foreach ($templateKeys as $templateKey)
                                    <option value="{{ $templateKey }}">{{ $templateKey }}</option>
                                @endforeach
                            </select>
                            @error('template_key')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="template_name">Name</label>
                            <input type="text" wire:model="template_name" class="form-control">
                            @error('template_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="template_subject">Subject</label>
                            <input type="text" wire:model="template_subject" class="form-control">
                            @error('template_subject')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="template_tags">Tags</label>
                            <input type="text" wire:model="template_tags" class="form-control" disabled>
                        </div>

                        <label for="template_content">Content</label>
                        <div id="editor" wire:ignore></div>
                        <textarea id="template_content" wire:model="template_content" hidden></textarea>

                        <button type="submit" class="btn btn-primary mt-3">Save</button>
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

    // quill.on('text-change', function() {
    //     let value = document.getElementsByClassName('ql-editor')[0].innerHTML;
    //     @this.set('value', value)
    // })

    // Livewire.on("templateContentUpdated", content => {
    //     editor.root.innerHTML = content;
    // });
</script>
