<!-- Modal -->
<div class="modal fade" id="deleteModal{{ $id }}" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                Delete {{ $type }}
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="{{ $action }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p>Are you sure you want to delete {{ $name }} ?</p>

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
