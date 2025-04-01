
@push('css')
<style>
    select {
        font-family: 'FontAwesome', sans-serif;
    }
</style>
@endpush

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

                                    <div class="h5 pb-2">Social Media Links </div>
                                    <div id="listWithHandle" class="list-group">
                                        @foreach ($socialMediaLinks as $index => $link)
                                            <div class="form-group d-flex align-items-center" wire:key="social-{{ $index }}" data-id="{{ $index }}">

                                                <!-- Drag Handle -->
                                                <div class="d-flex align-items-center px-2" style="min-width: 50px;">
                                                    <i class="fa-solid fa-arrows-up-down-left-right" style="cursor: grab; margin-right: 5px;"></i>
                                                    <span>{{ $loop->iteration }}.</span>
                                                </div>

                                                <!-- Platform -->
                                                <input type="text" wire:model.defer="socialMediaLinks.{{ $index }}.name" placeholder="Platform (e.g., Facebook)" class="form-control mx-2">

                                                <!-- URL -->
                                                <input type="text" wire:model.defer="socialMediaLinks.{{ $index }}.url" placeholder="URL (e.g., https://www.facebook.com/masayatrip.ph)"
                                                    class="form-control mx-2">

                                                <!-- Social Icon Select -->
                                                <select wire:model.defer="socialMediaLinks.{{ $index }}.icon" class="form-control mx-2">
                                                    <option value="">None</option>
                                                    <option value="fa-facebook">&#xf39e; </option> <!-- Unicode for Facebook -->
                                                    <option value="fa-twitter">&#xf099; </option> <!-- Unicode for Twitter -->
                                                    <option value="fa-instagram">&#xf16d; </option> <!-- Unicode for Instagram -->
                                                    <option value="fa-linkedin">&#xf0e1; </option> <!-- Unicode for LinkedIn -->
                                                    <option value="fa-youtube">&#xf167;  </option> <!-- Unicode for YouTube -->
                                                </select>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    wire:click="removeSocialLink({{ $index }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <!-- Validation Errors -->
                                            @error("socialMediaLinks.{$index}.name")
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            @error("socialMediaLinks.{$index}.url")
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            @error("socialMediaLinks.{$index}.icon")
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-success mt-3" wire:click="addSocialLink">
                                        <i class="fas fa-plus"></i> Add Social Link
                                    </button>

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
document.addEventListener('DOMContentLoaded', () => {
    const listWithHandle = document.getElementById('listWithHandle');
    let isUpdating = false; // Flag to track if updateOrder is being called

    const sortable = Sortable.create(listWithHandle, {
        handle: '.fa-arrows-up-down-left-right', // Drag handle
        animation: 150,
        onStart: () => {
            if (isUpdating) {
                sortable.option('disabled', true); // Disable dragging
            }
        },
        onEnd: (event) => {
            if (!isUpdating) {
                // Get the new order of the items
                const newOrder = Array.from(listWithHandle.children).map((child) => child.getAttribute('data-id'));

                // Set the flag to true to indicate the update is in progress
                isUpdating = true; 

                // Emit the new order to Livewire
                @this.call('updateOrder', newOrder).then(() => {
                    // Re-enable dragging after the update is complete
                    isUpdating = false;
                    sortable.option('disabled', false); // Enable dragging

                    window.location.reload();
                }).catch(() => {
                    // Handle errors and re-enable dragging
                    isUpdating = false;
                    sortable.option('disabled', false);
                });
            }
        },
    });
});
</script>
@endpush
