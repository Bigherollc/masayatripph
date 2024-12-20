<!-- Modal -->
<div class="modal fade" id="addVoucherModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Add Voucher
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off">
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    <div class="mb-3">
                        <label for="hotelName" class="form-label">Hotel Name</label>
                        <select name="hotel" id="hotel" class="form-control">
                            <option value="{{ Crypt::encryptString($hotel['id']) }}" disabled selected>{{ $hotel['hotelName'] }}</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="hotelName" class="form-label">Category</label>
                        <select name="hotel" id="hotel" class="form-control">
                            @foreach ($categories as $category)
                                <option value="{{ Crypt::encryptString($category['id']) }}">{{ $category['category'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="voucherName" class="form-label">Voucher Name</label>
                        <input type="text" name="voucherName" class="form-control" id="voucherName" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" class="form-control" id="description" cols="30" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="highlights" class="form-label">Highlights</label>
                        <textarea name="highlights" class="form-control" id="highlights" cols="30" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Voucher Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="originalPrice" class="form-label">Original Price</label>
                        <input type="text" name="originalPrice" class="form-control" id="originalPrice" required>
                    </div>

                    <div class="mb-3">
                        <label for="discount" class="form-label">Discount (%)</label>
                        <input type="text" name="discount" class="form-control" id="discount" required>
                    </div>

                    <div class="mb-3">
                        <label for="discountedPrice" class="form-label">Discounted Price</label>
                        <input type="text" name="discountedPrice" class="form-control" id="discountedPrice" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="promoStart" class="form-label">Promo Start</label>
                        <input type="date" name="promoStart" class="form-control" id="promoStart" required>
                    </div>

                    <div class="mb-3">
                        <label for="promoEnd" class="form-label">Promo End</label>
                        <input type="date" name="promoEnd" class="form-control" id="promoEnd" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
