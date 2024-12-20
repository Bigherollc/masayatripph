<!-- Modal -->
<div class="modal fade" id="cancelModal{{ $id }}" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Cancel {{ $type }}
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="{{ $action }}">
                <div class="modal-body">
                    <p>Are you sure you want to cancel {{ $name }} ?</p>

                    <label for="reasonForCancellation" class="form-label cancellation-label required">Reason for Cancellation</label>
                    <textarea name="reasonForCancellation" id="reasonForCancellation" cols="30" rows="3" class="form-control cancellation-details">{{ $transaction['reasonForCancellation'] }}</textarea>
                    <br>
                    
                    <div class="row justify-content-between">
                        <div class="col-md-4">
                            <a href="#" data-dismiss="modal" class="btn btn-sm btn-primary" style="width:100px;">No</a>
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
