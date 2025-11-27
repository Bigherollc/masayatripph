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
                                        <input type="text" wire:model.defer="mail_password" class="form-control">
                                        @error('mail_password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_encryption">Mail Encryption</label>
                                        <select wire:model.defer="mail_encryption" name="mail_encryption" id="mail_encryption" class="form-control">
                                            <option value="" selected>None</option>
                                            <option value="tls">TLS</option>
                                            <option value="ssl">SSL</option>
                                        </select>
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
                                    <div wire:loading.class="opacity-50 pointer-events-none">
                                        <button type="submit" class="btn btn-primary" x-data
                                        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })">
                                            <span wire:loading.remove wire:target="store">
                                                Save
                                            </span>
                                            <span wire:loading wire:target="store">
                                                Saving...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Send a Test Email</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="container">
                                @if (session('success-email'))
                                    <div class="alert alert-success">
                                        {{ session('success-email') }}
                                    </div>
                                @endif
                                @if (session('error-email'))
                                    <div class="alert alert-danger">
                                        {{ session('error-email') }}
                                    </div>
                                @endif
                                <form wire:submit.prevent="sendTestEmail">
                                    @csrf

                                    <div class="form-group">
                                        <label for="email_to">Email To</label>
                                        <input type="email" wire:model.defer="email_to" class="form-control" placeholder="Type your test email">
                                        @error('email_to')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="email_subject">Email Subject</label>
                                        <input type="text" wire:model.defer="email_subject" class="form-control" placeholder="Type email subject">
                                        @error('email_subject')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="email_content">Email Content</label>
                                        <textarea type="text" wire:model.defer="email_content" class="form-control" placeholder="Type email content">
                                        </textarea>
                                        @error('email_content')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div wire:loading.class="opacity-50 pointer-events-none">
                                        <button type="submit" class="btn btn-primary">
                                            <span wire:loading.remove wire:target="sendTestEmail">
                                                Send Test Email
                                            </span>
                                            <span wire:loading wire:target="sendTestEmail">
                                                Sending...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
