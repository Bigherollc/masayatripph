<!-- Modal -->
<div class="modal fade" id="cancelModal<?php echo e($id); ?>" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                Cancel <?php echo e($type); ?>

                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" action="<?php echo e($action); ?>">
                <div class="modal-body">
                    <p>Are you sure you want to cancel <?php echo e($name); ?> ?</p>

                    <label for="reasonForCancellation" class="form-label cancellation-label required">Reason for Cancellation</label>
                    <textarea name="reasonForCancellation" id="reasonForCancellation" cols="30" rows="3" class="form-control cancellation-details"><?php echo e($transaction['reasonForCancellation'] ?? '-'); ?></textarea>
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
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/modals/cancel.blade.php ENDPATH**/ ?>