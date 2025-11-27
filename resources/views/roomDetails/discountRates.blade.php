<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>List of {{ $hotel['hotelName'] }} Discount Rate Plans</h5>
                <small>Below are the list of discount rate plans in {{ $hotel['hotelName'] }}.</small>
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
                        
                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelCreate == 1)
                <div class="float-right">
                    <a href="/hotel/discount/create/{{ Crypt::encryptString($hotel['id'])}}" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Discount Rate Plan</a>
                </div>
                @endif
                <div class="table-responsive dash-social">
                    <table id="hotelTable" class="table table-bordered" style="width: 100%">
                        <thead class="thead-light">
                            <tr>
                                <th >ID</th>
                                <th >Name</th>
                                <th >Rate (%)</th>
                                <th >Valid From</th>
                                <th >Valid Until</th>
                                <th >Status</th>
                                <th >Created At</th>
                                <th width="10%" >Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($discountRates['discountRates'] as $discount)
                                <tr>
                                    <td>{{ $discount['id'] }}</td>
                                    <td>{{ $discount['discountName'] }}</td>
                                    <td>{{ $discount['rate'] }} %</td>
                                    <td>{{ date('F j, Y', strtotime($discount['validFrom'])) }}</td>
                                    <td>{{ date('F j, Y', strtotime($discount['validUntil'])) }}</td>

                                    <td>
                                        @if ($discount['status'] == 1)
                                            <span style="color: green">Active</span>
                                        @else
                                            <span style="color: red">Deactivated</span>
                                        @endif
                                    </td>
                                    <td>{{ date('F j, Y g:i a ', strtotime($discount['created_at'])) }}</td>
                                    <td>
                                        @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                                            <div class="btn-group" role="group">
                                                <a href="/hotel/discount/view/{{ Crypt::encryptString($discount['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                            </div>
                                            @if ($discount['status'] == '1')
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#deactivateModal{{ $discount['id'] }}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate"></i></a>
                                                </div>
                                            @else
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#activateModal{{ $discount['id'] }}" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                </div>
                                            @endif
                                        @endif
                                        
                                        @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelDelete == 1)
                                        <div class="btn-group" role="group">
                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $discount['id'] }}" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                        </div>
                                        @endif
                                    </td>
                                </tr><!--end tr-->
                                @include('modals.activate', [
                                    'id' => $discount['id'],
                                    'name' => $discount['discountName'],
                                    'type' => 'Discount Rate Plan',
                                    'action' => '/hotel/discount/activate/' . Crypt::encryptString($discount['id']),
                                ])

                                @include('modals.deactivate', [
                                    'id' => $discount['id'],
                                    'name' => $discount['discountName'],
                                    'type' => 'Discount Rate Plan',
                                    'action' => '/hotel/discount/deactivate/' . Crypt::encryptString($discount['id']),
                                ])

                                @include('modals.deactivateMany', [
                                    'type' => 'Discount Rate Plan',
                                ])

                                @include('modals.delete', [
                                    'id' => $discount['id'],
                                    'name' => $discount['discountName'],
                                    'type' => 'Discount Rate Plan',
                                    'action' => '/hotel/discount/delete/' . Crypt::encryptString($discount['id']),
                                ])
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!--end col-->
</div><!--end row-->