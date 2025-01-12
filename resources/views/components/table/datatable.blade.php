<div class="table-responsive dash-social">

    <table id="hotelTable" class="table">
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
                            @if(isset($column['type']) && $column['type'] === 'datetime')
                                <td>{{ $item[$column['field']]->diffForHumans() }}</td>
                            @else
                                <td>{{$value}}</td>
                            @endif
                        @endforeach
                        <td>
                            @if(isset($edit))
                                <a href="{{$edit.$item['id'].'/edit'}}">
                                    <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                </a>
                            @endif
                            @if(isset($delete))
                                <a href="javascript:void(0);" wire:confirm wire:click="destroy({{ $item['id'] }})">
                                    <i class="fas fa-trash-alt text-danger font-16" title="Delete"></i>
                                </a>
                            @endif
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
