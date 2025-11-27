<style>
    .fade:not(.show) {
        opacity: 100;
    }

    /* .card-body {
        height: 1000px;
        overflow-y: scroll;
    } */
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
            position: relative;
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
            height: 50px;
            width: 100%;
            background-color: #f5f6f5;
            font-size: 14px;
            padding-top: 10px;
            padding-bottom: 10px;
            padding-left: 10px;
            border: 1px solid #2ddab5;
            color: rgb(105, 105, 105)
        }

        /* On mouse-over, add a grey background color */
        .container:hover input ~ .checkmark {
            background-color: #2ddab5;
        }

        .container:hover input:disabled ~ .checkmark {
            background-color: lightgray;
        }

        .container:hover input:checked ~ .checkmark {
            background-color: #2ddab5;
        }

        /* When the checkbox is checked, add a blue background */
        .container input:checked ~ .checkmark {
            background-color: #2ddab5;
            color: white;
        }
    
        .highlight ~ .checkmark{
            background-color: #4a31ee !important;
            color: white;
        }

        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: relative;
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
        ul{
            list-style-type: none
        }
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Hotel Facilities</h5>
                <small>Choose facilities availble in the hotel.</small>
            </div>
            <div class="card-body">
                {{-- <table class="table table-bordered">
                    <tr>
                        <th width="5%"><small>Select facilities available for this hotel.</small></th>
                        <th width="5%">Highlight <br> <small>Tick if you would like to highlight this feature.</small></th>
                        <th>Facilities <br></th>
                    </tr>
                    @php
                        $ctr = 0;
                    @endphp
                    @foreach ($facilities['facilities'] as $facility)
                        <tr>
                            <td>
                                <input type="checkbox" name="hotelFacility[]" id="hotelFacility" value="{{ $facility['id'] }} " @if(!empty($facility['isChecked']) && $facility['isChecked'] == 1) {{ "checked" }} @endif>
                            </td>
                            <td>
                                <input type="checkbox" name="isHighlight[]" id="isHighlight{{ $facility['id'] }}" value="{{ $facility['id'] }}" class="isHighlight" @if (!empty($facility['isHighlight']) && $facility['isHighlight'] == 1) {{ "checked" }} @elseif(empty($facility['isChecked'])) {{ "disabled" }}@endif>
                            </td>
                            <td>
                                <span>{{ $facility['facility'] }}</span>
                            </td>
                        </tr>
                        @php
                            $ctr++;
                        @endphp
                    @endforeach

                </table> --}}

                <div class="mb-3">
                    <div class="row">
                        <div class="col-6">
                            <label for="checkIn"  class="form-label required">Check In Time:</label>
                            <input type="time" name="checkIn" id="checkIn" class="form-control required-field" value="{{ $hotel['checkIn'] }}">
                            @error('checkIn') <small style="color:red">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-6">
                            <label for="checkOut"  class="form-label required">Check Out Time:</label>
                            <input type="time" name="checkOut" id="checkOut" class="form-control required-field" value="{{ $hotel['checkOut'] }}">
                            @error('checkOut') <small style="color:red">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    @foreach ($categories as $category)
                        <div class="col-12 mb-3 mt-3">
                            <span><b>{{ $category['category'] }}</b></span>
                        </div>
                        @foreach ($facilities['facilities'] as $facility)
                            @if ($facility['categoryId'] == $category['id'])
                                <div class="col-4 mb-2">
                                    <label class="container">
                                        <input type="checkbox" name="hotelFacility[]" id="hotelFacility{{ $facility['id'] }}" value="{{ $facility['id'] }}" class="input-sm facilities  @if (!empty($facility['isHighlight']) && $facility['isHighlight'] == 1) {{ "highlight" }}@endif" @if(!empty($facility['isChecked']) && $facility['isChecked'] == 1) {{ "checked" }} @endif>
                                        <span class="checkmark" id="checkmark{{ $facility['id'] }}">{{ $facility['facility'] }}</span>
                                        <input type="checkbox" name="isHighlight[]" id="isHighlight{{ $facility['id'] }}" value="{{ $facility['id'] }}" class="isHighlight" @if (!empty($facility['isHighlight']) && $facility['isHighlight'] == 1) {{ "checked" }}@endif hidden>
                                    </label>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="facilitiesBack" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <button type="submit" id="facilitiesNext" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>