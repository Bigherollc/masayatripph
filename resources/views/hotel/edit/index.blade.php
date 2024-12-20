@extends('layout')

@section('title', 'Edit Hotel')

@section('customPageCSS')
    @trixassets
    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    {{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    {{-- Selectize Email Tags Plugin --}}
    <link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        th {
            vertical-align: middle !important;
            white-space: nowrap !important;
        }

        .dt-button {
            color: #fff;
            background-color: #506ee4;
            border-color: #506ee4;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
            display: inline-block;
            padding: 0.375rem 0.75rem;
            font-size: 0.845rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        button {
            border: none;
            background-color: transparent;
        }
        /* The container */
        .container {
            display: block;
            position: relative;
            padding-left: 35px;
            margin-bottom: 12px;
            cursor: pointer;
            font-size: 22px;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* Hide the browser's default checkbox */
        .container input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        /* Create a custom checkbox */
        .checkmark {
            position: absolute;
            top: 0;
            left: 0;
            height: 25px;
            width: 25px;
            background-color: #C7DCA7;
        }

        /* On mouse-over, add a grey background color */
        .container:hover input ~ .checkmark {
            background-color: #FEDCDC;
        }

        .container:hover input:disabled ~ .checkmark {
            background-color: lightgray;
        }

        .container:hover input:checked ~ .checkmark {
            background-color: #C7DCA7;
        }

        /* When the checkbox is checked, add a blue background */
        .container input:checked ~ .checkmark {
            background-color: #FEB2B4;
        }

        .container .close-out-readonly ~ .checkmark {
            background-color: lightgray !important;
        }

        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }

        /* Show the checkmark when checked */
        .container input:checked ~ .checkmark:after {
            display: block;
            content: "";
            width: 0.65em;
            height: 0.65em;
            transform: scale(0);
            transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em var(--form-control-color);
        }

        /* Style the checkmark/indicator */
        .container .checkmark:after {
            left: 9px;
            top: 5px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 3px 3px 0;
            -webkit-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            transform: rotate(45deg);
        }
        .square {
            height: 20px;
            width: 20px;
            background-color: lightgray;
            text-indent: 20px;
        }

        .square2 {
        height: 20px;
        width: 20px;
        background-color: #C7DCA7;
        text-indent: 20px;
        }
        .square3 {
        height: 20px;
        width: 20px;
        background-color: #FEB2B4;
        text-indent: 20px;
        }

        div>.required::after
        {
            content: '*';
            color: red
        }
    </style>

@endsection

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">{{ $hotel['hotelName'] }}</a></li>
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Edit</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title current-tab">Edit Hotel</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>
                <div class="row mb-2">
                    @if (Auth::user()->isSuperAdmin())
                    <div class="col-12">
                        <div class="mb-0 float-left">
                            <a href="/hotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back to Hotels</span></a>
                        </div>
                        <div class="mb-0 float-right">
                            <button type="button" id="submit" class="btn btn-success m-1"> <span> Submit </span> <i class="fa fa-arrow-right"></i></button>
                        </div>
                    </div>
                    @else
                    <div class="col-12">
                        <div class="mb-0 float-left">
                            <a href="/myHotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back to Hotel</span></a>
                        </div>
                        <div class="mb-0 float-right">
                            <button type="button" id="submit" class="btn btn-success m-1"> <span> Submit </span> <i class="fa fa-arrow-right"></i></button>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-general-tab" data-bs-toggle="pill" data-bs-target="#pills-general" type="button" role="tab" aria-controls="pills-general" aria-selected="true">General</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-demographic-tab" data-bs-toggle="pill" data-bs-target="#pills-demographic" type="button" role="tab" aria-controls="pills-demographic" aria-selected="false">Demographic</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-affiliation-tab" data-bs-toggle="pill" data-bs-target="#pills-affiliation" type="button" role="tab" aria-controls="pills-affiliation" aria-selected="false">Affiliation</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Property Contact</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-policies-tab" data-bs-toggle="pill" data-bs-target="#pills-policies" type="button" role="tab" aria-controls="pills-policies" aria-selected="false">Policies</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-facilities-tab" data-bs-toggle="pill" data-bs-target="#pills-facilities" type="button" role="tab" aria-controls="pills-facilities" aria-selected="false">Facilities</button>
                            </li>
                          </ul>
                          
                            <form autocomplete="off" action="/hotel/update/{{ $hotel['id'] }}" method="POST" enctype="multipart/form-data" id="editHotel">
                            <input type="hidden" name="noOfContacts" id="noOfContacts" value="{{ count($hotel['contact_person']) }}">
                            @csrf
                                <div class="tab-content" id="pills-tabContent">
                                    {{-- RESPONSE MESSAGE STARTS HERE --}}
                                    @if(session('response')!== NULL )
                                        @if(session('response')['message']!="Error")
                                            <div class="alert alert-success mb-5" role="alert">
                                                <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message'] }}
                                            </div>
                                        @else
                                            <div class="alert alert-danger" role="alert">
                                                <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                                <span>Please check each tab for error messages.</span>
                                                <ul>
                                                    @php
                                                        $general = false;
                                                        $demographic = false;
                                                        $affiliation = false;
                                                        $contact = false;
                                                        $policy = false;
                                                        $facility = false;
                                                    @endphp
                                                    @foreach (session('response')['errors'] as $error)
                                                        @if(!$contact && (strpos($error[0], 'Member Email') > 0 || strpos($error[0], 'contact') > 0))
                                                                @php $contact = true; @endphp
                                                                <li>Property Contact Tab</li>
                                                        @elseif (!$general && (strpos($error[0], 'email') > 0 || strpos($error[0], 'hotel name') > 0 || strpos($error[0], 'contact number') > 0 || 
                                                                strpos($error[0], 'description') > 0 || strpos($error[0], 'images') > 0 || strpos($error[0], 'primary') > 0 || strpos($error[0], 'minimumRate') > 0))
                                                                @php $general = true; @endphp
                                                                <li>General Tab</li>
                                                        @elseif(!$demographic && (strpos($error[0], 'address') > 0 || strpos($error[0], 'city') > 0 || strpos($error[0], 'country') > 0))
                                                                @php $demographic = true; @endphp
                                                                <li>Demographic Tab</li>
                                                        @elseif(!$affiliation && (strpos($error[0], 'star rating') > 0 || strpos($error[0], 'contract expiration') > 0 || strpos($error[0], 'contract') > 0))
                                                                @php $affiliation = true; @endphp
                                                                <li>Affiliation Tab</li>
                                                        @elseif(!$policy && (strpos($error[0], 'days to cancel') > 0 || strpos($error[0], 'days to cancel') > 0 || strpos($error[0], 'cancellation') > 0 || strpos($error[0], 'refund') > 0
                                                                || strpos($error[0], 'policy') > 0 || strpos($error[0], 'terms and conditions') > 0))
                                                                @php $policy = true; @endphp
                                                                <li>Policy Tab</li>
                                                        @elseif(!$facility && (strpos($error[0], 'check') > 0))
                                                                @php $facillity = true; @endphp
                                                                <li>Facilities Tab</li>
                                                        @endif
                                                    @endforeach
                                                    
                                                    {{-- @php
                                                    print_r(session('response'))
                                                @endphp --}}
                                                    <li>For security reasons, if you uploaded new hotel images we would like to ask you to re-upload hotel images and contract in general tab and affiliation tab. Otherwise, kindly disregard this message.</li>
                                                </ul>    
                                            </div>
                                        @endif
                                    @endif
                                    {{-- ENDS HERE --}}
                                    <div class="tab-pane fade" id="pills-general" role="tabpanel" aria-labelledby="pills-general-tab">
                                        @include('hotel.edit.general')
                                    </div>
                                    <div class="tab-pane fade" id="pills-demographic" role="tabpanel" aria-labelledby="pills-demographic-tab">
                                        @include('hotel.edit.demographic')
                                    </div>
                                    <div class="tab-pane fade" id="pills-affiliation" role="tabpanel" aria-labelledby="pills-affiliation-tab">
                                        @include('hotel.edit.affiliation')
                                    </div>
                                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                        @include('hotel.edit.contact')
                                    </div>
                                    <div class="tab-pane fade" id="pills-facilities" role="tabpanel" aria-labelledby="pills-facilities-tab">
                                        @include('hotel.edit.facilities')
                                    </div>
                                    <div class="tab-pane fade" id="pills-policies" role="tabpanel" aria-labelledby="pills-policies-tab">
                                        @include('hotel.edit.policy')
                                    </div>
                                </div>
                          </form>
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Required datatable js --}}

    
    {{-- <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script> --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script src={{ asset('plugins/datatables/jquery.dataTables.min.js') }}></script>
    <script src={{ asset('plugins/datatables/dataTables.select.min.js') }}></script>

    <script src={{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}></script>
    <script src={{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}></script>
    <script src={{ asset('plugins/datatables/buttons.print.min.js') }}></script>
    <script src={{ asset('plugins/datatables/buttons.html5.min.js') }}></script>
    <script src={{ asset('plugins/datatables/dataTables.buttons.min.js') }}></script>
    <script src={{ asset('plugins/datatables/buttons.colVis.min.js') }}></script>
    <script src={{ asset('plugins/datatables/jszip.min.js') }}></script>

    {{-- Responsive Datatable --}}
    <script src={{ asset('plugins/datatables/responsive.bootstrap4.min.js') }}></script>

    {{-- Selectize Email Tags Plugin --}}
    <script src={{ asset('plugins/selectize/js/standalone/selectize.min.js') }}></script>

    <script>
        $('#pills-affiliation-tab, #demographicNext, #contactBack').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-affiliation-tab, #pills-affiliation').addClass('show active')
            $('#pills-demographic-tab, #pills-demographic, #pills-facilities-tab, #pills-facilities, #pills-close-tab, #pills-close, #pills-general-tab, #pills-general, #pills-contact-tab, #pills-contact, #pills-policies-tab, #pills-policies').removeClass('active')
            $('.current-tab').html('Affiliation')
        })

        
        $('#pills-demographic-tab, #generalNext, #affiliationBack').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-demographic-tab, #pills-demographic').addClass('show active')
            $('#pills-affiliation-tab, #pills-affiliation, #pills-facilities-tab, #pills-facilities, #pills-general-tab, #pills-general, #pills-contact-tab, #pills-contact, #pills-policies-tab, #pills-policies').removeClass('active')
            $('.current-tab').html('Demographic Information')
        })

        
        $('#pills-facilities-tab, #policyNext').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-facilities-tab, #pills-facilities').addClass('show active')
            $('#pills-demographic-tab, #pills-demographic, #pills-affiliation-tab, #pills-affiliation, #pills-general-tab, #pills-general, #pills-contact-tab, #pills-contact, #pills-policies-tab, #pills-policies').removeClass('active')
            $('.current-tab').html('Hotel Facilities')
        })

        $('#pills-general-tab, #demographicBack').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-general-tab, #pills-general').addClass('show active')
            $('#pills-demographic-tab, #pills-demographic, #pills-facilities-tab, #pills-facilities, #pills-affiliation-tab, #pills-affiliation, #pills-contact-tab, #pills-contact, #pills-policies-tab, #pills-policies').removeClass('active')
            $('.current-tab').html('General Information')
        })
        $('#pills-contact-tab, #affiliationNext, #policyBack').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-contact-tab, #pills-contact').addClass('show active')
            $('#pills-demographic-tab, #pills-demographic, #pills-facilities-tab, #pills-facilities, #pills-affiliation-tab, #pills-affiliation, #pills-general-tab, #pills-general, #pills-policies-tab, #pills-policies').removeClass('active')
            $('.current-tab').html('Property Contact')
        })

        $('#pills-policies-tab, #contactNext, #facilitiesBack').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-policies-tab, #pills-policies').addClass('show active')
            $('#pills-demographic-tab, #pills-demographic, #pills-facilities-tab, #pills-facilities, #pills-affiliation-tab, #pills-affiliation, #pills-general-tab, #pills-general, #pills-contact-tab, #pills-contact').removeClass('active')
            $('.current-tab').html('Legal and Policies')
        })
    </script>

    <script>
        $(document).ready(function(){
            var activeTab = localStorage.getItem('activeTab');
            if(activeTab == '#pills-general' || activeTab == '#pills-demographic' || activeTab == '#pills-affiliation' || activeTab == '#pills-facilities' || activeTab == '#pills-contact' || activeTab == '#pills-policies' ){
                $('#pills-demographic-tab, #pills-demographic, #pills-facilities-tab, #pills-facilities, #pills-affiliation-tab, #pills-affiliation, #pills-general-tab, #pills-general, #pills-contact-tab, #pills-contact, #pills-policies-tab, #pills-policies').removeClass('active')
                var temp = activeTab.split('#pills-')
                $('#pills-tab button[data-bs-target="' + activeTab + '"]').tab('show');
                $("#pills-"+temp[1]+"-tab, #pills-"+temp[1]+"").addClass('show active')
                var text = '';
                if(temp[1]=='demographic'){ text = 'Demographic Information'; }
                else if(temp[1]=='general'){ text ='General Information'; }
                else if(temp[1]=='affiliation'){ text ='Affiliation'; }
                else if(temp[1]=='facilities'){ text ='Hotel Facilities'; }
                else if(temp[1]=='contact'){ text ='Property Contact'; }
                else if(temp[1]=='policies'){ text ='Legal and Policies'; }
                
                $('.current-tab').html(text)
            }
            else
            {
                $('#pills-tab button[data-bs-target="#pills-general"]').tab('show');
                $("#pills-general-tab, #pills-general").addClass('show active')
                $('.current-tab').html('General Information')
            }

            document.getElementsByTagName('trix-editor')[0].value = "<?php echo !empty($hotel['cancellation']) ? $hotel['cancellation'][0]['policy'] : '' ?>"
            document.getElementsByTagName('trix-editor')[1].value = "<?php echo !empty($hotel['terms_and_conditions']) ? $hotel['terms_and_conditions'][0]['termsAndConditions'] : '' ?>"
        });

    var ctr = {{ count($hotel['contact_person']) }};
    var str = ''; 
    var userTypes = document.getElementById('userType0')
    for(var i=0; i<userTypes.options.length; i++)
    {
            str += '<option value="'+userTypes.options[i].value+'">'+userTypes.options[i].text+'</option>'
    }
    $('#add').on('click', function(){
        $('#cardContactPerson').append(`
            <div class="card card-contact-`+ctr+`" id="newCard">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="userType`+ ctr +`" class="form-label required">User Type</label>
                                <select class="form-control required-field" name="userType`+ ctr +`" id="userType`+ ctr +`">
                                    `+str+`
                                </select>
                            </div>
                            <div class="col-6">
                                <label for="designation`+ctr+`" class="form-label required">Designation / Position</label>
                                <input type="text" name="designation`+ctr+`" class="form-control required-field" id="designation`+ctr+`" value="{{ old('designation`+ctr+`') }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="firstName`+ ctr +`" class="form-label required">First Name</label>
                                <input type="text" name="firstName`+ ctr +`" class="form-control required-field" id="firstName`+ ctr +`" value="{{ old('firstName`+ ctr +`') }}" required>
                            </div>

                            <div class="col-6">
                                <label for="lastName`+ ctr +`" class="form-label required">Last Name</label>
                                <input type="text" name="lastName`+ ctr +`" class="form-control required-field" id="lastName`+ ctr +`" value="{{ old('lastName`+ ctr +`') }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="contactNumber`+ ctr +`" class="form-label required">Contact No.</label>
                                <input type="text" name="contactNumber`+ ctr +`" class="form-control required-field" id="contactNumber`+ ctr +`" value="{{ old('contactNumber`+ ctr +`') }}" required>
                            </div>
                            
                            <div class="col-6">
                                <label for="email`+ ctr +`" class="form-label required">Email</label>
                                <input type="email" name="email`+ ctr +`" class="form-control required-field" id="email`+ ctr +`" value="{{ old('email`+ ctr +`') }}" required>
                            </div>    
                        </div>
                        <div class="float-right">
                            <a href="#" class="btn btn-danger px-4 mt-0 mb-3" id="add" onclick="deleteContact(`+ctr+`)"><i class="fa fa-trash mr-2"></i>Delete</a>
                        </div>
                    </div>
                </div>
        `)
        ctr++;
        $('#noOfContacts').val(ctr)
    });

    function deleteContact(id)
    {
        if($('#contactPersonId'+id).val() >= 1)
        {
            $.ajax({
                type: 'GET',
                url: '/hotel/contactPerson/delete',
                data: {
                    id: $('#contactPersonId'+id).val()
                },
                success: function(data) {
                    $('.card-contact-'+id).remove()
                    console.log(data);
                }
                });
        }
        else
        {
            $('.card-contact-'+id).remove()
        }
    }
