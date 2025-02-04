<div class="row">
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <div>
                        <small>Create new translation here.</small>
                    </div>
                </div>
            </div>
            <div class="card-body" wire:key="{{\Carbon\Carbon::now()}}">
                <div class="col-md-12">
                    <x-form.textinput :value="$from ?? ''"  name="from" label="Base Text" placeholder="Enter base text"/>
                </div>
                <div class="col-md-12">
                    <x-form.textinput  :value="$to ?? ''"  name="to" label="Translation" placeholder="Enter translation"/>
                </div>
                <div class="col-12 mt-4">
                    <button class="btn btn-primary" wire:click="create">{{$translation_id ? 'Update' : 'Create'}}</button>
                    <a href="javascript:void(0);" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-8" wire:key="{{\Carbon\Carbon::now()->addSecond()}}">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <div>
                        <small>Below are the list of translations.</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 col-12">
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
                    </div>
                    <div class="col-12">
                        <table id="hotelTable" class="table tw-bg-white table-striped">
                            <thead class="thead-light">
                            <tr>
                                @foreach($columns as $column)
                                    <th style="width: {{optional($column)['width']}}">{{$column['title']}}</th>
                                @endforeach
                                <th style="width: 10%">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(isset($data))
                                @if(count($data) > 0)
                                    @foreach($data as $item)
                                        <tr>
                                            @foreach($columns as $column)

                                                @php
                                                    $field = explode('.', $column['field']); // Split nested field names by dot
                                                    $value = $item;
                                                    foreach ($field as $key) {
                                                        $value = $value->$key ?? null;
                                                    }
                                                @endphp

                                                <td>{{$value}}</td>

                                            @endforeach
                                            <td class="py-2">
                                                <a href="javascript:void(0);"
                                                   wire:click="edit({{$item[$id_key ?? 'id']}})">
                                                    <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                                </a>

                                                <a href="javascript:void(0);"
                                                   wire:confirm
                                                   wire:click="destroy({{ $item[$id_key ?? 'id'] }})">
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
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

