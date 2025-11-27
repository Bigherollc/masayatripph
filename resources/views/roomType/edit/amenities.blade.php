<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Features and Amenities</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="col-12">
                    <label for="formFile" class="form-control-label">Room Image</label>

                    <div class="mb-3" id="imagesSaved">
                        <table class="table table-bordered" width="50%">
                            <tr>
                                <th width="10%" class="text-center">Primary</th>
                                <th width="50%" class="text-center">Image</td>
                            </tr>
                            <tr>
                                <td colspan="2">Tick radio button if you want to set an image as primary image.</td>
                            </tr>
                            @for ($i = 0; $i < count($roomType['room_image']); $i++)
                            <tr class="form-input col-md-4">
                                <td class="text-center"><input type="radio" name="primaryImage" id="primaryImage" value="{{ $i }}" @if($roomType['room_image'][$i]['isPrimary'] == 1) {{ "checked" }} @endif></td>
                                <td class="preview">
                                    <img src="{{ Storage::url($roomType['room_image'][$i]['imagePath']) }}">
                                    <input type="hidden" name="imagePath[]" value="{{ $roomType['room_image'][$i]['imagePath'] }}">
                                </td>
                            </tr>
                            @endfor
                        </table>
                    </div>

                    <div class="mb-3" id="newImages">
                        <table class="table table-bordered" id="tablePreviews" width="50%">
                            <tr>
                                <th width="10%">Primary</th>
                                <th width="50%">Image</td>
                            </tr>
                            <tr>
                                <td colspan="2" id="note">Preview Images will load here</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Image</label>
                        <input type="file" name="image[]" id="image" class="form-control" multiple accept="image/*" onchange="showPreview(event)">
                    </div>
                </div>
                <div class="col-12">
                    <table class="table table-bordered">
                        <tr>>
                            <th width="5%"><small>Select amenities available for this room.</small></th>
                            <th width="5%">Highlight <br> <small>Tick if you would like to highlight this feature. </small></th>
                            <th>Amenities <br></th>
                        </tr>
                        @foreach ($amenities['amenities'] as $amenity)   
                        <tr>
                            <td>
                                <input type="checkbox" name="roomAmenity[]" id="roomAmenity{{ $amenity['id'] }}" value="{{ $amenity['id'] }}" class="roomAmenity" @if (!empty($amenity['isChecked']) && $amenity['isChecked'] == 1) {{ "checked" }} @endif>
                            </td> 
                            <td>
                                <input type="checkbox" name="isHighlight[]" id="isHighlight{{ $amenity['id'] }}" value="{{ $amenity['id'] }}" class="isHighlight" @if (!empty($amenity['isHighlight']) && $amenity['isHighlight'] == 1) {{ "checked" }} @elseif(empty($amenity['isChecked'])) {{ "disabled" }}@endif>
                            </td>
                            <td>
                                <span><i class="{{ $amenity['icon'] }}"></i>  {{ $amenity['amenity'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div><!--end form row--> 
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" class="btn btn-primary m-1" id="amenitiesBack"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>