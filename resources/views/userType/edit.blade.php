<!-- Modal -->
<div class="modal fade" id="editUserTypeModal{{ $userType['id'] }}" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Edit User Type
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" method="POST" action="/userType/update">
                @csrf
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Type: </label>
                        <input type="hidden" name="id" id="id" value="{{ $userType['id'] }}">
                        <input type="text" name="type" class="form-control" id="type" required value="{{ $userType['type'] }}">
                    </div>

                    <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
