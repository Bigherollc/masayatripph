<!-- Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Add Property Type
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="/propertyType/store" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    <div class="mb-3">
                        <label for="propertyType" class="form-label">Property Type</label>
                        <input type="text" name="propertyType" class="form-control" id="propertyType" value="<?php echo e(old('propertyType')); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success col-md-3 offset-md-6 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/propertyType/create.blade.php ENDPATH**/ ?>