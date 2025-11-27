<!-- Modal -->
<div class="modal fade" id="addHotelModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Add Transaction
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="/transaction/travelPackage/store" method="POST">
                @csrf
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    <div class="mb-3">
                        <label for="userId" class="form-label">User</label>
                        <select name="userId" id="userId" class="form-control" required>
                            @foreach ($users['users'] as $user)
                                <option value="{{ $user['id'] }}">{{ $user['firstName'] }} {{ $user['lastName'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="travelPackageId" class="form-label">Travel Package</label>
                        <select name="travelPackageId" id="travelPackageId" class="form-control" required>
                            @foreach ($travelPackages['travelPackages'] as $travelPackage)
                                <option value="{{ $travelPackage['id'] }}">{{ $travelPackage['voucher']['voucherName'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" id="quantity" value="{{ old('quantity') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="paymentReferenceNo" class="form-label">Payment Reference No.</label>
                        <input type="text" name="paymentReferenceNo" class="form-control" id="paymentReferenceNo" value="{{ old('paymentReferenceNo') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="orderDate" class="form-label">Order Date</label>
                        <input type="date" name="orderDate" class="form-control" id="orderDate" value="{{ old('orderDate') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transactionStatusId" class="form-label">Payment Status</label>
                        <select name="transactionStatusId" id="transactionStatusId" class="form-control">
                            @foreach ($transactionStatuses as $transactionStatus)
                                <option value="{{ $transactionStatus['id'] }}">{{ $transactionStatus['transactionStatus'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