</script>
<script>
    function showPreview(event){
        $('.newElement').remove();
        var count = parseInt("<?php echo count($hotel['hotel_image']); ?>")
        var noOfImages = event.target.files.length;
        var total = count + noOfImages
            for(i=count; i<total ; i++) {
            
            $('#tablePreviews').append(`
                <tr class="form-input col-md-4 newElement" id="row`+i+`">
                    <td class="text-center">
                        <input type="radio" value="`+i+`" name="primaryImage" class="primary-image required-field">
                    </td>
                    <td>
                        <div class="preview">
                            <img id="imagePreview`+i+`" style="width:25%; height: 25%">
                        </div>   
                    </td>
                    <td class="action">
                        <a href="#newImages" class="btn btn-danger" id="deleteImage`+i+`" onclick="deleteNewRow(`+i+`)"><i class="fa fa-trash"></i> Delete</a>
                    </td>
                </tr>
                <input type="hidden" name="toDelete[]" id="toDelete`+i+`" class="newElement" value="0">
            `)
            $('#note').html("Tick radio button if you want to set an image as primary image.")
            var preview = document.getElementById("imagePreview"+i);
            preview.style.display = "none";
            }
            for(i=0; i<event.target.files.length ; i++) {
                var idCtr = count+i;
                var src = URL.createObjectURL(event.target.files[i]);
                var preview = document.getElementById("imagePreview"+idCtr);
                preview.src = src;
                preview.style.display = "block";
            }
    }

    function showContractPreview(event){
        var src = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("contractPreview");
        preview.src = src;
    }

    function deleteRow(index, id)
    {
        $.ajax({
            type: 'GET',
            url: '/hotel/image/delete/'+id,
            data: {
                imagePath: $('#imagePath'+index).val()
            },
            success: function(data) {
                $('#row'+index).remove()
                console.log(data)
            }
        });
    }

    function deleteNewRow(index)
    {
        $('#row'+index).remove()
        $('#toDelete'+index).val(1)
    }
