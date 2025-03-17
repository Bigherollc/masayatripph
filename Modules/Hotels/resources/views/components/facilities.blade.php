<style>
    .fade:not(.show) {
        opacity: 100;
    }
</style>
<div class="row" >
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
                            <label for="checkIn" class="form-label required">Check In Time: <span
                                    class="text-danger">*</span></label>
                            <input wire:model.live="checkIn" type="time" name="checkIn" id="checkIn"
                                   class="form-control required-field" value="{{ old('checkIn') }}" required>
                            @error('checkIn') <small style="color:red">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-6">
                            <label for="checkOut" class="form-label required">Check Out Time: <span class="text-danger">*</span></label>
                            <input wire:model.live="checkOut" type="time" name="checkOut" id="checkOut"
                                   class="form-control required-field" value="{{ old('checkOut') }}" required>
                            @error('checkOut') <small style="color:red">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <div class="row" wire:key="{{now()}}.container">
                    @foreach ($categories as $category)
                        <div class="col-12 mb-3 mt-3">
                            <span><b>{{ $category['category'] }}</b></span>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <label class="container">
                                <input type="checkbox"
                                       wire:key="select_all_{{ $category['category'] }}"
                                       wire:click.debounce="checkAll({{ json_encode(collect($category['facilities'])->pluck('id')->map(fn($id) => (string) $id)->toArray()) }}, $event.target.checked)"
                                    {{ count(array_intersect(collect($category['facilities'])->pluck('id')->map(fn($id) => (string) $id)->toArray(), $hotelFacility)) == count($category['facilities']) ? 'checked' : '' }}>
                                <span class="checkmark font-bold"><i><strong>Select All</strong></i></span>
                            </label>
                        </div>

                        @foreach ($category['facilities'] as $facility)
                            <div class="col-lg-3 col-md-4">
                                <label class="container">
                                    <input type="checkbox"
                                           wire:key="facility_{{ $facility['id'] }}"
                                           wire:model.live="hotelFacility"
                                           name="hotelFacility"
                                           id="hotelFacility{{ $facility['id'] }}"
                                           value="{{ $facility['id'] }}">
                                    <span class="checkmark"
                                          id="checkmark{{ $facility['id'] }}">{{ $facility['facility'] }}</span>
                                </label>
                            </div>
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
                    <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"><i
                            class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>{{$id ? 'Submit' : 'Submit'}}</span><i
                            class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
