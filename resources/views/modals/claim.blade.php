<!-- Modal -->
<div class="modal fade" id="claimVoucherModal{{$sales['id']}}" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                    Claim Voucher
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" method="POST" action="/voucherSales/claim/{{ Crypt::encryptString($sales['id']) }}">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to claim this voucher?</p><br>
                    <p>Voucher Details:</p>
                    <ul>
                        <li>Voucher: <b>{{ $sales['voucher']['voucherName'] }}</b></li>
                        <li>Reference Number: <b>{{ $sales['invoice']['referenceNo'] }}</b></li>
                        <li>Customer Mobile Number: <b>{{ $sales['customer']['mobileNumber'] }}</b></li>
                    </ul>
                    <div class="row justify-content-between">
                        <div class="col-md-4">
                            <a href="#" data-dismiss="modal" class="btn btn-sm btn-primary" style="width:100px;">Cancel</a>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-sm btn-success float-right" style="width:100px;">Yes</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
