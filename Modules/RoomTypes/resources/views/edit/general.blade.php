<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>General Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="type" class="form-label">Room Type</label>
                            <input type="text" name="type" class="form-control" id="type" value="{{ $roomType['type'] }}" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group mb-6">
                            <label for="hotelId">Bed Configuration</label>
                            <select name="bedConfiguration" id="bedConfiguration" class="form-control" required>
                                <option value="Single" @if($roomType['bedConfiguration']=='Single'){{ "selected" }}@endif>Single</option>
                                <option value="Double" @if($roomType['bedConfiguration']=='Double'){{ "selected" }}@endif>Double</option>
                                <option value="Single & Double" @if($roomType['bedConfiguration']=='Single & Double'){{ "selected" }}@endif>Single & Double</option>
                                <option value="Queen" @if($roomType['bedConfiguration']=='Queen'){{ "selected" }}@endif>Queen Size</option>
                                <option value="King" @if($roomType['bedConfiguration']=='King'){{ "selected" }}@endif> King Size</option>
                            </select>
                        </div><!--end form-group-->
                    </div>
                    <div class="col-12">
                        <label for="name">Occupancy</label>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Occupant</th>
                                    <th class="text-center">Max</th>
                                    <th class="text-center">Min</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr >
                                    <td>Adult</td>
                                    <td class="text-center"><input type="number" name="adultMax" value="{{$roomType['adultMax']}}" style="width: 100%" class="form-control"></td>
                                    <td class="text-center"><input type="number" name="adultMin" value="{{$roomType['adultMin']}}" style="width: 100%" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Child</td>
                                    <td class="text-center"><input type="number" name="childMax" value="{{$roomType['childMax']}}"  style="width: 100%" class="form-control"></td>
                                    <td class="text-center"><input type="number" name="childMin" value="{{$roomType['childMin']}}"  style="width: 100%" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Maximum Occupant</td>
                                    <td class="text-center"><input type="number" name="maximumOccupants" value="{{$roomType['maximumOccupants']}}"  style="width: 100%" class="form-control"></td>
                                    <td class="text-center"><input type="number" name="minimumOccupants" value="{{$roomType['minimumOccupants']}}"  style="width: 100%" class="form-control"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div></br>
                    <div class="col-12">
                        <div class="form-group mb-6">
                            <label for="description">Description</label>
                            <textarea name="description" placeholder="Enter description here..." value="{{old('description')}}" rows="7" class="form-control">{{ $roomType['description'] }}</textarea>
                        </div>
                    </div>
                    <div class="mb-3 form-check form-switch">
                    </br>
                    <label for="status">Status</label>
                    </br>
                        <input class="form-check-input" type="checkbox" name="status" @if ($roomType['status'] == 1) checked="" @endif>
                        <label class="form-check-label" for="isEnabled">Enabled?</label>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="{{ route('hotel.room', ['hotelId' => Crypt::encryptString($id)]) }}" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="generalNext" class="btn btn-success m-1"><span>Next </span><i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>