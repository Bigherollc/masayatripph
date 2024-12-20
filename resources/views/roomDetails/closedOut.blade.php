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
                
        <form action="/hotel/room/close/update/{{Crypt::encryptString($hotel['id'])}}" method="POST" id="closeOutForm">
        @csrf
            <div class="card">
                <div class="card-header">
                    <h5>Select Date Range</h5>
                    <small class="mt-3">Please click filter button to view results.</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <label for="masayaDates">Select Date</label>
                            <input type="text" name="dates" id="closeOutDates" class="form-control close-out-filter" value="{{$dateRange}}">
                        </div>
                        <div class="col-6">
                            <label for="ratePlan">Select Rate Plan</label>
                            <select name="ratePlan" id="closeOutRatePlan" class="form-control close-out-filter" required>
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
                    <h4 class="header-title mt-0">{{ $hotel['hotelName'] }} Close Out Dates</h4>
                    <div class="row">
                        <div class="col-xs-1">
                            <span class="square" style="display: inline-block"></span>
                        </div>&nbsp;
                        <div class="col-xs-11">
                            <small>Date and room are not available because selling price has not yet been set.</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-1">
                            <span class="square2" style="display: inline-block"></span>
                        </div>&nbsp;
                        <div class="col-xs-11">
                            <small>Available / Open</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-1">
                            <span class="square3" style="display: inline-block"></span>
                        </div>&nbsp;
                        <div class="col-xs-11">
                            <small>Closed Out</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    
                    @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                    <div class="float-right">
                        <a href="#" class="btn btn-primary px-4 mt-0 mb-3" id="editCloseOut"><i class="fa fa-edit mr-2" @if (count($roomTypes) == 0  || count($ratePlans) == 0) {{ 'disabled' }}  @endif></i>Edit Dates</a>
                    </div>
                    @endif
                    <div class="table-responsive dash-social"  style="overflow-x: auto;">
                        <table class="table table-bordered" data-sort="false" id="closeOutTable" width="100%">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th class="header-roomType">
                                        <div class="row" style="display: inline-block">
                                            <a href="#rates" class="btn btn-default" title="Previous" id="prev" onclick="clickPrevClosedOut()"><i class="fa fa-angle-left"></i></a>
                                            <a href="#rates" class="btn btn-default" title="Date" id="btnDateClosedOut"><i class="fa fa-calendar"></i></a>
                                            <a href="#rates" class="btn btn-default" title="Next" id="next" onclick="clickNextClosedOut()"><i class="fa fa-angle-right"></i></a>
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
                                        @if(empty($price[$roomType['id']][$x]))
                                            <label class="container">
                                                <input type="checkbox" name="status[{{$roomType['id']}}][]" class="input-sm close-out-readonly" disabled value="[{{$j}}][{{$x}}]" id="status[{{$j}}][{{$x}}]">
                                                <input type="hidden" name="statusValue[{{$roomType['id']}}][]" value="N/A" id="statusValue[{{$j}}][{{$x}}]">
                                                <span class="checkmark"></span>
                                                <p hidden>N/A</p>
                                            </label>

                                        @else
                                        
                                        <label class="container">
                                            <input type="checkbox" name="status[{{$roomType['id']}}][]" class="input-sm close-out" disabled @if($status[$roomType['id']][$x] == 0) {{ 'checked' }}@endif value="[{{$j}}][{{$x}}]" id="status[{{$j}}][{{$x}}]">
                                            <input type="hidden" name="statusValue[{{$roomType['id']}}][]" value="{{ $status[$roomType['id']][$x] }}" id="statusValue[{{$j}}][{{$x}}]">
                                            <span class="checkmark"></span>
                                            <p hidden>@if($status[$roomType['id']][$x] == 1){{ "Available" }} @else {{ "Closed Out" }} @endif</p>
                                        </label>
                                        @endif
                                    </td>

                                    @endfor
                                    <input type="hidden" name="roomTypeId[]" value="{{ $roomType['id'] }}" >
                                </tr>
                                {{-- @endfor --}}
                                @php $j++; @endphp
                                @endforeach
                            </tbody>  
                        </table>
                    </div>
                        
                    <div class="row text-center mt-4">
                        <input type="hidden" name="dateRange" value="{{ $dateRange }}">
                        <div class="col-6">
                            <button class="btn btn-danger mt-1" id="cancelCloseOut" type="button" style="width:50%; display: none">Cancel Edit</button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-success mt-1 submitBtn" id="updateCloseOut" type="submit" style="width:50%; display: none" value="closeOutForm">Update</button>
                        </div>
                    </div>       
                </div><!--end card-body-->
            </div><!--end card-->
        </form>
    </div> <!--end col-->
