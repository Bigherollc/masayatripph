<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>List of {{ $hotel['hotelName'] }} Room Types</h5>
                <small>Below are the list of rooms in  {{ $hotel['hotelName'] }}.</small>
            </div>
            <div class="card-body">

                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif
                {{-- ENDS HERE --}}

                <div class="float-right">
                    <a href="{{ route('roomType.create', ['hotelId' => Crypt::encryptString($hotel['id'])]) }}" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Room Type</a>
                </div>
                <div class="table-responsive dash-social">
                    <table id="hotelTable" class="table table-bordered" style="width: 100%; white-space: nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th rowspan="2">ID</th>
                                <th rowspan="2">Room Type</th>
                                <th rowspan="2">Bed Type</th>
                                <th rowspan="2">Description</th>
                                <th colspan="2" class="text-center">Child</th>
                                <th colspan="2" class="text-center">Adult</th>
                                <th colspan="2" class="text-center">Total</th>
                                {{-- <th rowspan="2">Amenities</th> --}}
                                <th rowspan="2" class="text-center">Status</th>
                                <th rowspan="2">Created At</th>
                                <th width="10%" rowspan="2">Actions</th>
                            </tr>
                            <tr>
                                <th class="text-center">Min</th>
                                <th class="text-center">Max</th>
                                <th class="text-center">Min</th>
                                <th class="text-center">Max</th>
                                <th class="text-center">Min</th>
                                <th class="text-center">Max</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($roomTypes as $roomType)
                                <tr>
                                    <td>{{ $roomType['id'] }}</td>
                                    <td>{{ $roomType['type'] }}</td>
                                    <td>{{ $roomType['bedConfiguration'] }}</td>
                                    <td>{{ $roomType['description'] }}</td>
                                    <td>{{ $roomType['childMin'] }}</td>
                                    <td>{{ $roomType['childMax'] }}</td>
                                    <td>{{ $roomType['adultMin'] }}</td>
                                    <td>{{ $roomType['adultMax'] }}</td>
                                    <td>{{ $roomType['minimumOccupants'] }}</td>
                                    <td>{{ $roomType['maximumOccupants'] }}</td>
                                    {{-- <td>
                                        <ul>
                                            @php $ctr=0; @endphp
                                            @foreach ($roomType['room_amenity'] as $amenity)
                                                @if ($ctr<=2)
                                                    <li>{{ $amenity['amenity']['amenity'] }}</li>
                                                @endif
                                                @php $ctr++; @endphp
                                            @endforeach
                                        </ul>
                                    </td> --}}

                                    <td>
                                        @if ($roomType['status'] == 1)
                                            <span style="color: green">Active</span>
                                        @else
                                            <span style="color: red">Deactivated</span>
                                        @endif
                                    </td>
                                    <td>{{ date('F j, Y g:i a ', strtotime($roomType['created_at'])) }}</td>
                                    <td>
                                        {{-- <div class="btn-group" role="group">
                                            <a href="/hotel/roomType/{{ Crypt::encryptString($roomType['id']) }}" type="button" class="mr-2"><i class="fas fa-eye text-info font-16"></i></a>
                                        </div> --}}
                                        {{-- <div class="btn-group" role="group">
                                            <a href="/hotel/room" type="button" class="mr-2"><i class="fas fa-eye text-info font-16"></i></a>
                                        </div> --}}
                                        <div class="btn-group" role="group">
                                            <a href="/hotel/roomType/view/{{ Crypt::encryptString($roomType['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                        </div>
                                        @if ($roomType['status'] == '1')
                                            <div class="btn-group" role="group">
                                                <a href="#" data-toggle="modal" data-target="#deactivateModal{{ $roomType['id'] }}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate"></i></a>
                                            </div>
                                        @else
                                            <div class="btn-group" role="group">
                                                <a href="#" data-toggle="modal" data-target="#activateModal{{ $roomType['id'] }}" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                            </div>
                                        @endif
                                        <div class="btn-group" role="group">
                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $roomType['id'] }}" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                        </div>
                                    </td>
                                </tr><!--end tr-->
                                @include('modals.activate', [
                                    'id' => $roomType['id'],
                                    'name' => $roomType['type'],
                                    'type' => 'Room Type',
                                    'action' => '/hotel/roomType/activate/' . Crypt::encryptString($roomType['id']),
                                ])

                                @include('modals.deactivate', [
                                    'id' => $roomType['id'],
                                    'name' => $roomType['type'],
                                    'type' => 'Room Type',
                                    'action' => '/hotel/roomType/deactivate/' . Crypt::encryptString($roomType['id']),
                                ])

                                @include('modals.deactivateMany', [
                                    'type' => 'Room Type',
                                ])

                                @include('modals.delete', [
                                    'id' => $roomType['id'],
                                    'name' => $roomType['type'],
                                    'type' => 'Room Type',
                                    'action' => '/hotel/roomType/delete/' . Crypt::encryptString($roomType['id']),
                                ])
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!--end col-->
</div><!--end row-->