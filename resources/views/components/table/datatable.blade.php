<div class="table-responsive dash-social">

    <table id="hotelTable" class="table tw-bg-white table-striped">
        <thead class="thead-light">
        <tr>
            @foreach($columns as $column)
                <th style="width: {{optional($column)['width']}}">{{$column['title']}}</th>
            @endforeach
            @isset($action)
                <th style="width: 10%">Actions</th>
            @endisset

        </tr>
        </thead>
        <tbody>
        @if(isset($data))
            @if(($data instanceof \Illuminate\Pagination\AbstractPaginator ? $data->total() : count($data)) > 0)
                @foreach($data as $item)
                    <tr>
                        @foreach($columns as $column)

                            @php
                                $field = explode('.', $column['field']); // Split nested field names by dot
                                $value = $item;
                                foreach ($field as $key) {
                                    $value = $value->$key ?? null;

                                    //if(is_numeric($value)) {
                                    //    $value = number_format($value, 2);
                                    //}
                                }
                            @endphp
                            @if(isset($column['type']) && $column['type'] === 'datetime')
                                <td style="vertical-align: top"
                                    class="align-top ">{{ \Carbon\Carbon::parse($item[$column['field']])->format('M d, Y   h:i A') }}</td>
                            @elseif(isset($column['type']) && $column['type'] === 'icon')
                                <td><i class="{{$value}}"></i></td>
                            @elseif(isset($column['type']) && $column['type'] === 'image')
                                <td>
                                    <img style="width: 6rem;" src="{{ asset('storage-setting/'.$value) }}" alt="">
                                </td>
                            @elseif(isset($column['type']) && $column['type'] === 'imageResource')
                                <td>
                                    <img style="width: 6rem;" src="{{ getImageResource($value) }}" alt="">
                                </td>
                            @elseif(isset($column['type']) && $column['type'] === 'chips')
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
                            @elseif(isset($column['type']) && $column['type'] === 'array')
                                <td>
                                    <ul style="list-style: none">
                                        @foreach($item[$column['field']] as $icon)
                                            <li class="d-flex">
                                                @if($icon['icon'])
                                                    <span style="font-size: 16px;margin-right: 15px;"
                                                          class="{{$icon['icon']}}"></span>
                                                @else
                                                    <span style="font-size: 8px;margin-right: 25px; margin-top: 6px"
                                                          class="fa fa-circle"></span>
                                                @endif
                                                <span>{{$icon['name']}}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                            @elseif(isset($column['type']) && $column['type'] === 'is_featured')
                               <td>
                                    <label class="switch">
                                        <input type="checkbox"
                                            wire:click="setFeatured({{ $item->id }})"
                                            {{ $featured[$item->id] ? 'checked' : '' }}>
                                        <span class="slider-round"></span>
                                    </label>
                                </td>
                            @elseif(isset($column['type']) && $column['type'] === 'post_status')
                                <td>
                                    <span class="badge {{ $item->status == 1 ? 'bg-success' : 'bg-danger' }} tw-text-white">
                                        {{ $item->status == 1 ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            @else
                                <td>{{$value}}</td>
                            @endif
                        @endforeach
                        <td class="py-2">
                            @isset($action)
                                {{$action}}
                            @endisset

                            @isset($show)
                                <a class="mx-1" href="{{$edit.$item[isset($id_key) ? $id_key : 'id']}}">
                                    <i class="fas fa-eye text-success font-16" title="Translation List"></i>
                                </a>
                            @endisset
                            @isset($edit)
                                <a href="{{$edit.$item[isset($id_key) ? $id_key : 'id'].'/edit'}}">
                                    <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                </a>
                            @endisset
                             @isset($manage)
                                <a href="{{$manage.$item[isset($id_key) ? $id_key : 'id']}}">
                                    <i class="fas fa-home text-primary font-16" title="Manage"></i>
                                </a>
                            @endisset
                            @isset($delete)
                                <a href="javascript:void(0);"
                                    onclick="if (confirm('Are you sure you want to delete this package?')) { @this.destroy({{ $item[$id_key ?? 'id'] }}) }">
                                        <i class="fas fa-trash-alt text-danger font-16" title="Delete"></i>
                                </a>
                            @endisset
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
    {{-- Pagination handled in parent view --}}
</div>
