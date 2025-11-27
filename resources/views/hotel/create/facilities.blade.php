
<style>
    .fade:not(.show) {
        opacity: 100;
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
                <div class="mb-3 mt-3">
                    <div class="row">
                        <div class="col-6">
                            <label for="checkIn"  class="form-label required">Check In Time:  <span class="text-danger">*</span></label>
                            <input type="time" name="checkIn" id="checkIn" class="form-control required-field"  value="{{ old('checkIn') }}" required>
                            @error('checkIn') <small style="color:red">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-6">
                            <label for="checkOut"  class="form-label required">Check Out Time:  <span class="text-danger">*</span></label>
                            <input type="time" name="checkOut" id="checkOut" class="form-control required-field" value="{{ old('checkOut') }}" required>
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
                                        <input type="checkbox" name="hotelFacility[]" id="hotelFacility{{ $facility['id'] }}" value="{{ $facility['id'] }}" class="input-sm facilities @if(!empty(old('isHighlight')) && in_array($facility['id'], old('isHighlight'))) {{ 'highlight' }} @endif" @if(!empty(old('hotelFacility')) && in_array($facility['id'], old('hotelFacility'))) {{ 'checked' }} @endif>
                                        <span class="checkmark" id="checkmark{{ $facility['id'] }}">{{ $facility['facility'] }}</span>
                                        <input type="checkbox" name="isHighlight[]" id="isHighlight{{ $facility['id'] }}" value="{{ $facility['id'] }}" class="isHighlight" hidden @if(!empty(old('hotelFacility')) && in_array($facility['id'], old('isHighlight'))) {{ 'checked' }} @endif>
                                    </label>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                </div>
                {{-- <table class="table table-bordered">
                    <tr>
                        <th width="5%"><small>Select facilities available for this hotel.</small></th>
                        <th width="5%">Highlight <br> <small>Tick if you would like to highlight this feature.</small></th>
                        <th>Facilities <br></th>
                    </tr>
                    @foreach ($facilities['facilities'] as $facility)
                    <tr>
                        <td>
                            <input type="checkbox" name="hotelFacility[]" id="hotelFacility{{ $facility['id'] }}" value="{{ $facility['id'] }}" class="hotelFacility">
                        </td>
                        <td>
                            <input type="checkbox" name="isHighlight[]" id="isHighlight{{ $facility['id'] }}" value="{{ $facility['id'] }}" class="isHighlight" disabled>
                        </td>
                        <td>
                            <span>{{ $facility['facility'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </table> --}}
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="facilitiesBack" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <button type="submit" id="facilitiesNext" class="btn btn-success m-1" ><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
