<!-- Modal -->
<div class="modal fade" id="showLink{{ $id }}" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Copy Link  {{ $type }}
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-9">
                            <input type="text" class="form-control" value="{{ env('APP_URL').'/tourDetail/'.Crypt::encryptString($id) }}" id="myInput{{$id}}">
                        </div>
                        <div class="col-md-3">
                            <button onclick="myFunction({{$id}})" class="btn btn-default">Copy Link</button>
                        </div>
                    </div>


                    <div class="row justify-content-between mt-2">
                        <div class="col-md-4">
                            <a href="#" data-dismiss="modal" class="btn btn-sm btn-primary" style="width:100px;">Close</a>
                        </div>
                        {{-- <div class="col-md-4">
                            <button type="submit" class="btn btn-sm btn-success float-right" style="width:100px;">Yes</button>
                        </div> --}}
                    </div>
                </div>
        </div>
    </div>
</div>
