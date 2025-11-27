@extends('layout')
@section('title', 'Hotel Details')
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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                <li class="breadcrumb-item active">Hotel Details</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Hotel Details</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>{{ $hotel['hotelName'] }}</h5>
                            {{-- <small>Below are the saved hotel informa</small> --}}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                                    <div class="float-right">
                                        <a href="/hotel/view/{{ Crypt::encryptString(Auth::user()->hotelDetails()->hotelId) }}" class="btn btn-primary px-4 mt-0 mb-3"><i class="fa fa-edit"></i> Edit Hotel</a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                @if ($imagePath)
                                <div class="col-6">
                                    <img src="{{ Storage::url($imagePath) }}" alt="" style="width: 100%">
                                </div>
                                @else
                                <div class="col-6">
                                    <p>No Image</p>
                                </div>
                                @endif
                                <div class="col-6">
                                    <p>{{ $hotel['description'] }}</p>
                                </div>
                            </div>
                            
                            {{-- <div class="row mt-4">
                                <table class="table">
                                    <tr >
                                        <th colspan="2" style="background-color: #7e96f5; color:white">Demographic Information</th>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td>{{ $hotel['address'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>City</th>
                                        <td>{{ $hotel['city'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Country</th>
                                        <td>{{ $hotel['country'] }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" style="background-color: #7e96f5; color:white">Affiliation</th>
                                    </tr>
                                    <tr>
                                        <th>Star Rating</th>
                                        <td>{{ $hotel['starRating'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Contract Valid Until</th>
                                        <td>{{ date('F j, Y', strtotime($hotel['contractExpiration'])) }}</td>
                                    </tr>
                                    <tr >
                                        <th colspan="2" style="background-color: #7e96f5; color:white">Facilities</th>
                                    </tr>
                                    @foreach ($hotel['hotel_facility'] as $facility)
                                    <tr>
                                        <td colspan="2">{{ $facility['facility']['facility'] }}</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <th>Check In</th>
                                        <td>{{ date('g:i A', strtotime($hotel['checkIn'])) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Check Out</th>
                                        <td>{{ date('g:i A', strtotime($hotel['checkOut'])) }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" style="background-color: #7e96f5; color:white">Contact Information</th>
                                    </tr>
                                    <tr>
                                        <th>Contact Number</th>
                                        <td>{{ $hotel['contactNumber'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email Address</th>
                                        <td>{{ $hotel['email'] }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" style="background-color: #7e96f5; color:white">Contact People</th>
                                    </tr>
                                    @foreach ($hotel['contact_person'] as $contact)
                                    <tr>
                                        <th>
                                            <p>Name</p>
                                            <p>Contact Number</p>
                                            <p>Email</p>
                                        </th>
                                        <td>
                                            <p>{{ $contact['name'] }}</p>
                                            <p>{{ $contact['contactNumber'] }}</p>
                                            <p>{{ $contact['email'] }}</p>
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div> --}}
                            {{-- <div class="row mt-4"> --}}
                                {{-- <table class="table"> --}}
                                    <div class="row py-2">
                                        <div class="col-12 py-2" style="background-color: #7e96f5; color:white">Demographic Information</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Address</div>
                                        <div class="col-6">{{ $hotel['address'] }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">City</div>
                                        <div class="col-6">{{ $hotel['city'] }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Country</div>
                                        <div class="col-6">{{ $hotel['country'] }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-12 py-2" style="background-color: #7e96f5; color:white">Affiliation</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Star Rating</div>
                                        <div class="col-6">{{ $hotel['starRating'] }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Contract Valid Until</div>
                                        <div class="col-6">{{ date('F j, Y', strtotime($hotel['contractExpiration'])) }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div  class="col-12 py-2" style="background-color: #7e96f5; color:white">Facilities</div>
                                    </div>
                                    <div class="row py-2">
                                        @foreach ($hotel['hotel_facility'] as $facility)
                                            <div class="col-4">* {{ $facility['facility']['facility'] }}</div>
                                        @endforeach
                                    </div>
                                    {{-- {{ dd($hotel)}} --}}
                                    <div class="row py-2">
                                        <div class="col-6">Minimum Rate</div>
                                        <div class="col-6">₱ {{ number_format($hotel['minimumRate'], 2) }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Check In</div>
                                        <div class="col-6">{{ date('g:i A', strtotime($hotel['checkIn'])) }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Check Out</div>
                                        <div class="col-6">{{ date('g:i A', strtotime($hotel['checkOut'])) }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-12 py-2" style="background-color: #7e96f5; color:white">Contact Information</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Contact Number</div>
                                        <div class="col-6">{{ $hotel['contactNumber'] }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-6">Email Address</div>
                                        <div class="col-6">{{ $hotel['email'] }}</div>
                                    </div>
                                    <div class="row py-2">
                                        <div class="col-12 py-2" style="background-color: #7e96f5; color:white">Property Contact</div>
                                    </div>
                                    @foreach ($hotel['contact_person'] as $contact)
                                    <div class="row py-2">
                                        <div class="col-6">
                                            <p>Name</p>
                                            <p>Contact Number</p>
                                            <p>Email</p>
                                            <p>Designation</p>
                                        </div>
                                        <div class="col-6">
                                            <p>{{ $contact['firstName'] }} {{ $contact['lastName'] }}</p>
                                            <p>{{ $contact['contactNumber'] }}</p>
                                            <p>{{ $contact['email'] }}</p>
                                            <p>{{ $contact['designation'] }}</p>
                                        </div>
                                    </div>
                                    @endforeach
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

