<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Email Setting</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="container">
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <form wire:submit.prevent="store">
                                    @csrf
                                    <div class="form-group">
                                        <label for="mail_host">Mail Host</label>
                                        <input type="text" wire:model.defer="mail_host" class="form-control">
                                        @error('mail_host')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_port">Mail Port</label>
                                        <input type="text" wire:model.defer="mail_port" class="form-control">
                                        @error('mail_port')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_username">Mail Username</label>
                                        <input type="text" wire:model.defer="mail_username" class="form-control">
                                        @error('mail_username')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_password">Mail Password</label>
                                        <input type="password" wire:model.defer="mail_password" class="form-control">
                                        @error('mail_password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_encryption">Mail Encryption</label>
                                        <input type="text" wire:model.defer="mail_encryption" class="form-control">
                                        @error('mail_encryption')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_from_address">Mail From Address</label>
                                        <input type="email" wire:model.defer="mail_from_address" class="form-control">
                                        @error('mail_from_address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_from_name">Mail From Name</label>
                                        <input type="text" wire:model.defer="mail_from_name" class="form-control">
                                        @error('mail_from_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
