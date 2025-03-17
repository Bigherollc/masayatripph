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
        <div class="table-responsive dash-social">

            <table id="hotelTable" class="table tw-bg-white table-striped">
                <thead class="thead-light">
                <tr>
                    @foreach($columns as $column)
                        <th style="width: {{optional($column)['width']}}">{{$column['title']}}</th>
                    @endforeach
                    <th style="width: 10%">Is Active?</th>
                    <th style="width: 10%">Is Default?</th>
                    <th style="width: 10%">Actions</th>
                </tr>
                </thead>
                <tbody>
                @if(isset($data))
                    @if(count($data) > 0)
                        @foreach($data as $item)
                            <tr>
                                @foreach($columns as $column)
                                    <td>{{$item[$column['field']]}}</td>
                                @endforeach

                                <td>
                                    <input wire:key="status-{{now()->timestamp}}" type="checkbox" wire:click="toggleActive({{ $item['id'] }})" @checked($item['active'])>
                                </td>
                                    <td>
                                    <input  wire:key="default-{{now()->timestamp}}" type="checkbox" wire:click="toggleDefault({{ $item['id'] }})" @checked($item['default'])>
                                </td>

                                <td>
                                    <a href="javascript:void(0);"
                                        wire:click="editStorage({{$item['id']}})" class="">
                                        <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                    </a>
                                    <a href="javascript:void(0);"
                                       wire:confirm
                                       wire:click="destroy({{ $item['id'] }})">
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
            <div>
                {{ $data->links() }}
            </div>
        </div>

    </div>
</div>
