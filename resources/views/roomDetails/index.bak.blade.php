@extends('layout')

@section('title', 'Hotel - Room')

@section('customPageCSS')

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

        .header-roomType, .data-roomType{
            left: 0px;
            position:sticky;
            z-index: 50;
        }
        .data-roomType{
            background-color: white;
        }
        .header-roomType {
            background-color: #eaf0f7;
        }
        .rates{
            width: 100px;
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
                                    <li class="breadcrumb-item"><a href="/hotel"></a>{{ $hotel['hotelName'] }}</li>
                                    <li class="breadcrumb-item active current-tab">Room Rates</li>
                                </ol>
                            </div>
                            <h4 class="page-title current-tab">Room Rates</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            {{-- <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-discount-tab" data-bs-toggle="pill" data-bs-target="#pills-discount" type="button" role="tab" aria-controls="pills-discount" aria-selected="true">Discount Rate Plans</button>
                            </li> --}}
                            {{-- <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-roomType-tab" data-bs-toggle="pill" data-bs-target="#pills-roomType" type="button" role="tab" aria-controls="pills-roomType" aria-selected="false">Room Type</button>
                            </li> --}}
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active show" id="pills-rates-tab" data-bs-toggle="pill" data-bs-target="#pills-rates" type="button" role="tab" aria-controls="pills-rates" aria-selected="false">Room Rates</button>
                            </li>
                            @if (Auth::user()->isSuperAdmin())
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-masaya-tab" data-bs-toggle="pill" data-bs-target="#pills-masaya" type="button" role="tab" aria-controls="pills-masaya" aria-selected="false">Masaya Points</button>
                            </li>
                            @endif
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-availability-tab" data-bs-toggle="pill" data-bs-target="#pills-availability" type="button" role="tab" aria-controls="pills-availability" aria-selected="false">Room Availability</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-close-tab" data-bs-toggle="pill" data-bs-target="#pills-close" type="button" role="tab" aria-controls="pills-close" aria-selected="false">Closed Out</button>
                            </li>
                          </ul>
                          <div class="tab-content" id="pills-tabContent">
                                {{-- <div class="tab-pane fade" id="pills-discount" role="tabpanel" aria-labelledby="pills-discount-tab">
                                    @include('roomDetails.discountRates')
                                </div> --}}
                                {{-- <div class="tab-pane fade" id="pills-roomType" role="tabpanel" aria-labelledby="pills-roomType-tab">
                                    @include('roomDetails.roomType')
                                </div> --}}
                                <div class="tab-pane fade show active" id="pills-rates" role="tabpanel" aria-labelledby="pills-rates-tab">
                                    @include('roomDetails.rates')
                                </div>
                                <div class="tab-pane fade" id="pills-masaya" role="tabpanel" aria-labelledby="pills-masaya-tab">
                                    @include('roomDetails.masaya')
                                </div>
                                <div class="tab-pane fade" id="pills-availability" role="tabpanel" aria-labelledby="pills-availability-tab">
                                    @include('roomDetails.availability')
                                </div>
                                <div class="tab-pane fade" id="pills-close" role="tabpanel" aria-labelledby="pills-close-tab">
                                    @include('roomDetails.closedOut')
                                </div>
                            </div>
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Required datatable js --}}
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

    {{-- Datatable Script --}}
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });

            var table = $('#hotelTable, #availabilityTable, #ratesTable, #masayaTable, #closeOutTable').DataTable({
                dom: 'Brtip',
                buttons: ['csv', 'excel', 'pdf',]

            });
        });

        $('.submitBtn').on('click', function(event) {
            event.preventDefault();

            $(this).attr('disabled', true).text('Submitting...');

            $form = $(this).val();
            // console.log($form);

            document.getElementById($form).submit();
        });
    </script>

    <script>
        $('input[name="dates"]').daterangepicker();
        // $('#dates, #masayaDates').daterangepicker();
        $('#add').on('click', function(){
            $('.rates').attr('disabled', false)
            $('#add, .view-rates').hide()
            $('#update, #cancel, .rates').show()
        })

        $('#cancel').on('click', function(){
            $('.rates').attr('disabled', true)
            $('#add, .view-rates').show()
            $('#update, #cancel , .rates').hide()
        })

        $('#editAvailability').on('click', function(){
            $('.availability').attr('disabled', false)
            $('#editAvailability, .view-availability').hide()
            $('#updateAvailability, #cancelAvailability, .availability').show()
        })

        $('#cancelAvailability').on('click', function(){
            $('.availability').attr('disabled', true)
            $('#editAvailability, .view-availability').show()
            $('#updateAvailability, #cancelAvailability, .availability').hide()
        })

        $('#editCloseOut').on('click', function(){
            $('.close-out').attr('disabled', false)
            $('#editCloseOut').hide()
            $('#updateCloseOut, #cancelCloseOut').show()
        })

        $('#cancelCloseOut').on('click', function(){
            $('.close-out').attr('disabled', true)
            $('#editCloseOut').show()
            $('#updateCloseOut, #cancelCloseOut').hide()
        })

        $('#editPoints').on('click', function(){
            $('.masayaPoints').attr('disabled', false)
            $('#editPoints, .view-points').hide()
            $('#updatePoints, #cancelPoints, .masayaPoints').show()
        })

        $('#cancelPoints').on('click', function(){
            $('.masayaPoints').attr('disabled', true)
            $('#editPoints, .view-points').show()
            $('#updatePoints, #cancelPoints, .masayaPoints').hide()
        })
    </script>

    {{-- COMPUTATION --}}
    <script>
        var roomTypeCount = @php echo count($roomTypes) @endphp;
        var noOfDays = @php echo $noOfDays @endphp;
        $('.computeable').on('keyup', function(){
            for(var x=0; x<roomTypeCount; x++)
            {
                var contractPrice = parseFloat($('#contractPrice'+x).val())
                var markup = parseFloat($('#markupPercentage'+x).val())
                if(contractPrice>0 && markup>0)
                {
                    var sellingPrice = contractPrice + (markup/100 * contractPrice)
                }
                else
                {
                   var sellingPrice = contractPrice
                }
                $('#sellingPrice'+x).val(sellingPrice)

                let masayaPoints = Math.round((contractPrice + (markup/100) * contractPrice )/1.2);
                $('#masayaPoints'+x).val(masayaPoints);
            }
        })

        $('.check-availability').on('click', function(){
            for(var x=0; x<roomTypeCount; x++)
            {
                var check = document.getElementById('checkAvailability'+x).checked
                $('#availability'+x).attr('disabled', !check)
                if(!check)
                {
                    $('#availability'+x).val(0)
                }
            }
        })

        $('.check-rates').on('click', function(){
            for(let x=0; x<roomTypeCount; x++)
            {
                var check = document.getElementById('checkRates'+x).checked
                $('.input-rates'+x).attr('disabled', !check)

                // $('#sellingPrice'+x).on('change',function (){
                //     let price = parseFloat(this.value) || 0;
                //     let pointValue = 1.35;
                //     let masayaPoints = (price * pointValue).toFixed();
                //     $('#masayaPoints'+x).val(masayaPoints);
                // })
                // $('#sellingPrice'+x).on('keyup',function (){
                //     let price = parseFloat(this.value) || 0;
                //     let pointValue = 1.35;
                //     let masayaPoints = (price * pointValue).toFixed();
                //     $('#masayaPoints'+x).val(masayaPoints);
                // })
            }
        })




        $('.check-points').on('click', function(){
            for(var x=0; x<roomTypeCount; x++)
            {
                var check = document.getElementById('checkPoints'+x).checked
                $('.input-points'+x).attr('disabled', !check)
            }
        })

        $('.close-out').on('click', function(){
            var id = $(this).val()
            var check = document.getElementById('status'+id).checked
            if(!check)
            {
                document.getElementById('statusValue'+id).value = 1 // available
            }
            else if(check)
            {
                document.getElementById('statusValue'+id).value = 0 // closed out
            }
            else
            {
                document.getElementById('statusValue'+id).value = 'N/A'
            }
        })
    </script>

    {{-- TABS --}}
    <script>
        $('#pills-rates-tab').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-rates-tab, #pills-rates').addClass('show active')
            $('#pills-roomType-tab, #pills-roomType, #pills-availability-tab, #pills-availability, #pills-close-tab, #pills-close, #pills-discount-tab, #pills-discount, #pills-masaya-tab, #pills-masaya').removeClass('active')
            $('.current-tab').html('Room Rates')
        })

        $('#pills-roomType-tab').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-roomType-tab, #pills-roomType').addClass('show active')
            $('#pills-rates-tab, #pills-rates, #pills-availability-tab, #pills-availability, #pills-close-tab, #pills-close, #pills-discount-tab, #pills-discount, #pills-masaya-tab, #pills-masaya').removeClass('active')
            $('.current-tab').html('Room Type')
        })

        $('#pills-availability-tab').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-availability-tab, #pills-availability').addClass('show active')
            $('#pills-roomType-tab, #pills-roomType, #pills-rates-tab, #pills-rates, #pills-close-tab, #pills-close, #pills-discount-tab, #pills-discount, #pills-masaya-tab, #pills-masaya').removeClass('active')
            $('.current-tab').html('Room Availability')
        })


        $('#pills-close-tab').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-close-tab, #pills-close').addClass('show active')
            $('#pills-roomType-tab, #pills-roomType, #pills-availability-tab, #pills-availability, #pills-rates-tab, #pills-rates, #pills-discount-tab, #pills-discount, #pills-masaya-tab, #pills-masaya').removeClass('active')
            $('.current-tab').html('Closed Out Dates')
        })

        $('#pills-discount-tab').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-discount-tab, #pills-discount').addClass('show active')
            $('#pills-roomType-tab, #pills-roomType, #pills-availability-tab, #pills-availability, #pills-rates-tab, #pills-rates, #pills-close-tab, #pills-close, #pills-masaya-tab, #pills-masaya').removeClass('active')
            $('.current-tab').html('Discount Rate Plans')
        })
        $('#pills-masaya-tab').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-masaya-tab, #pills-masaya').addClass('show active')
            $('#pills-roomType-tab, #pills-roomType, #pills-availability-tab, #pills-availability, #pills-rates-tab, #pills-rates, #pills-close-tab, #pills-close, #pills-discount-tab, #pills-discount').removeClass('active')
            $('.current-tab').html('Masaya Points')
        })
    </script>

    <script>
        $(document).ready(function(){
            calendar()
            calendarMasaya()
            calendarClosedOut()
            calendarAvailability()

            var activeTab = localStorage.getItem('activeTab');
            if(activeTab != '#pills-general' && activeTab != '#pills-amenities' && activeTab != 'undefined'){
                var temp = activeTab.split('#pills-')
                $('#pills-tab button[data-bs-target="' + activeTab + '"]').tab('show');
                $("#pills-"+temp[1]+"-tab, #pills-"+temp[1]+"").addClass('show active')
                var text = '';
                if(temp[1]=='rates'){ text ='Room Rates'; }
                else if(temp[1]=='availability'){ text ='Room Availability'; }
                else if(temp[1]=='close'){ text ='Close Out Dates'; }
                else if(temp[1]=='masaya'){ text ='Masaya Points'; }

                $('.current-tab').html(text)
            }
            else
            {
                $('#pills-tab button[data-bs-target="#pills-rates"]').tab('show');
                $("#pills-rates-tab, #pills-rates").addClass('show active')
                $('.current-tab').html('Room Rates')
            }
        });

        // RESPONSIVE DATATABLE
        function clickPrev()
        {
            var tempDate = $('#dates').val().split(' - ')

            let prevStart = new Date(tempDate[0])
            prevStart.setDate(prevStart.getDate() - 14)
            prevStart = prevStart.toLocaleDateString()

            let prevEnd = new Date(tempDate[0])
            prevEnd.setDate(prevEnd.getDate() - 1)
            prevEnd = prevEnd.toLocaleDateString()

            var dates = prevStart+' - '+prevEnd;
            $('#dates').val(dates);
            $('#dateRange').val(dates);
            $('#datesTable').val(dates);
            getData(dates)
        }

        function clickNext()
        {
            var tempDate = $('#dates').val().split(' - ')

            let prevStart = new Date(tempDate[1])
            prevStart.setDate(prevStart.getDate() + 1)
            prevStart = prevStart.toLocaleDateString()

            let prevEnd = new Date(tempDate[1])
            prevEnd.setDate(prevEnd.getDate() + 14)
            prevEnd = prevEnd.toLocaleDateString()

            var dates = prevStart+' - '+prevEnd;
            $('#dates').val(dates);
            $('#dateRange').val(dates);
            $('#datesTable').val(dates);
            getData(dates)
        }

        function getData(dates)
        {
            // setting up elements to normal
            $('.rates').attr('disabled', true)
            $('#add, .view-rates').show()
            $('#update, #cancel , .rates').hide()
            $('#ratesTable').DataTable().clear().destroy()
            $('#ratesTable').empty()
            $('.logs').remove()

            // disabling other dropdown
            $('.rates-filter').attr('disabled', true)

            var id = "<?php echo Crypt::encryptString($hotel['id']); ?>"
            $.ajax({
                type: 'GET',
                url: '/hotel/room/details/'+ id,
                data: {
                    'dates': dates,
                    'ratePlan': $('#ratePlanTable').val()
                },
                success: function(data) {
                    console.log(data)
                    let newColumns = [];
                    newColumns.push({'title': `<div class="row" style="display: inline-block" id="roomTypeHeader">
                                                    <a href="#rates" class="btn btn-default" title="Previous" id="prev" onclick="clickPrev()"><i class="fa fa-angle-left"></i></a>
                                                    <a href="#rates" class="btn btn-default" title="Date" id="btnDate"><i class="fa fa-calendar"></i></a>
                                                    <a href="#rates" class="btn btn-default" title="Next" id="next" onclick="clickNext()"><i class="fa fa-angle-right"></i></a>
                                                </div>`})
                    for(let x=0; x<data.columns.length; x++)
                    {
                        newColumns.push({"title": data.columns[x]})
                    }

                    let newData = [];
                    for(let y=0; y<data.roomTypes.length; y++)
                    {
                        newData.push(data.data[y])
                    }

                    $('#ratesTable').DataTable({
                        dom: 'Bfrti',
                        buttons: [
                            'csv', 'excel', 'pdf',
                        ],
                        columns: newColumns,
                        data: newData,
                        paging: false
                    })

                    for(let y=0; y<data.roomTypes.length; y++)
                    {
                        let child = document.getElementById('roomType'+y);
                        child.parentElement.classList.add('data-roomType')
                        child.parentElement.classList.add('text-center')
                    }

                    let child = document.getElementById('roomTypeHeader');
                    child.parentElement.classList.add('header-roomType')
                    child.parentElement.classList.add('text-center')

                    // discount rates
                    $('.discountOpt').remove()
                    var str = '';
                    if(data.discountRates.length > 0)
                    {
                        $('#discountDiv').attr('hidden', false)
                        str += '<option value="0" class="discountOpt">-- I do not wish to apply discount rates --</option>';
                        data.discountRates.forEach(element => {
                            str += '<option value="'+element['id']+'" class="discountOpt">'+element['discountName']+' - '+element['rate']+'%</option>'
                        });
                        $('#discountRateId').append(str)
                    }
                    else
                    {
                        $('#discountDiv').attr('hidden', true)
                    }

                    // rate plans
                    // $('.rates-rate-plan').remove()
                    // var str1 = '';
                    // if(data.ratePlans.length > 0)
                    // {
                    //     data.ratePlans.forEach(element => {
                    //         str1 += '<option class="rates-rate-plan" value="'+element['id']+'">'+element['planName']+'</option>'
                    //     });
                    //     $('#ratePlanTable').append(str1)
                    //     $('#ratePlan').append(str1)
                    // }
                    // else
                    // {
                    //     alert('No Rate Plans for this selected dates!')
                    // }

                    // logs
                    data.roomTypes.forEach(element => {

                        var logStr = '';
                        var id = element['id']
                        if(data.roomActionHistory!=null&&data.roomActionHistory[id]!=null)
                        {
                            logStr += `<div class="logs">
                                            <small>View Logs</small>
                                            <div class="tooltip-content border">
                                                <small>List of dates with rates:</small> <br>
                                                <ul style="text-align: start; list-style-type: disc !important" id="dates`+id+`">
                                                `;
                            // for(var x=0; x<data.roomActionHistory[id].length; x++)
                            // {
                                for(var y=0; y<data.months[id].length; y++)
                                {
                                    logStr += '<li></small>'+data.roomActionHistory[id][y]+'</small></li>'
                                }
                                // if(x < 5)
                                // {
                                //     logStr += '<small class="displayDates logs"><i>'+ data.roomActionHistory[id][x] +',</i></small>'
                                // }
                                // else
                                // {
                                //     logStr += '<small class="content logs" hidden><i>'+ data.roomActionHistory[id][x] +',</i></small>'
                                // }
                            // }
                            // logStr += '<small class="logs"><i><a href="#bulkUpdate" id="collapsibleMore" onclick="clickCollapsible()">See more...</a></i></small>'
                            // logStr += '<small class="logs"><i><a href="#bulkUpdate" id="collapsibleLess" onclick="clickCollapsible()" hidden>See less...</a></i></small>'
                            logStr += `</ul>
                                            </div>
                                        </div>`

                        $('#bulkRoomType'+id).append(logStr)
                        }
                        // $('#bulk'+id).append(logStr)
                    });
                    calendar();
                    $('.rates-filter').attr('disabled', false)
                }
            })
        }

        $('#dates, #ratePlan').on('change', function(){
            // setTimeout(submitFilter, 1000)
            var dates = $('#dates').val()
            $('#datesTable').val(dates);

            var ratePlans = document.getElementById('ratePlanTable')
            var ratePlanVal = $('#ratePlan').val()
            for(var i=0; i<ratePlans.options.length; i++)
            {
                if (ratePlans.options[i].value==ratePlanVal) {
                    ratePlans.options[i].selected = true;
                }
            }
            setTimeout(getData(dates), 1000)
        })

        // $('.dates').on('change', function(){
        //     var parent = $(this).parents()
        //    $('#'+parent[2]['id']).submit()
        // })

        $('#datesTable, #ratePlanTable').on('change', function(){
            var dates = $('#datesTable').val()
            $('#dates').val(dates);

            var ratePlans = document.getElementById('ratePlan')
            var ratePlanVal = $('#ratePlanTable').val()
            for(var i=0; i<ratePlans.options.length; i++)
            {
                if (ratePlans.options[i].value==ratePlanVal) {
                    ratePlans.options[i].selected = true;
                }
            }
            setTimeout(getData(dates), 1000)
        })

        function submitFilter()
        {
            document.getElementById('filterForm').submit()
        }

        function calendar()
        {
            var tempDate = $('#dates').val().split(' - ')
            var ogStart = tempDate[0]
            var ogEnd = tempDate[1]
            $('#btnDate').daterangepicker({
                opens: 'center',
                startDate: ogStart,
                endDate: ogEnd
            }, function(start, end, label) {
                console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
                var dates = start.format('MM/DD/YYYY')+' - '+end.format('MM/DD/YYYY');
                $('#dates').val(dates);
                $('#datesTable').val(dates);
                getData(dates)
                // document.getElementById('filterForm').submit()
            });
        }

        function clickCollapsible()
        {
            var less = $('.displayDates').attr('hidden')
            if(!less)
            {
                $('.displayDates').attr('hidden', true)
                $('#collapsibleMore').attr('hidden', true)

                $('.content').attr('hidden', false)
                $('#collapsibleLess').attr('hidden', false)

            }
            else
            {
                $('.displayDates').attr('hidden', false)
                $('#collapsibleMore').attr('hidden', false)

                $('.content').attr('hidden', true)
                $('#collapsibleLess').attr('hidden', true)
            }
        }

        // Masaya Points
        $('#masayaDates, #masayaRatePlan').on('change', function(){
            var dates = $('#masayaDates').val()
            $('#masayaDatesTable').val(dates);

            var ratePlans = document.getElementById('masayaRatePlanTable')
            var ratePlanVal = $('#masayaRatePlan').val()
            for(var i=0; i<ratePlans.options.length; i++)
            {
                if (ratePlans.options[i].value==ratePlanVal) {
                    ratePlans.options[i].selected = true;
                }
            }
            setTimeout(getMasayaData(dates), 1000)
        })

        $('#masayaDatesTable, #masayaRatePlanTable').on('change', function(){
            var dates = $('#masayaDatesTable').val()
            $('#masayaDates').val(dates);

            var ratePlans = document.getElementById('masayaRatePlan')
            var ratePlanVal = $('#masayaRatePlanTable').val()
            for(var i=0; i<ratePlans.options.length; i++)
            {
                if (ratePlans.options[i].value==ratePlanVal) {
                    ratePlans.options[i].selected = true;
                }
            }
            setTimeout(getMasayaData(dates), 1000)
        })

        // Availability
        $('#availabilityDates, #availabilityRatePlan').on('change', function(){
            var dates = $('#availabilityDates').val()
            $('#availabilityDatesTable').val(dates);

            var ratePlans = document.getElementById('availabilityRatePlanTable')
            var ratePlanVal = $('#availabilityRatePlan').val()
            for(var i=0; i<ratePlans.options.length; i++)
            {
                if (ratePlans.options[i].value==ratePlanVal) {
                    ratePlans.options[i].selected = true;
                }
            }
            setTimeout(getAvailabilityData(dates), 1000)
        })

        $('#availabilityDatesTable, #availabilityRatePlanTable').on('change', function(){
            var dates = $('#availabilityDatesTable').val()
            $('#availabilityDates').val(dates);

            var ratePlans = document.getElementById('availabilityRatePlan')
            var ratePlanVal = $('#availabilityRatePlanTable').val()
            for(var i=0; i<ratePlans.options.length; i++)
            {
                if (ratePlans.options[i].value==ratePlanVal) {
                    ratePlans.options[i].selected = true;
                }
            }
            setTimeout(getAvailabilityData(dates), 1000)
        })

        // Close Out
        $('#closeOutDates, #closeOutRatePlan').on('change', function(){
            var dates = $('#closeOutDates').val()
            setTimeout(getClosedOutData(dates), 1000)
        })

        let weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri']
        let weekends = ['Sat', 'Sun'];
        // Days
        $('#allDays').on('click', function()
        {
            $('.days ~ .checkmark-rates').css('backgroundColor', '#2ddab5');
            $('.days ~ .checkmark-rates').css('color', 'white');
            $('.days').attr('checked', true)
        })

        $('#weekdaysOnly').on('click', function()
        {
            $('.days ~ .checkmark-rates').css('backgroundColor', '#f5f6f5');
            $('.days ~ .checkmark-rates').css('color', '#696969');
            $('.days').attr('checked', false)
            $('.days').attr('disabled', true)

            weekdays.forEach(element => {
                $('#checkmark-rates'+element).css('backgroundColor', '#2ddab5');
                $('#checkmark-rates'+element).css('color', 'white');
                $('#enabledDay'+element).attr('checked', true)
                $('#enabledDay'+element).attr('disabled', false)
            });

            weekends.forEach(element => {
                $('#checkmark-rates'+element).css('backgroundColor', '#f1f5fa');
                $('#checkmark-rates'+element).css('color', '696969');
            });

        })

        $('#weekendsOnly').on('click', function()
        {
            $('.days ~ .checkmark-rates').css('backgroundColor', '#f5f6f5');
            $('.days ~ .checkmark-rates').css('color', '#696969');
            $('.days').attr('checked', false)
            $('.days').attr('disabled', true)

            weekends.forEach(element => {
                $('#checkmark-rates'+element).css('backgroundColor', '#2ddab5');
                $('#checkmark-rates'+element).css('color', 'white');
                $('#enabledDay'+element).attr('checked', true)
                $('#enabledDay'+element).attr('disabled', false)
            });

            weekdays.forEach(element => {
                $('#checkmark-rates'+element).css('backgroundColor', '#f1f5fa');
                $('#checkmark-rates'+element).css('color', '696969');
            });

        })

        $('#random').on('click', function(){
            $('.days').attr('disabled', false)
            $('.days ~ .checkmark-rates').css('backgroundColor', '#f5f6f5');
            $('.days ~ .checkmark-rates').css('color', '#696969');
            $('.days').attr('checked', false)
        })

        $('.days').on('click', function(){
            var day = $(this).val()
            var check = document.getElementById('enabledDay'+day).checked
            $('#enabledDay'+day).attr('disabled', false)
            if(check)
            {
                $('#checkmark-rates'+day).css('backgroundColor', '#2ddab5');
                $('#checkmark-rates'+day).css('color', 'white');
            }
            else
            {
                $('#checkmark-rates'+day).css('backgroundColor', '#f5f6f5');
                $('#checkmark-rates'+day).css('color', '#696969');
            }
        })
    </script>
@endsection
