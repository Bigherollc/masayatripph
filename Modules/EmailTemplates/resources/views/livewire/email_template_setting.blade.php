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
            <a href="/show-email-templates?id=0">
                <button class="btn btn-primary btn-sm ml-2 mb-3">
                    Create Template
                </button>
            </a>
            <a href="/show-email-templates?id=0">
                <button class="btn btn- btn-sm ml-2 mb-3">
                    Create/Edit Tags
                </button>
            </a>
            <div class="row">
                <div class="container">
                    @if (session('success-saved'))
                        <div class="alert alert-success">
                            {{ session('success-saved') }}
                        </div>
                    @endif
                    <table id="hotelTable" class="table tw-bg-white table-striped">
                        <thead class="thead-light">
                            <tr>
                                @foreach ($columns as $column)
                                    <th style="width: {{ optional($column)['width'] }}">{{ $column['title'] }}</th>
                                @endforeach
                                <th style="width: 10%">Actions</th>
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
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
