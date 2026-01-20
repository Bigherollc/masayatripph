@section('customPageCSS')
    {{-- CDN Styles --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@endsection

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-sm-3">
                <h5>Masaya Points Settings</h5>
                <small>Points Value and Purchase Ratio</small>
            </div>

            <div class="col-sm-3" wire:ignore>
                <label for="select2Example">User list</label>
                <select id="userList" class="form-control select2" wire:model.lazy="masaya.user_id">
                    <option value="" selected></option>
                    @if (!$users->isEmpty())
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->firstName . ' ' . $user->lastName }}
                                ID: {{ $user->membership_number ? $user->membership_number : 'N/A' }}
                            </option>
                        @endforeach
                    @endif
                </select>
                <!-- Validation Error for User List -->
                @error('masaya.user_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-sm-3">
                <label for="points">Points</label>
                <input type="number" id="points" class="form-control" wire:model="masaya.points"
                    placeholder="Enter amount">
                <!-- Validation Error for Points -->
                @error('masaya.points')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-sm-3 text-md-left">
                <button wire:click="addMasayaPoints" class="btn btn-primary mt-4">Apply</button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Masaya Points Value (1 Point to PHP)</label>
                    <input type="text" class="form-control" wire:model="formData.points_value">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Masaya Points Purchase Ratio (PHP to 1 Point)</label>
                    <input type="text" class="form-control" wire:model="formData.purchase_ratio">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Sign up as a member</label>
                    <input type="text" class="form-control" wire:model="formData.signup_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Birthday rewards</label>
                    <input type="text" class="form-control" wire:model="formData.birthday_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Signing up for our newsletter</label>
                    <input type="text" class="form-control" wire:model="formData.newsletter_reward">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Validated referral sign-up</label>
                    <input type="text" class="form-control" wire:model="formData.referral_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Sharing us on social media</label>
                    <input type="text" class="form-control" wire:model="formData.sharing_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Engagement (like and share posts) Campaign Social Media</label>
                    <input type="text" class="form-control" wire:model="formData.engagement_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">First purchase</label>
                    <input type="text" class="form-control" wire:model="formData.first_purchase_reward">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group mb-6">
                    <label for="navbarColor">Leaving a review (Criteria for Review)</label>
                    <input type="text" class="form-control" wire:model="formData.review_reward">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group mb-6">
                    <label for="navbarColor">Exclusive member deal purchase or Participate in member-only sales</label>
                    <input type="text" class="form-control" wire:model="formData.exclusive_member_reward">
                </div>
            </div>
        </div>
    </div>
    <!--end card-body-->
    <div class="card-footer">
        <div class="mb-0 float-right">
            <button wire:click="submitForm" class="btn btn-success m-1"><span>Save </span></button>
        </div>
    </div>

    <!-- Add New Card for Email Template Fields Below -->
    <div class="card mt-4">
        <div class="card-header">
            <h5>Marketing and emails</h5>
            <small>Manage dynamic fields and shortcodes for email templates</small>
        </div>
        <div class="card-body">
            @livewire('masaya-points::email-template-fields')
        </div>
    </div>
</div>
<!--end card-->

@push('js')
    {{-- CDN Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>

    {{-- Custom Script --}}
    <script>
        $('#userList').select2({
            theme: 'bootstrap-5',
            placeholder: "Select an account",
            allowClear: true
        });
        $('#userList').on('change', (e) => {
            @this.set('masaya.user_id', e.target.value);
        });
    </script>
@endpush