</div><!--end row-->
<script src="{{ URL::asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/jquery-ui.min.js') }}"></script>
<script>
    function clickPrevClosedOut()
    {
        var tempDate = $('#closeOutDates').val().split(' - ')

        let prevStart = new Date(tempDate[0])
        prevStart.setDate(prevStart.getDate() - 14)
        prevStart = prevStart.toLocaleDateString()

        let prevEnd = new Date(tempDate[0])
        prevEnd.setDate(prevEnd.getDate() - 1)
        prevEnd = prevEnd.toLocaleDateString()

        var dates = prevStart+' - '+prevEnd;
        $('#closeOutDates').val(dates);
        getClosedOutData(dates)
    }

    function clickNextClosedOut ()
    {
        var tempDate = $('#closeOutDates').val().split(' - ')

        let prevStart = new Date(tempDate[1])
        prevStart.setDate(prevStart.getDate() + 1)
        prevStart = prevStart.toLocaleDateString()

        let prevEnd = new Date(tempDate[1])
        prevEnd.setDate(prevEnd.getDate() + 14)
        prevEnd = prevEnd.toLocaleDateString()

        var dates = prevStart+' - '+prevEnd;
        $('#closeOutDates').val(dates);
        getClosedOutData(dates)
    }

    function getClosedOutData(dates)
    {
        // setting up elements to normal
        $('.close-out').attr('disabled', true)
        $('#editCloseOut').show()
        $('#updateCloseOut, #cancelCloseOut').hide()
        $('#closeOutTable').DataTable().clear().destroy()
        $('#closeOutTable').empty()

        $('.close-out-filter').attr('disabled', true)
        var id = "<?php echo Crypt::encryptString($hotel['id']); ?>"
        $.ajax({
            type: 'GET',
            url: '/hotel/room/details/'+ id,
            data: {
                dates: dates,
                'ratePlan': $('#closeOutRatePlan').val()
            },
            success: function(data) {
                console.log(data)
                let newColumns = [];
                newColumns.push({'title': `<div class="row" style="display: inline-block" id="roomTypeHeader">
                                                <a href="#rates" class="btn btn-default" title="Previous" id="prev" onclick="clickPrevClosedOut()"><i class="fa fa-angle-left"></i></a>
                                                <a href="#rates" class="btn btn-default" title="Date" id="btnDateClosedOut"><i class="fa fa-calendar"></i></a>
                                                <a href="#rates" class="btn btn-default" title="Next" id="next" onclick="clickNextClosedOut()"><i class="fa fa-angle-right"></i></a>
                                            </div>`})
                for(let x=0; x<data.columns.length; x++)
                {
                    newColumns.push({"title": data.columns[x]})
                }
                
                let newData = [];
                for(let y=0; y<data.roomTypes.length; y++)
                {
                    newData.push(data.closedOut[y])
                }

                $('#closeOutTable').DataTable({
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
                data.roomTypes.forEach(element => {
                    var logStr = '';
                    var id = element['id']
                    if(data.roomActionHistory!=null&&data.roomActionHistory[id]!=null)
                    {
                        logStr += '<span><small class="logs"><i>List of dates with rates:</i><br></small>';
                        for(var x=0; x<data.roomActionHistory[id].length; x++)
                        {
                            if(x < 5)
                            {
                                logStr += '<small class="displayDates logs"><i>'+ data.roomActionHistory[id][x] +',</i></small>'
                            }
                            else
                            {
                                logStr += '<small class="content logs" hidden><i>'+ data.roomActionHistory[id][x] +',</i></small>'
                            }
                        }  
                        logStr += '<small class="logs"><i><a href="#bulkUpdate" id="collapsibleMore" onclick="clickCollapsible()">See more...</a></i></small>'
                        logStr += '<small class="logs"><i><a href="#bulkUpdate" id="collapsibleLess" onclick="clickCollapsible()" hidden>See less...</a></i></small>'
                    }
                    $('#bulkRoomType'+id).append(logStr)
                });
                calendarClosedOut();
                $('.close-out-filter').attr('disabled', false)
            }
        })
    }

    function calendarClosedOut()
    {
        var tempDate = $('#closeOutDates').val().split(' - ')
        var ogStart = tempDate[0]
        var ogEnd = tempDate[1]
        $('#btnDateClosedOut').daterangepicker({
            opens: 'center',
            startDate: ogStart,
            endDate: ogEnd
        }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            var dates = start.format('MM/DD/YYYY')+' - '+end.format('MM/DD/YYYY');
            $('#closeOutDates').val(dates);
            getClosedOutData(dates)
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

    function changeStatus(id)
    {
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
    }
</script>