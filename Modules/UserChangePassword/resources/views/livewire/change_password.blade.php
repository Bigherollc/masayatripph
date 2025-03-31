<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box d-flex align-items-center">
                        <h4 class="page-title">
                                Change Password
                        </h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="container">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="changePassword">
                        @csrf

                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" wire:model.live="current_password" class="form-control">
                            @error('current_password')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" wire:model.live="new_password" class="form-control">
                            @error('new_password')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="new_password_confirmation">Confirm Password</label>
                            <input type="password" wire:model.live="new_password_confirmation" class="form-control">
                            @error('new_password_confirmation')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div wire:loading.remove wire:target="changePassword">
                            <button type="submit" class="btn btn-primary mt-3" wire:ignore>
                                Save
                            </button>
                        </div>
                        <div wire:loading wire:target="changePassword">
                            <div class="btn btn-primary mt-3">
                                Saving ...
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

