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
                                        <span
                                            class="badge badge-{{ $socialLogin->status == 1  ? 'success' : 'danger'  }}">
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

                                <div x-data="{
                                    socialLogins: @js($socialLogins),
                                    selectedProvider: '',
                                    currentStatus: '',
                                    currentClientId: '',
                                    currentSecret: '',
                                    currentRedirectUrl: '',

                                    updateSelectedProvider: function (provider) {
                                        const selectedLogin = this.socialLogins.find(login => login.provider === provider);
                                        console.log(selectedLogin);
                                        if (selectedLogin) {
                                            this.currentClientId = selectedLogin.client_id;
                                            this.currentSecret = selectedLogin.client_secret;
                                            this.currentStatus = selectedLogin.status;
                                            this.currentRedirectUrl = selectedLogin.redirect_url;
                                        } else {
                                            this.currentClientId = '';
                                            this.currentSecret = '';
                                            this.currentRedirectUrl = '';
                                            this.currentStatus = '';
                                        }
                                    },

                                    saveChanges: function() {
                                        console.log({
                                            provider: this.selectedProvider,
                                            client_id: this.currentClientId,
                                            client_secret: this.currentSecret,
                                            redirect_url: this.currentRedirectUrl,
                                            status: this.currentStatus
                                        });

                                        const formData = {
                                            provider: this.selectedProvider,
                                            client_id: this.currentClientId,
                                            client_secret: this.currentSecret,
                                            redirect_url: this.currentRedirectUrl,
                                            status: this.currentStatus
                                        };

                                        // Make the API call
                                        axios.post('/api/v1/social-login', formData)
                                            .then(response => {
                                                console.log('Success:', response.data);
                                                // Refresh the page
                                                window.location.reload();
                                            })
                                            .catch(error => {
                                                console.error('Error:', error);
                                                alert('An error occurred: ' + (error.response?.data?.message || 'Unknown error'));
                                        });
                                    }
                                }"
                                >
                                    <div class="form-group">
                                        <label for="provider">Provider</label>
                                        <select x-model="selectedProvider" name="provider" class="form-control"
                                                @change="updateSelectedProvider(selectedProvider)">
                                            <option value="" selected>Select Provider</option>
                                            <option value="google">Google</option>
                                            <option value="facebook">Facebook</option>
                                        </select>
                                        @error('provider')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="client_id">Client ID </label>
                                        <input type="text" id="client_id" class="form-control" x-model="currentClientId">
                                        @error('client_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="client_secret">Client Secret </label>
                                        <input type="text" x-model="currentSecret" class="form-control">
                                        @error('client_secret')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="redirect_url">Redirect URI </label>
                                        <input type="text" x-model="currentRedirectUrl" class="form-control">
                                        @error('redirect_url')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" x-model.number="currentStatus"
                                                   id="active" name="status" :value="1">
                                            <label class="form-check-label" for="active">Active</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" x-model.number="currentStatus"
                                                   id="inactive" name="status" value="0">
                                            <label class="form-check-label" for="inactive">Inactive</label>
                                        </div>
                                        @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <button type="button" class="btn btn-primary" @click="saveChanges">Save Changes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')

@endpush

