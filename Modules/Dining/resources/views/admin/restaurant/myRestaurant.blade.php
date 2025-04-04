@extends('layout')
@section('title', 'Restaurant Details')
@section('content')
<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Restaurant Management</a></li>
                                <li class="breadcrumb-item active">Restaurant Details</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Restaurant Details</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>{{ $restaurant['name'] }}</h5>
                            <small>Below are the saved restaurant information</small>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->diningUpdate == 1)
                                    <div class="float-right">
                                        <a href="{{ route('restaurant.edit', $restaurant->id) }}" class="btn btn-primary px-4 mt-0 mb-3"><i class="fa fa-edit"></i> Edit Restaurant</a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                @if ($restaurant['image'])
                                <div class="col-6">
                                    <img src="{{ Storage::url($restaurant['image']) }}" alt="" style="width: 100%">
                                </div>
                                @else
                                <div class="col-6">
                                    <p>No Image</p>
                                </div>
                                @endif
                                <div class="col-6">
                                    <p>{{ $restaurant['description'] }}</p>
                                </div>
                            </div>
                        
                                <div class="row py-2">
                                    <div class="col-12 py-2" style="background-color: #7e96f5; color:white">Demographic Information</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-6">Address</div>
                                    <div class="col-6">{{ $restaurant['street_address'] ?? 'not set' }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-6">City</div>
                                    <div class="col-6">{{ $restaurant['city'] ?? 'not set' }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-6">Country</div>
                                    <div class="col-6">{{ $restaurant['country']['name'] ?? 'not set' }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-12 py-2" style="background-color: #7e96f5; color:white">Affiliation</div>
                                </div>
                    
                                <div class="row py-2">
                                    <div class="col-6">Contract Valid Until</div>
                                    <div class="col-6">{{ date('F j, Y', strtotime($restaurant['contract_expiration'])) }}</div>
                                </div>
                                <div class="row py-2">
                                    <div  class="col-12 py-2" style="background-color: #7e96f5; color:white">Contact Details</div>
                                </div>

                                <div class="row py-2">
                                    <div class="col-6">Contact Person</div>
                                    <div class="col-6">{{ $restaurant['contact_person'] ?? 'not set' }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-6">Contact Number</div>
                                    <div class="col-6">{{ $restaurant['contact_number'] ?? 'not set' }}</div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-6">Email Address</div>
                                    <div class="col-6">{{ $restaurant['email'] ?? 'not set' }}</div>
                                </div>

                                {{-- <div class="row py-2">
                                    <div class="col-12 py-2" style="background-color: #7e96f5; color:white">Property Contact</div>
                                </div>
                                @foreach ($restaurant['contact_person'] as $contact)
                                <div class="row py-2">
                                    <div class="col-6">
                                        <p>Name</p>
                                        <p>Contact Number</p>
                                        <p>Email</p>
                                        <p>Designation</p>
                                    </div>
                                    <div class="col-6">
                                        <p>{{ $restaurant['firstName'] }} {{ $restaurant['lastName'] }}</p>
                                        <p>{{ $restaurant['contactNumber'] }}</p>
                                        <p>{{ $restaurant['email'] }}</p>
                                        <p>{{ $restaurant['designation'] }}</p>
                                    </div>
                                </div>
                                @endforeach --}}
                                {{-- </table> --}}
                            {{-- </div> --}}
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->                               
            </div><!--end row--> 
        </div>
    </div>
</div>
@endsection

