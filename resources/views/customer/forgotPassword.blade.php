<!-- login registration modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3 ">


                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="text-center border-b pb-2">{{ __('messages.forgot_password_title') }}</h4>
                <form action="/me/forgot-password" method="POST" id="formFogotPassword">
                    @csrf
                    <div class="form-group mb-2">
                        <input type="email" name="email" class="form-control" id="email" placeholder="{{ __('messages.registered_email_address') }}" required>
                    </div>
                    <div class="comment-btn mb-2 pb-2 text-center border-b">
                        <button type="submit" class="nir-btn w-100" onclick="submitForgotPassword()">{{ __('messages.send_reset_password_link') }}</button>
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
