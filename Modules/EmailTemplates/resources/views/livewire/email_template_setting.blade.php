<div class="page-wrapper">
    {{-- <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet"> --}}
    <div class="page-content-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Email Templates</h4>
                    </div>
                </div>
            </div>
            @if (session()->has('email-send'))
                <div class="alert alert-success">{{ session('email-send') }}</div>
            @endif

            @if (session()->has('variable-saved'))
                <div class="alert alert-success">{{ session('variable-saved') }}</div>
            @endif
            <a href="/show-email-templates?id=0">
                <button class="btn btn-primary btn-sm ml-2 mb-3">
                    Create Template
                </button>
            </a>
            <button wire:click="showTagForm" class="btn btn-primary btn-sm ml-2 mb-3">
                Create/Edit Tags
            </button>
            <div class="row">
                <div class="container">
                    @if (session('success-saved'))
                        <div class="alert alert-success">
                            {{ session('success-saved') }}
                        </div>
                    @endif
                    <table id="emailTemplates" class="table tw-bg-white table-striped">
                        <thead class="thead-light">
                            <tr>
                                @foreach ($columns as $column)
                                    <th style="width: {{ optional($column)['width'] }}">{{ $column['title'] }}</th>
                                @endforeach
                                <th style="width: 20%">Actions</th>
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
                                                    {{ $template[$column['key']] }}
                                                    {{-- {{ implode(', ', json_decode($template[$column['key']], true)) }} --}}
                                                @elseif ($column['key'] == 'status')
                                                    <p
                                                        class="{{ $template[$column['key']] == 1 ? 'text-success' : 'text-warning' }}">
                                                        {{ $template[$column['key']] == 1 ? 'Active' : 'Inactive' }}
                                                    </p>
                                                @else
                                                    {{ $template[$column['key']] }}
                                                @endif
                                            </td>
                                        @endforeach
                                        <td>
                                            <a href="/show-email-templates?id={{ $template->id }}">
                                                <button class="btn btn-primary btn-sm">
                                                    Edit
                                                </button>
                                            </a>

                                            <button wire:click="showEmailModal({{ $template->id }})"
                                                class="btn btn-primary btn-sm">
                                                Send Test
                                            </button>

                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
            <!-- Modal -->
            @if ($showCreateTag)
                <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-dialog-scrollable" role="document"
                        style="max-height: 75vh; width: 75%;">
                        <div class="modal-content" style="max-height: 75vh; overflow-y: auto;">
                            <div class="modal-header">
                                <h5 class="modal-title">Email Tags/Variables</h5>
                                <button type="button" class="close" wire:click="showTagForm">
                                    &times;
                                </button>
                            </div>
                            <form wire:submit.prevent="saveVariable" wire:key="{{ time() }}">
                                @csrf
                                <div class="p-3">
                                    <div class="form-group">
                                        <label for="variable_key">Variable Key</label>
                                        <input wire:model.defer="variable_key" type="text" class="form-control"
                                            placeholder="[Variable Key]">
                                        @error('variable_key')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="variable_value">Variable Value</label>
                                        <input wire:model.defer="variable_value" type="text" class="form-control"
                                            placeholder="Enter value">
                                        @error('variable_value')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <button class="btn btn-primary btn-sm">
                                        Save
                                    </button>
                                </div>
                            </form>

                            <table id="emailTags" class="table tw-bg-white table-striped">
                                <thead class="thead-light">
                                    <tr>
                                        @foreach ($tagsColumns as $column)
                                            <th style="width: {{ optional($column)['width'] }}">{{ $column['title'] }}
                                            </th>
                                        @endforeach
                                        <th style="width: 20%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (empty($emailTemplates))
                                        <p>No Records Found!</p>
                                    @else
                                        @foreach ($emailTags as $template)
                                            <tr>
                                                @foreach ($tagsColumns as $column)
                                                    <td>
                                                        {{ $template[$column['key']] }}
                                                    </td>
                                                @endforeach
                                                <td>
                                                    <button wire:click="selectVariable({{ $template['id'] }})"
                                                        class="btn btn-primary btn-sm">
                                                        Edit
                                                    </button>
                                                    <button wire:click="deleteVariable({{ $template['id'] }})"
                                                        class="btn btn-primary btn-sm">
                                                        Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            @if ($showEmailForm)
                <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background: rgba(0,0,0,0.5);">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Send Test Email: {{ $selectedTemplate->name ?? '' }}</h5>
                                <button type="button" class="close" wire:click="showEmailModal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input type="text" wire:model="test_email" class="form-control"
                                    placeholder="Enter your name">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" wire:loading.remove
                                    wire:click="sendTestEmail">
                                    Send
                                </button>
                                <button type="button" class="btn btn-primary" wire:loading>
                                    Sending...
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
