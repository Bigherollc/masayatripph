<!-- Modal -->
<div class="modal fade" id="addHotelModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Add Hotel
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="/hotel/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    <div class="mb-3">
                        <label for="hotelName" class="form-label">Hotel Name</label>
                        <input type="text" name="hotelName" class="form-control" id="hotelName" value="{{ old('hotelName') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="contactNumber" class="form-label">Contact Number</label>
                        <input type="text" name="contactNumber" class="form-control" id="contactNumber" value="{{ old('contactNumber') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea name="address" class="form-control" id="address" cols="30" rows="3" required>{{ old('address') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" name="city" class="form-control" id="city" value="{{ old('city') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="country" class="form-label">Country</label>
                        <input type="text" name="country" class="form-control" id="country" value="{{ old('country') }}" required>
                    </div>

                    {{-- CONTACT PERSON --}}
                    <div class="mb-3">
                        <label for="contactPerson0" class="form-label">Contact Person</label>
                        <input type="text" name="contactPerson0" class="form-control" id="contactPerson0" value="{{ old('contactPerson0') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="contactNumber0" class="form-label">Contact No.</label>
                        <input type="text" name="contactNumber0" class="form-control" id="contactNumber0" value="{{ old('contactNumber0') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email0" class="form-label">Email</label>
                        <input type="email" name="email0" class="form-control" id="email0" value="{{ old('email0') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="starRating" class="form-label">Star Rating</label>
                        <select name="starRating" id="starRating" class="form-control" required>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="contractExpiration" class="form-label">Contract Expiration</label>
                        <input type="date" name="contractExpiration" class="form-control" id="contractExpiration" value="{{ old('contractExpiration') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="contract" class="form-label">Contract</label>
                        <input type="file" name="contract" class="form-control" id="contract" value="{{ old('contract') }}" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
