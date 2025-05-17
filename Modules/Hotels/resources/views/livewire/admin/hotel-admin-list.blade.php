<div >
    <div class="card">
        <div class="card-header">
            <h5>Filter Hotel</h5>
            <small>Select filter button to view results.</small>
        </div>
        <div class="card-body" wire:key="{{now()}}">
            <div class="row">
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label>Search</label>
                        <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control" label="Search" >
                    </div>
                </div>
                <div class="col-md-2">
                    <x-form.selectinput name="status" :options="$statuses" label="Status" />
                </div>
                <div class="col-md-2">
                    <x-form.selectinput name="featured" :options="$featured_statuses" label="Featured" />
                </div>
                <div class="col-md-2">
                    <x-form.selectinput name="perPage" :options="$perPages"  label="Per Page"/>
                </div>
                <div class="col-md-4 d-flex justify-content-center align-items-center">
                    <div class="w-100 mr-2">
                        <x-form.selectinput name="propertyType" :options="$propertyTypes" label="Property Type"  />
                    </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <button wire:click="resetFilter" style="width: 7rem;" class="btn btn-primary">Clear Filter</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="card">
        <div class="card-header">
            <h5>{{$status ? 'Active' : 'Inactive'}} Hotels</h5>
            <small>Below are the list of hotels.</small>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    @if(auth()->guard('admin')->user()->hasPermissionTo('hotel management create'))
                        <div class="float-right">
                            <a href="/hotel/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Hotel</a>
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
                                                    $field = explode('.', $column['field']);
                                                    $value = $item;
                                                    foreach ($field as $key) {
                                                        $value = $value->$key ?? null;
                                                    }
                                                @endphp
                                                @if(isset($column['type']) && $column['type'] === 'datetime')
                                                    <td style="vertical-align: top"
                                                        class="align-top ">{{ \Carbon\Carbon::parse($item[$column['field']])->format('M d, Y   h:i A') }}</td>
                                                @elseif(isset($column['type']) && $column['type'] === 'chips')
                                                    <td>
                                                        @if(isset($column['color']))
                                                            <div>
                                                                @if($column['color']['success'] === $value)
                                                                    <span class="text-uppercase badge badge-success">{{$value}}</span>
                                                                @else
                                                                    <span class="text-uppercase badge badge-danger">{{$value}}</span>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <span class="text-uppercase badge badge-primary">{{$value}}</span>
                                                        @endif

                                                    </td>
                                                @else
                                                    <td>{{$value}}</td>
                                                @endif
                                            @endforeach
                                            <td class="py-2">

                                                <div class="btn-group" role="group">
                                                    <a href="/hotel/ratePlan/{{ Crypt::encryptString($item['id']) }}"
                                                       type="button" class="mr-2"><i class="fa fa-home text-info font-16"></i></a>
                                                </div>

                                                @if(auth()->guard('admin')->user()->hasPermissionTo('hotel management update'))
                                                <div class="btn-group" role="group">
                                                    <a href="/hotel/view/{{ Crypt::encryptString($item['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                </div>
                                                @endif
                                                @if(auth()->guard('admin')->user()->hasPermissionTo('hotel management update status'))
                                                    @if ($item['status'] == 1)
                                                        <div class="btn-group" role="group">
                                                            <form action="/hotel/deactivate/{{ Crypt::encryptString($item['id']) }}" method="GET" class="mr-2">
                                                                @csrf
                                                                <button type="submit" class="btn btn-link p-0"><i class="fas fa-ban text-warning font-16" title="Deactivate"></i></button>
                                                            </form>
                                                        </div>
                                                    @else
                                                        <div class="btn-group" role="group">
                                                            <form action="/hotel/activate/{{ Crypt::encryptString($item['id']) }}" method="GET" class="mr-2">
                                                                @csrf
                                                                <button type="submit" class="btn btn-link p-0"><i class="fas fa-check text-success font-16" title="Activate"></i></button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                    @if ($item['isFeatured'] == '1')
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#removeFeature{{ $item['id'] }}" type="button" class="mr-2"><i class="fas fa-times text-danger font-16" title="Remove from Featured"></i></a>
                                                        </div>
                                                    @else
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#addFeature{{ $item['id'] }}" type="button" class="mr-2"><i class="fas fa-thumbtack text-default font-16" title="Feature"></i></a>
                                                        </div>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                        {{-- @include('modals.activate', [
                                            'id' => $item['id'],
                                            'name' => $item['hotelName'],
                                            'type' => 'Hotel',
                                            'action' =>
                                            '/hotel/activate/' . Crypt::encryptString($item['id']),
                                        ])

                                        @include('modals.deactivate', [
                                            'id' => $item['id'],
                                            'name' => $item['hotelName'],
                                            'type' => 'Hotels',
                                            'action' =>
                                            '/hotel/deactivate/' . Crypt::encryptString($item['id']),
                                        ]) --}}

                                        @include('modals.remove', [
                                            'id' => $item['id'],
                                            'name' => $item['hotelName'],
                                            'type' => 'Hotel',
                                            'action' =>
                                            '/hotel/removeFeature/' . Crypt::encryptString($item['id']),
                                        ])

                                        @include('modals.add', [
                                            'id' => $item['id'],
                                            'name' => $item['hotelName'],
                                            'type' => 'Hotels',
                                            'action' =>
                                            '/hotel/addFeature/' . Crypt::encryptString($item['id']),
                                        ])

                                        @include('modals.deactivateMany', [
                                            'type' => 'Hotels',
                                        ])

                                        @include('modals.featureHotels', [
                                            'type' => 'Hotels',
                                        ])

                                        @include('modals.delete', [
                                            'id' => $item['id'],
                                            'name' => $item['hotelName'],
                                            'type' => 'Hotel',
                                            'action' =>
                                            '/hotel/delete/' . Crypt::encryptString($item['id']),
                                        ])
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

        </div>
    </div>

</div>
