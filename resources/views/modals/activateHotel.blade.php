<!-- Modal -->
<div class="modal fade" id="activateHotelModal{{ $id }}" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Update Contract {{ $type }}
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="{{ $action }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to update {{ $name }} contract?</p>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="contract">New Contract</label>
                            <input type="file" name="contract" id="contract" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label for="contractExpiration">Valid Until</label>
                            <input type="date" name="contractExpiration" id="contractExpiration" class="form-control" required>
                        </div>
                    </div>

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
