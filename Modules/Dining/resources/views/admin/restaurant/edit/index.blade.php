@extends('layout')

@section('title', 'Restaurant - Create')

@section('content')

<div class="page-wrapper">
    <div class="page-content-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Restaurant Management</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title current-tab">Create Hotel</h4>
                    </div>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-12">
                    <div class="mb-0 float-left">
                        <a href="{{ route('restaurant.index') }}" class="btn btn-primary m-1">
                            <i class="fa fa-arrow-left"></i>
                            <span> Back to Restaurants list</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">

                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-general-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-general" type="button" role="tab" aria-controls="pills-general"
                                aria-selected="true">General</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-demographic-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-demographic" type="button" role="tab"
                                aria-controls="pills-demographic" aria-selected="false">Demographic</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact"
                                aria-selected="false">Contact</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-contract-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-contract" type="button" role="tab" aria-controls="pills-contract"
                                aria-selected="false">Contract</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-schedule-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-schedule" type="button" role="tab" aria-controls="pills-schedule"
                                aria-selected="false">Schedule</button>
                        </li>
                    </ul>

                    <form id="restaurantForm" autocomplete="off" action="{{ route('restaurant.update', $restaurant->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="tab-content" id="pills-tabContent">
                            {{-- RESPONSE MESSAGE STARTS HERE --}}
                            @if(session('response'))
                                @if(session('response')['message'] != "Error")
                                    <div class="alert alert-success mb-5" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon"></i> {{ session('response')['message'] }}
                                    </div>
                                @else
                                    <div class="alert alert-danger" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon"></i> 
                                        <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                        <span>Please check each tab for error messages.</span>
                                        <ul>
                                            @php
                                                $tabs = ['general' => false, 'demographic' => false, 'contacts' => false, 'contracts' => false];
                                            @endphp
                                            @foreach (session('response')['errors'] as $error)
                                                @if(!$tabs['general'] && (strpos($error[0], 'Member Email') !== false || strpos($error[0], 'contact') !== false))
                                                    @php $tabs['general'] = true; @endphp
                                                    <li>General Tab</li>
                                                @elseif(!$tabs['demographic'] && (strpos($error[0], 'address') !== false || strpos($error[0], 'city') !== false || strpos($error[0], 'country') !== false))
                                                    @php $tabs['demographic'] = true; @endphp
                                                    <li>Demographic Tab</li>
                                                @elseif(!$tabs['contracts'] && (strpos($error[0], 'star rating') !== false || strpos($error[0], 'contracts expiration') !== false || strpos($error[0], 'contracts') !== false))
                                                    @php $tabs['contracts'] = true; @endphp
                                                    <li>Contracts Tab</li>
                                                @elseif(!$tabs['contacts'] && (strpos($error[0], 'days to cancel') !== false || strpos($error[0], 'cancellation') !== false || strpos($error[0], 'refund') !== false || strpos($error[0], 'policy') !== false || strpos($error[0], 'terms and conditions') !== false))
                                                    @php $tabs['contacts'] = true; @endphp
                                                    <li>Contact Tab</li>
                                                @endif
                                            @endforeach
                                            <li>For security reasons, we would like to ask you to re-upload hotel images and contract in general tab and affiliation tab.</li>
                                        </ul>
                                    </div>
                                @endif
                            @endif
                            {{-- PAGE OF THE TABS --}}
                            <div class="tab-pane fade active" id="pills-general" role="tabpanel" aria-labelledby="pills-general-tab">
                                @include('dining::admin.restaurant.edit.general', ['restaurant' => $restaurant, 'franchises' => $franchises])
                            </div>
                            <div class="tab-pane fade" id="pills-demographic" role="tabpanel" aria-labelledby="pills-demographic-tab">
                                @include('dining::admin.restaurant.edit.demographic', ['restaurant' => $restaurant])
                            </div>
                            <div class="tab-pane fade" id="pills-contract" role="tabpanel" aria-labelledby="pills-contract-tab">
                                @include('dining::admin.restaurant.edit.contract', ['restaurant' => $restaurant])
                            </div>
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                @include('dining::admin.restaurant.edit.contact', ['restaurant' => $restaurant])
                            </div>
                            <div class="tab-pane fade" id="pills-schedule" role="tabpanel" aria-labelledby="pills-schedule-tab">
                                @include('dining::admin.restaurant.edit.schedule', ['restaurant' => $restaurant])
                            </div>
                        </div>

                        <button type="submit" id="submit" class="btn btn-success m-1">
                            <span> Submit </span>
                        </button>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('customPageJS')

<script>
    const tabMapping = {
        'pills-general-tab': 'General Information',
        'pills-demographic-tab': 'Demographic Information',
        'pills-contact-tab': 'Restaurant Contact',
        'pills-contract-tab': 'Restaurants Contract',
        'pills-schedule-tab': 'Schedule Information',
    };

    // Set the first tab as active on page load
    $(document).ready(function() {
        $('#pills-general-tab').addClass('active');
        $('#pills-general').addClass('show active');
        $('.current-tab').html(tabMapping['pills-general-tab']);
    });

    // Tab click event
    $.each(tabMapping, function(tabId, tabText) {
        $('#' + tabId).on('click', function(e) {
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#' + tabId + ', ' + activeTab).addClass('show active');
            $.each(tabMapping, function(otherTabId) {
                if (otherTabId !== tabId) {
                    $('#' + otherTabId + ', #pills-' + otherTabId.split('-')[1]).removeClass('show active');
                }
            });
            $('.current-tab').html(tabText);
        });
    });
</script>

@endsection