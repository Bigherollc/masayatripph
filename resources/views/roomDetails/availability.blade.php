<div class="row">
    <div class="col-12">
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

            @if ($errors!=null)
                <div class="alert alert-danger" role="alert">
                    <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Errors: </span><br>
                    <ul>
                        @foreach ($errors as $error)
                            <li> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
        <form action="/hotel/room/availability/store/{{Crypt::encryptString($hotel['id'])}}" method="POST" id="availabilityForm">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h5>Select Date Range</h5>
                    {{-- <small class="mt-3">Please click filter button to view results.</small> --}}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <label for="masayaDates">Select Date</label>
                            <input type="text" name="dates" id="availabilityDates" class="form-control availability-filter" value="{{$dateRange}}">
                        </div>
                        <div class="col-6">
                            <label for="ratePlan">Select Rate Plan</label>
                            <select name="ratePlan" id="availabilityRatePlan" class="form-control availability-filter" required>
                                @foreach ($ratePlans as $ratePlan)
                                    <option value="{{ $ratePlan['id'] }}" @if ((!empty(Request::get('ratePlan')) && Request::get('ratePlan') == $ratePlan['id']) || old('ratePlan') == $ratePlan['id']) {{ "selected" }} @endif>{{ $ratePlan['planName'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div><br>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5>Bulk Update</h5>
                    <small>Updates will be made to selected dates only. <br>Please note that dates without selling price will not be included in this update.</small>
                    <br><small>Deactivated Rooms you can change availability but this cannot be viewed on the customer side</small>
                </div>
                <div class="card-body">
                    @for($i=0; $i<count($roomTypes);$i++)
                        <div class="row" style="background-color: @if($i%2==0) {{ '#f4eff8' }} @endif; padding: 15px">
                            <div class="col-1">
                                <input type="checkbox" name="check{{$i}}" id="checkAvailability{{$i}}" class="check-availability">
                            </div>
                            <div class="col-3">
                                <span><b>{{ $roomTypes[$i]['type'] }} - {{ $roomTypes[$i]['bedConfiguration'] }}</b></span><br>
                                @if ($roomTypes[$i]['status'] == 0) 
                                    <small class="text-danger">Deactivated</small> 
                                @endif
                            </div>
                            <div class="col-8">
                                <label for="availability{{$i}}">Availability</label>
                                <input type="number" name="availability{{$i}}" id="availability{{$i}}" class="form-control" style="width: 50%" disabled value="0">
                            </div>
                            <input type="hidden" name="roomTypeId{{$i}}" id="roomTypeId{{$i}}" value="{{ $roomTypes[$i]['id'] }}">
                        </div>
                    @endfor
                    
                    @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                    <div class="row mt-3">
                        <div class="float-right col-12 offset-9">
                            <input type="hidden" name="dateRange" id="dateRange" value="{{ $dateRange }}">
                            <button class="btn btn-primary mt-1 submitBtn" id="bulk" type="submit" style="width: 20%" @if (count($roomTypes) == 0 || count($ratePlans) == 0) {{ 'disabled' }}  @endif value="availabilityForm">Bulk Update</button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </form>
        <div class="card" id="availability">
            <div class="card-header">
                <h4 class="header-title mt-0">{{ $hotel['hotelName'] }} Room Availability</h4>
                <small>N/A - means price is not yet set.</small>
            </div>
            <div class="card-body">
                <form action="/hotel/room/availability/update/{{Crypt::encryptString($hotel['id'])}}" method="POST" id="availabilityUpdate">
                @csrf
                    <div class="row">
                        <div class="col-5">
                            <input type="text" name="dates" id="availabilityDatesTable" class="form-control availability-filter" value="{{$dateRange}}">
                        </div>
                        <div class="col-5">
                            <select name="ratePlan" id="availabilityRatePlanTable" class="form-control availability-filter">
                                @foreach ($ratePlans as $ratePlan)
                                    <option value="{{ $ratePlan['id'] }}" @if ((!empty(Request::get('ratePlan')) && Request::get('ratePlan') == $ratePlan['id']) || old('ratePlan') == $ratePlan['id']) {{ "selected" }} @endif>{{ $ratePlan['planName'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                        <div class="col-2 float-right">
                            <a href="#availability" class="btn btn-primary px-4 mt-0 mb-3" id="editAvailability"><i class="fa fa-edit mr-2" @if (count($roomTypes) == 0  || count($ratePlans) == 0) {{ 'disabled' }}  @endif></i>Edit Availability</a>
                        </div>
                        @endif
                    </div>
                    <div class="table-responsive dash-social"  style="overflow-x: auto;">
                        <table class="table table-bordered" data-sort="false" id="availabilityTable" width="100%">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th class="header-roomType">
                                        <div class="row" style="display: inline-block">
                                            <a href="#rates" class="btn btn-default" title="Previous" id="prev" onclick="clickPrevAvailability()"><i class="fa fa-angle-left"></i></a>
                                            <a href="#rates" class="btn btn-default" title="Date" id="btnDateAvailability"><i class="fa fa-calendar"></i></a>
                                            <a href="#rates" class="btn btn-default" title="Next" id="next" onclick="clickNextAvailability()"><i class="fa fa-angle-right"></i></a>
                                        </div>
                                    </th>
                                    @for($i=0; $i<=$noOfDays; $i++)
                                        <th>
                                            <small style="color: darkgrey">{{ date('D', strtotime($dates[$i])) }}</small> <br>
                                            <small>{{ date('M d', strtotime($dates[$i])) }}</small>
                                        </th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody>
                                @php $j = 0; @endphp
                                @foreach ($roomTypes as $roomType)
                                <tr> 
                                    <td class="data-roomType text-center" scope="row">{{ $roomType['type'] }} <br> <small>({{ $roomType['bedConfiguration'] }})</small> @if ($roomType['status'] == 0) <small class="text-danger">Deactivated</small> @endif</td>
                                    @for ($x=0; $x <= $noOfDays; $x++)
                                    <td class="text-center">
                                        @if(!empty($availability[$roomType['id']][$x]))
                                        <input type="number" name="availability[{{$roomType['id']}}][]" class="form-control input-sm availability" disabled value="{{ $availability[$roomType['id']][$x] }}" style="display: none">
                                        <span class="view-availability">{{ $availability[$roomType['id']][$x] }}</span>

                                        @elseif(empty($price[$roomType['id']][$x]))
                                        <input type="text" name="availability[{{$roomType['id']}}][]" class="form-control input-sm availability" disabled value="N/A" readonly style="display: none">
                                        <span class="view-availability">N/A</span>

                                        @else
                                        <input type="number" name="availability[{{$roomType['id']}}][]" class="form-control input-sm availability" disabled value="0" style="display: none">
                                        <span class="view-availability">0</span>

                                        @endif
                                    </td>

                                    @endfor
                                    <input type="hidden" name="roomTypeId[]" value="{{ $roomType['id'] }}">
                                    <input type="hidden" id="isView" value="{{ true }}">
                                </tr>
                                {{-- @endfor --}}
                                @endforeach
                            </tbody>  
                        </table>
                    </div>
                    
                    <div class="row text-center mt-4">
                        <input type="hidden" name="dateRange" value="{{ $dateRange }}">
                        <div class="col-6">
                            <button class="btn btn-danger mt-1" id="cancelAvailability" type="button" style="width:50%; display: none">Cancel Edit</button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-success mt-1 submitBtn" id="updateAvailability" type="submit" style="width:50%; display: none" value="availabilityUpdate">Update</button>
                        </div>
                    </div> 
                </form>              
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!--end col-->
</div><!--end row-->

<script src="{{ URL::asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/jquery-ui.min.js') }}"></script>
<script>
    function clickPrevAvailability()
    {
        var tempDate = $('#availabilityDates').val().split(' - ')

        let prevStart = new Date(tempDate[0])
        prevStart.setDate(prevStart.getDate() - 14)
        prevStart = prevStart.toLocaleDateString()

        let prevEnd = new Date(tempDate[0])
        prevEnd.setDate(prevEnd.getDate() - 1)
        prevEnd = prevEnd.toLocaleDateString()

        var dates = prevStart+' - '+prevEnd;
        $('#availabilityDates').val(dates);
        $('#availabilityDateRange').val(dates);
        $('#availabilityDatesTable').val(dates);
        getAvailabilityData(dates)
    }

    function clickNextAvailability ()
    {
        var tempDate = $('#availabilityDates').val().split(' - ')

        let prevStart = new Date(tempDate[1])
        prevStart.setDate(prevStart.getDate() + 1)
        prevStart = prevStart.toLocaleDateString()

        let prevEnd = new Date(tempDate[1])
        prevEnd.setDate(prevEnd.getDate() + 14)
        prevEnd = prevEnd.toLocaleDateString()

        var dates = prevStart+' - '+prevEnd;
        $('#availabilityDates').val(dates);
        $('#availabilityDateRange').val(dates);
        $('#availabilityDatesTable').val(dates);
        getAvailabilityData(dates)
    }

    function getAvailabilityData(dates)
    {
        // setting up elements to normal
        $('.availability').attr('disabled', true)
        $('#editAvailability, .view-availability').show()
        $('#updateAvailability, #cancelAvailability, .availability').hide()
        $('#availabilityTable').DataTable().clear().destroy()
        $('#availabilityTable').empty()

        $('.availability-filter').attr('disabled', true)
        var id = "<?php echo Crypt::encryptString($hotel['id']); ?>"
        $.ajax({
            type: 'GET',
            url: '/hotel/room/details/'+ id,
            data: {
                dates: dates,
                'ratePlan': $('#availabilityRatePlanTable').val()
            },
            success: function(data) {
                console.log(data)
                let newColumns = [];
                newColumns.push({'title': `<div class="row" style="display: inline-block" id="roomTypeHeader">
                                                <a href="#rates" class="btn btn-default" title="Previous" id="prev" onclick="clickPrevAvailability()"><i class="fa fa-angle-left"></i></a>
                                                <a href="#rates" class="btn btn-default" title="Date" id="btnDateAvailability"><i class="fa fa-calendar"></i></a>
                                                <a href="#rates" class="btn btn-default" title="Next" id="next" onclick="clickNextAvailability()"><i class="fa fa-angle-right"></i></a>
                                            </div>`})
                for(let x=0; x<data.columns.length; x++)
                {
                    newColumns.push({"title": data.columns[x]})
                }
                
                let newData = [];
                for(let y=0; y<data.roomTypes.length; y++)
                {
                    newData.push(data.availability[y])
                }

                $('#availabilityTable').DataTable({
                    dom: 'Bfrti',
                    buttons: [
                        'csv', 'excel', 'pdf',
                    ],
                    columns: newColumns,
                    data: newData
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

                // logs
                // data.roomTypes.forEach(element => {
                //     var logStr = '';
                //     var id = element['id']
                //     if(data.roomActionHistory!=null&&data.roomActionHistory[id]!=null)
                //     {
                //         logStr += `<div class="logs">
                //                         <small>View Logs</small>
                //                         <div class="tooltip-content border">
                //                             <small>List of dates with rates:</small> <br>
                //                             <ul style="text-align: start; list-style-type: disc !important" id="dates`+id+`">
                //                             `;
                //             for(var y=0; y<data.months[id].length; y++)
                //             {
                //                 logStr += '<li></small>'+data.roomActionHistory[id][y]+'</small></li>'
                //             }
                //         logStr += `</ul>
                //                         </div>
                //                     </div>`
                                    
                //     $('#bulkRoomType'+id).append(logStr)
                //     }
                // });
                calendarAvailability();
                $('.availability-filter').attr('disabled', false)
            }
        })
    }

    function calendarAvailability()
    {
        var tempDate = $('#availabilityDates').val().split(' - ')
        var ogStart = tempDate[0]
        var ogEnd = tempDate[1]
        $('#btnDateAvailability').daterangepicker({
            opens: 'center',
            startDate: ogStart,
            endDate: ogEnd
        }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            var dates = start.format('MM/DD/YYYY')+' - '+end.format('MM/DD/YYYY');
            $('#availabilityDates').val(dates); 
            $('#availabilityDatesTable').val(dates);
            getAvailabilityData(dates)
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
</script>