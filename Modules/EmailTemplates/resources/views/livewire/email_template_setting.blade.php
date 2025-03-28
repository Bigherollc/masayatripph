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
                                        <th style="width: 30%">Actions</th>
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
                                                <td class="d-flex gap-2">
                                                    <a wire:click="selectVariable({{ $template['id'] }})"
                                                        class=" text-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6" height="25px" width="25px">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                        </svg>
                                                    </a>
                                                    <a wire:click="deleteVariable({{ $template['id'] }})"
                                                        class=" text-danger">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6" height="25px" width="25px">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                        </svg>
                                                    </a>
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
