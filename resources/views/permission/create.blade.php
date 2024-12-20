<!-- Modal -->
<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Add Permission
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" method="POST" action="/permission/store">
                @csrf
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    
                    <div class="mb-3">
                        <label for="permission" class="form-label">Permission:</label>
                        <input type="text" name="permission" class="form-control" id="permission" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
