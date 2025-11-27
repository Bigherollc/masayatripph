<!-- Modal -->
<div class="modal fade" id="addHotelModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Add Travel Agency
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="/travelAgency/store" method="POST">
                @csrf
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    <div class="mb-3">
                        <label for="travelAgency" class="form-label">Travel Agency</label>
                        <input type="text" name="travelAgency" id="travelAgency" class="form-control" value="{{ old('travelAgency') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactPerson" class="form-label">Contact Person</label>
                        <input type="text" name="contactPerson" class="form-control" id="contactPerson" value="{{ old('contactPerson') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactNumber" class="form-label">Contact Number</label>
                        <input type="text" name="contactNumber" class="form-control" id="contactNumber" pattern="{11}[0-9]" minlength="11" maxlength="11" value="{{ old('contactNumber') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" id="address" value="{{ old('address') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" name="city" class="form-control" id="city" value="{{ old('city') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="country" class="form-label">Country</label>
                        {{-- <input type="text" name="country" class="form-control" id="country" value="{{ old('country') }}" required> --}}
                        <select name="country" id="country" class="form-control" required>
                            @foreach ($countries['countries'] as $country)
                                <option value="{{ $country['name'] }}" @if($country['name']== old('country')) {{ "selected" }} @endif>{{ $country['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
