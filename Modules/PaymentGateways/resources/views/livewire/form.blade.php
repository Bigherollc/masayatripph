
<div class="card">
    <div class="card-header">
        <h5>Set Up Payment Gateways</h5>
        <small>Stripe and Alipay</small>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                        {{ session('success') }}
                    </div>
                @endif
            </div>
            <div class="col-6">
                <div class="card mt-2">
                    <div class="card-header">
                        <h6>Stripe</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-6">
                            <label for="navbarColor">Secret Key</label>
                            <input type="text" class="form-control"  wire:model="formData.stripe.credentials.secret_key">
                        </div>
                        <div class="form-group mb-6">
                            <label for="navbarColor">Publishable Key</label>
                            <input type="text" class="form-control"  wire:model="formData.stripe.credentials.publishable_key">
                        </div>
                        <div class="form-group mb-6">
                            <label for="navbarColor">Webhook Secret</label>
                            <input type="text" class="form-control"  wire:model="formData.stripe.credentials.webhook_secret">
                        </div>
                        <div class="mb-6 form-check form-switch">
                            <input class="form-check-input" type="checkbox" wire:model="formData.stripe.active" @if($formData['stripe']['active']) checked @endif>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card mt-2">
                    <div class="card-header">
                        <h6>AliPay</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-6">
                            <label for="navbarColor">App ID</label>
                            <input type="text" class="form-control"  wire:model="formData.alipay.credentials.app_id">
                        </div>
                        <div class="form-group mb-6">
                            <label for="navbarColor">Merchat Private Key</label>
                            <input type="text" class="form-control"  wire:model="formData.alipay.credentials.merchant_private_key">
                        </div>
                        <div class="form-group mb-6">
                            <label for="navbarColor">Public Key</label>
                            <input type="text" class="form-control"  wire:model="formData.alipay.credentials.alipay_public_key">
                        </div>
                        <div class="mb-6 form-check form-switch">
                            <input class="form-check-input" type="checkbox" wire:model="formData.alipay.active" @if($formData['alipay']['active']) checked @endif>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!--end card-body-->
    <div class="card-footer">
        <div class="mb-0 float-right">
            <button  wire:click="submitForm" class="btn btn-success m-1"><span>Save </span></button>
        </div>
    </div>
</div><!--end card-->