
<div class="card">
    <div class="card-header">
        <h5>Masaya Points Settings</h5>
        <small>Points Value and Purchase Ratio</small>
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
                <div class="form-group mb-6">
                    <label for="navbarColor">Masaya Points Value (1 Point to PHP)</label>
                    <input type="text" class="form-control"  wire:model="formData.points_value">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Masaya Points Purchase Ratio (PHP to 1 Point)</label>
                    <input type="text" class="form-control"  wire:model="formData.purchase_ratio">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Sign up as a member</label>
                    <input type="text" class="form-control"  wire:model="formData.signup_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Birthday rewards</label>
                    <input type="text" class="form-control"  wire:model="formData.birthday_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Signing up for our newsletter</label>
                    <input type="text" class="form-control"  wire:model="formData.newsletter_reward">
                </div>
            </div>
            
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Validated referral sign-up</label>
                    <input type="text" class="form-control"  wire:model="formData.referral_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Sharing us on social media</label>
                    <input type="text" class="form-control"  wire:model="formData.sharing_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Engagement (like and share posts) Campaign Social Media</label>
                    <input type="text" class="form-control"  wire:model="formData.engagement_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">First purchase</label>
                    <input type="text" class="form-control"  wire:model="formData.first_purchase_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Leaving a review (Criteria for Review)</label>
                    <input type="text" class="form-control"  wire:model="formData.review_reward">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group mb-6">
                    <label for="navbarColor">Exclusive member deal purchase or Participate in member-only sales</label>
                    <input type="text" class="form-control"  wire:model="formData.exclusive_member_reward">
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