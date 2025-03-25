<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Social Logins</h4>
                    </div>
                </div>
            </div>
            {{-- Forms --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="container">
                                @foreach ($socialLogins as $socialLogin)
                                <div class="col col-md-4 mb-2">
                                    <span class="badge badge-{{ $socialLogin->status == 1  ? 'success' : 'danger'  }}">
                                        {{ $socialLogin->status == 1 ? ucfirst($socialLogin->provider) : ucfirst($socialLogin->provider) }} 
                                    </span>
                                </div>
                                @endforeach
                            </div>

                            <div class="container">
                                @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                                @endif
                                <form wire:submit.prevent="store">
                                    @csrf
                                    <div class="form-group">
                                        <label for="provider">Provider</label>
                                        <select wire:model="provider" name="provider" class="form-control">
                                            <option value="google" wire:key="google" selected>Google</option>
                                            {{-- <option value="facebook" wire:key="facebook">Facebook</option> --}}
                                            {{-- <option value="twitter" wire:key="twitter">Twitter</option> --}}
                                        </select>
                                        @error('provider')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="client_id">Client ID</label>
                                        <input type="text" wire:model="client_id" class="form-control">
                                        @error('client_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="client_secret">Client Secret</label>
                                        <input type="text" wire:model="client_secret" class="form-control">
                                        @error('client_secret')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="redirect_url">Redirect URI</label>
                                        <input type="text" wire:model="redirect_url" class="form-control">
                                        @error('redirect_url')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" wire:model="status" id="active"
                                                name="status" value="1">
                                            <label class="form-check-label" for="active">
                                                Active
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" wire:model="status"
                                                id="inactive" name="status" value="0">
                                            <label class="form-check-label" for="inactive">
                                                Inactive
                                            </label>
                                        </div>
                                        @error('status')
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