</script>

<script>
    // $('.hotelFacility').on('click', function()
    // {
    //     var id = $(this).val()
    //     var ctr = 0;
    //     var check = document.getElementById('hotelFacility'+id).checked
    //     if(!check)
    //     {
    //         document.getElementById('isHighlight'+id).checked = false
    //     }
    //     $('#isHighlight'+id).attr('disabled', !check)
    // })
    $('.facilities').on('click', function(){
        console.log("here")
        var id = $(this).val()
        var ctr = 0;
        var check = document.getElementById('hotelFacility'+id).checked
        var highlights = $('.highlight').length
        if(check)
        {
            if(highlights < 3)
            {
                $(this).addClass('highlight')
                document.getElementById('checkmark'+id).style.color = 'white'
                document.getElementById('checkmark'+id).style.backgroundColor = '#4a31ee'
                $('#isHighlight'+id).attr('checked', true)
            }
            else
            {
                $('#isHighlight'+id).attr('checked', false)
                document.getElementById('checkmark'+id).style.color = 'white'
                document.getElementById('checkmark'+id).style.backgroundColor = '#2ddab5'
            }
        }
        else
        {
            $('#isHighlight'+id).attr('checked', false)
            document.getElementById('checkmark'+id).style.backgroundColor = '#f5f6f5'
            document.getElementById('checkmark'+id).style.color = '#696969'
            $(this).removeClass('highlight')
        }
    })

    $('.cancellation').on('click', function(){
        var val = $(this).val()
        if(val == 1)
        {
            $('#cancellationFee').attr('readonly', false)
        }
        else
        {
            $('#cancellationFee').attr('readonly', true)
            $('#cancellationFee').val(0)
        }
    })

    $('.refundable').on('click', function(){
        var val = $(this).val()
        if(val == 1)
        {
            $('#refund').attr('readonly', false)
        }
        else
        {
            $('#refund').attr('readonly', true)
            $('#refund').val(0)
        }
    })

    $('.required-field, .form-control, .isHighlight, .facilities').on('change', function(){
        var required = document.getElementsByClassName('required-field')
        $('#submit').attr('disabled', false)
        $('#facilitiesNext').attr('disabled', false)
        for(var x=0; x<required.length; x++)
        {
            if(required[x].value == '')
            {
                $('#submit').attr('disabled', true)
                $('#facilitiesNext').attr('disabled', true)
            }
        }
    })

    $('#submit, #facilitiesNext').on('click', function(e){
        var primary = document.getElementsByClassName('primary-image')
        var hasPrimary = 0;
        for (var x = 0; x < primary.length; x++) {
            if (primary[x].checked) {
                hasPrimary = 1
            }
        }

        if(primary.length == 0){
            e.preventDefault()
            alert('Please upload at least 1 image')
        }
        else if(hasPrimary == 0){
            e.preventDefault()
            alert('Select one primary image')
        }
        else{
            document.getElementById('editHotel').submit()
        }
    })
</script>
@endsection
