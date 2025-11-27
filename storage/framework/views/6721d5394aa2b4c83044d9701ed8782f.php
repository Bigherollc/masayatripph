<!-- Modal -->
<div class="modal fade" id="editStatusModal<?php echo e($status['id']); ?>" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> 
                Edit Voucher Claim Status
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form autocomplete="off" method="POST" action="/voucherClaimStatus/update">
                <?php echo csrf_field(); ?>
                <div class="modal-body" style="max-height: 625px; overflow-y:scroll">
                    
                    <div class="mb-3">
                        <label for="claimStatus" class="form-label">Voucher Status</label>
                        <input type="hidden" name="id" id="id" value="<?php echo e($status['id']); ?>">
                        <input type="text" name="claimStatus" class="form-control" id="claimStatus" required value="<?php echo e($status['claimStatus']); ?>">
                    </div>

                    <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/voucherClaimStatus/edit.blade.php ENDPATH**/ ?>