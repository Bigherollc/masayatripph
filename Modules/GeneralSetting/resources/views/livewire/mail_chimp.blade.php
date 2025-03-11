<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Mail Chimp Setting</h4>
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
                                        <label for="mail_chimp_api_key">Mail Chimp API Key</label>
                                        <input type="text" wire:model.defer="mail_chimp_api_key" class="form-control">
                                        @error('mail_chimp_api_key')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_chimp_list_id">Mail Chimp List/Audience ID</label>
                                        <input type="text" wire:model.defer="mail_chimp_list_id" class="form-control">
                                        @error('mail_chimp_list_id')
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
