<!-- Modal -->
<div class="modal fade" id="featureModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                Feature {{ $type }}
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off">
                <div class="modal-body">
                    <p>Are you sure you want to feature the following {{ $type }}?ssss</p>
                    <ul id="dataListFeatures">
                    </ul>


                    <input type="hidden" name="data" id="data">
                    <div class="row">
                        <div class="col-md-2">
                            <a href="#" data-dismiss="modal" class="btn btn-primary">Cancel</a>
                        </div>
                        <div class="col-md-1 offset-md-9">
                            <button type="button" class="btn btn-success" id="brnFeatureHotels">Yes</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
