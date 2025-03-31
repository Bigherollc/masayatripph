<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Footer Setting</h4>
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
                                    <div class="h5 pb-2">Contact Info</div>
                                    <div class="form-group">
                                        <label for="contact_phone">Phone Number</label>
                                        <input type="text" wire:model.defer="contact_phone" class="form-control">
                                        @error('contact_phone')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="contact_location">Location</label>
                                        <input type="text" wire:model.defer="contact_location" class="form-control">
                                        @error('contact_location')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="contact_email">Email</label>
                                        <input type="email" wire:model.defer="contact_email" class="form-control">
                                        @error('contact_email')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="contact_website">Website</label>
                                        <input type="text" wire:model.defer="contact_website" class="form-control">
                                        @error('contact_website')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="h5 pb-2">Social Media Links</div>
                                    {{-- <div class="form-group">
                                        <label for="social_facebook">Facebook</label>
                                        <input type="text" wire:model.defer="social_facebook" class="form-control">
                                        @error('social_facebook')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="social_instagram">Instagram</label>
                                        <input type="text" wire:model.defer="social_instagram" class="form-control">
                                        @error('social_instagram')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="social_linkedin">LinkedIn</label>
                                        <input type="text" wire:model.defer="social_linkedin" class="form-control">
                                        @error('social_linkedin')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div> --}}
                                    <!-- List with handle -->
                                    <div id="listWithHandle" class="list-group">
                                        <div class="list-group-item">
                                            <span class="badge">14</span>
                                            <span class="glyphicon glyphicon-move" aria-hidden="true"></span>
                                            Drag me by the handle
                                        </div>
                                        <div class="list-group-item">
                                            <span class="badge">2</span>
                                            <span class="glyphicon glyphicon-move" aria-hidden="true"></span>
                                            You can also select text
                                        </div>
                                        <div class="list-group-item">
                                            <span class="badge">1</span>
                                            <span class="glyphicon glyphicon-move" aria-hidden="true"></span>
                                            Best of both worlds!
                                        </div>
                                    </div>

                                    <div class="h5 pb-2">Credits</div>
                                    <div class="form-group">
                                        <label for="credits_webpage">Webpage Credits</label>
                                        <input type="text" wire:model.defer="credits_webpage" class="form-control">
                                        @error('credits_webpage')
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

@push('js')
<script src="https://raw.githack.com/SortableJS/Sortable/master/Sortable.js"></script>

<script>
    // List with handle
    Sortable.create(listWithHandle, {
        animation: 150
    });
</script>


@endpush