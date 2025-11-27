<!-- login registration modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3 ">


                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="text-center border-b pb-2">Forgot Password</h4>
                <form action="/me/forgot-password" method="POST" id="formFogotPassword">
                    <?php echo csrf_field(); ?>
                    <div class="form-group mb-2">
                        <input type="email" name="email" class="form-control" id="email" placeholder="Registered Email Address" required>
                    </div>
                    <div class="comment-btn mb-2 pb-2 text-center border-b">
                        <button type="submit" class="nir-btn w-100" onclick="submitForgotPassword()">Send Reset Password Link</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function submitForgotPassword() {
        document.getElementById('formFogotPassword').submit();
    }
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/forgotPassword.blade.php ENDPATH**/ ?>