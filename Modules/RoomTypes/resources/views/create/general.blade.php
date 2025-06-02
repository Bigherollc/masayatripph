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
                        <div class="form-group mb-6">
                        <input type="hidden" name="hotelId" value="{{$id}}">
                            <label for="name" class="required">Room Type</label>
                            <input type="text" name="type" id="type" class="form-control" size="50" value="{{old('type')}}">
                        </div><!--end form-group-->
                    </div>
                    <div class="col-6">
                        <div class="form-group mb-6">
                            <label for="hotelId" class="required">Bed Configuration</label>
                            <select name="bedConfiguration" id="bedConfiguration" class="form-control" value="{{old('bedConfiguration')}}" required>
                                <option value="Single">Single</option>
                                <option value="Double">Double</option>
                                <option value="Single & Double">Single & Double</option>
                                <option value="Queen">Queen Size</option>
                                <option value="King"> King Size</option>
                            </select>
                        </div><!--end form-group-->
                    </div>
                </div>
                <div class="col-12">
                    <label for="name" class="required">Occupancy</label>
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
                                <td class="text-center"><input type="number" name="adultMax" value="{{old('adultMax')}}" style="width: 100%" class="form-control" min="0"></td>
                                <td class="text-center"><input type="number" name="adultMin" value="{{old('adultMin')}}" style="width: 100%" class="form-control" min="0"></td>
                            </tr>
                            <tr>
                                <td>Child</td>
                                <td class="text-center"><input type="number" name="childMax" value="{{old('childMax')}}"  style="width: 100%" class="form-control" min="0"></td>
                                <td class="text-center"><input type="number" name="childMin" value="{{old('childMin')}}"  style="width: 100%" class="form-control" min="0"></td>
                            </tr>
                            <tr>
                                <td>Maximum Occupant</td>
                                <td class="text-center"><input type="number" name="maximumOccupants" value="{{old('maximumOccupants')}}"  style="width: 100%" class="form-control" min="0"></td>
                                <td class="text-center"><input type="number" name="minimumOccupants" value="{{old('minimumOccupants')}}"  style="width: 100%" class="form-control" min="0"></td>
                            </tr>
                        </tbody>
                    </table>
                </div></br>
                <div class="col-12">
                </div>
                <div class="col-12">
                    <div class="form-group mb-6">
                        <label for="description" class="required">Description</label>
                        <textarea name="description" placeholder="Enter description here..." cols="30" rows="7" class="form-control" required>{{old('description')}}</textarea>
                    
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