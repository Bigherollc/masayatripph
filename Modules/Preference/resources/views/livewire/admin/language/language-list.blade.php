<div class="row">
    <div class="col-md-12 col-12">
        <div class="form-group">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('error') }}
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('info') }}
            </div>
        @endif
    </div>
    <div class="col-12">
        <div class="table-responsive dash-social">
            <table id="languageTable" class="table tw-bg-white table-striped">
                <thead class="thead-light">
                <tr>
                    @foreach($columns as $column)
                        <th>{{$column['title']}}</th>
                    @endforeach
                    <th style="width: 10%">Actions</th>
                </tr>
                </thead>
                <tbody>
                @if($data->total() > 0)
                    @foreach($data as $item)
                        <tr>
                            @foreach($columns as $column)
                                @php
                                    $field = explode('.', $column['field']);
                                    $value = $item;
                                    foreach ($field as $key) {
                                        $value = $value->$key ?? null;
                                    }
                                @endphp
                                @if(isset($column['type']) && $column['type'] === 'chips')
                                    <td><span class="text-uppercase badge badge-primary">{{$value}}</span></td>
                                @elseif(isset($column['type']) && $column['type'] === 'activate')
                                    <td>
                                        <div class="form-switch form-check ms-2">
                                            <input
                                                wire:change.debounce.300="activate({{ $item['id'] }})"
                                                @checked($value)
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                            >
                                        </div>
                                    </td>
                                @else
                                    <td>{{$value}}</td>
                                @endif
                            @endforeach
                            <td class="py-2">
                                <a class="mx-1" href="/preference/languages/{{$item->id}}">
                                    <i class="fas fa-eye text-success font-16" title="Translation List"></i>
                                </a>
                                <a href="/preference/languages/{{$item->id}}/edit">
                                    <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                </a>
                                <a href="javascript:void(0);"
                                   onclick="if (confirm('Are you sure you want to delete this language?')) { @this.destroy({{ $item->id }}) }">
                                    <i class="fas fa-trash-alt text-danger font-16" title="Delete"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="99" class="py-4 text-center">No data</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    <div class="col-12 d-flex justify-content-between align-items-center mt-3">
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted">Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} results</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per page:</label>
                <select id="perPage" class="form-control form-control-sm" wire:model.live="perPage" style="width: auto;">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            {{ $data->links('livewire::bootstrap') }}
        </div>
    </div>
