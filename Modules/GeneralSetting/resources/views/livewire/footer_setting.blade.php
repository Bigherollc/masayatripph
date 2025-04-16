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
                                <form wire:submit.prevent="store" enctype="multipart/form-data">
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

                                    <hr />

                                    <div class="h5 pb-2">Quick Links</div>
                                    <div id="quickLinklistWithHandle" class="list-group">
                                        @foreach ($quick_links as $index => $link)
                                            <div class="form-group d-flex align-items-center flex-wrap" wire:key="{{ $index }}-{{ str_replace(' ', '', $link['name']) }}-{{ Str::random(6) }}" data-id="{{ $index }}">
                                                <!-- Drag Handle -->
                                                <div class="col-auto d-flex align-items-center px-2">
                                                    <i class="fa-solid fa-arrows-up-down" style="cursor: grab; margin-right: 5px;"></i>
                                                </div>

                                                <!-- Platform -->
                                                <div class="col-sm-12 col-md-4">
                                                    <label for="link-platform-{{ $index }}">Name</label>
                                                    <input type="text" id="link-platform-{{ $index }}" wire:model.defer="quick_links.{{ $index }}.name" placeholder="(e.g. Terms and Conditions)" class="form-control">
                                                </div>

                                                <!-- URL -->
                                                <div class="col-sm-12 col-md-4">
                                                    <label for="link-url-{{ $index }}">URL </label>
                                                    <input type="text" id="link-url-{{ $index }}" wire:model.defer="quick_links.{{ $index }}.url" placeholder="(e.g. /terms-and-conditions)" class="form-control">
                                                </div>

                                                <!-- Delete Button -->
                                                <div class="col-1">
                                                    <label for="delete-button-{{ $index }}-quick_links"> &nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-sm" id="delete-button-{{ $index }}-quick_links" wire:click="removeQuickLink({{ $index }})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Validation Errors -->
                                            @error("social_links.{$index}.name")
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            @error("social_links.{$index}.url")
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            @error("social_links.{$index}.icon")
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-success my-4" wire:click="addQuickLink">
                                        <i class="fas fa-plus"></i> Add Quick Link
                                    </button>

                                    <hr />

                                    <div class="h5 pb-2">Social Media Links</div>
                                    <div id="socialLinklistWithHandle" class="list-group">
                                        @foreach ($social_links as $index => $link)
                                            <div class="form-group d-flex align-items-center flex-wrap" wire:key="{{ $index }}-{{ str_replace(' ', '', $link['name']) }}-{{ Str::random(6) }}" data-id="{{ $index }}">
                                                <!-- Drag Handle -->
                                                <div class="col-auto d-flex align-items-center px-2">
                                                    <i class="fa-solid fa-arrows-up-down" style="cursor: grab; margin-right: 5px;"></i>
                                                </div>

                                                <!-- Platform -->
                                                <div class="col-auto">
                                                    <label for="social-platform-{{ $index }}">Platform</label>
                                                    <input type="text" id="social-platform-{{ $index }}" wire:model.defer="social_links.{{ $index }}.name" placeholder="Platform (e.g., Facebook)" class="form-control">
                                                </div>

                                                <!-- URL -->
                                                <div class="col-4">
                                                    <label for="social-url-{{ $index }}">URL</label>
                                                    <input type="text" id="social-url-{{ $index }}" wire:model.defer="social_links.{{ $index }}.url" placeholder="URL (e.g., https://www.facebook.com/masayatrip.ph)" class="form-control">
                                                </div>

                                                <!-- Social Icon Select -->
                                                <div class="col-auto">
                                                    <label for="social-icon-{{ $index }}">Icon</label>
                                                    <select id="social-icon-{{ $index }}" wire:model.defer="social_links.{{ $index }}.icon" class="form-control">
                                                        <option value="">None</option>
                                                        <option value="fa-facebook">&#xf39e; </option>
                                                        <option value="fa-twitter">&#xf099; </option>
                                                        <option value="fa-instagram">&#xf16d; </option>
                                                        <option value="fa-linkedin">&#xf0e1; </option>
                                                        <option value="fa-youtube">&#xf167; </option>
                                                    </select>
                                                </div>

                                                <!-- File Upload -->
                                                @if(!isset($social_links[$index]['custom']) || !$social_links[$index]['custom'])
                                                    <div class="col-2">
                                                        <label for="social-custom-{{ $index }}">Custom Icon</label>
                                                        <label class="tw-border-2 tw-cursor-pointer tw-bg-gray-50 tw-text-gray-300 tw-border-dashed tw-rounded-md d-flex justify-content-center align-items-center" style="margin-bottom: 0;">
                                                            <input type="file" wire:model="social_links.{{ $index }}.custom" id="social-custom-{{ $index }}" class="d-none" accept=".svg,.jpg,.jpeg,.png,.webp">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem; height: 2rem;">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                            </svg>
                                                        </label>
                                                    </div>
                                                @endif

                                                <!-- Display Uploaded Images -->
                                                @if(isset($social_links[$index]['custom']))
                                                    @if($social_links[$index]['custom'] instanceof \Livewire\TemporaryUploadedFile)
                                                        @php
                                                            $path = $social_links[$index]['custom']->getRealPath();
                                                            $relativePath = strstr($path, "livewire-tmp");
                                                        @endphp
                                                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem] mt-2">
                                                            <img style="object-fit: cover" src="{{ asset('storage/'.$relativePath) }}"
                                                                class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                                            <button type="button" wire:key="new-{{ $index }}-{{ now() }}"
                                                                    class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                                    wire:click="removeCustomIcon({{ $index }})">
                                                                &times;
                                                            </button>
                                                        </div>
                                                    @elseif(is_string($social_links[$index]['custom']))
                                                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem] mt-2">
                                                            <img style="object-fit: cover" src="{{ asset('storage/'.$social_links[$index]['custom']) }}"
                                                                class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                                            <button type="button" wire:key="new-{{ $index }}-{{ now() }}"
                                                                    class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                                    wire:click="removeCustomIcon({{ $index }})">
                                                                &times;
                                                            </button>
                                                        </div>
                                                    @endif
                                                @endif

                                                <!-- Delete Button -->
                                                <div class="col-1">
                                                    <label for="delete-button-{{ $index }}"> &nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-sm" id="delete-button-{{ $index }}" wire:click="removeSocialLink({{ $index }})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Validation Errors -->
                                            @error("social_links.{$index}.name")
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            @error("social_links.{$index}.url")
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            @error("social_links.{$index}.icon")
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-success my-4" wire:click="addSocialLink">
                                        <i class="fas fa-plus"></i> Add Social Link
                                    </button>

                                    <hr />

                                    <div class="h5 pb-2">Credits</div>
                                    <div class="form-group">
                                        <label for="credits_webpage">Webpage Credits</label>
                                        <input type="text" wire:model.defer="credits_webpage" class="form-control">
                                        @error('credits_webpage')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <hr/>

                                    <div class="h5 pb-2">Footer Custom Code</div>
                                    <!-- Footer Custom CSS -->
                                    <div class="form-group">
                                        <label for="footer_custom_css">Footer Custom CSS</label>
                                        <textarea id="footer_custom_css" wire:model.defer="footer_custom_css" class="form-control" rows="5" placeholder="Enter custom CSS for the footer"></textarea>
                                        @error('footer_custom_css')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Footer Custom Javascript -->
                                    <div class="form-group">
                                        <label for="footer_custom_js">Footer Custom Javascript</label>
                                        <textarea id="footer_custom_js" wire:model.defer="footer_custom_js" class="form-control" rows="5" placeholder="Enter custom Javascript for the footer"></textarea>
                                        @error('footer_custom_js')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Footer Custom HTML -->
                                    <div class="form-group">
                                        <label for="footer_custom_html">Footer Custom HTML</label>
                                        <textarea id="footer_custom_html" wire:model.defer="footer_custom_html" class="form-control" rows="5" placeholder="Enter custom HTML for the footer"></textarea>
                                        @error('footer_custom_html')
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
    const socialLinklistWithHandle = document.getElementById('socialLinklistWithHandle');
    let isUpdatingSocial = false;

    const quickLinklistWithHandle = document.getElementById('quickLinklistWithHandle');
    let isUpdatingQuick = false;

    const sortable = Sortable.create(socialLinklistWithHandle, {
        handle: '.fa-arrows-up-down', // Drag handle
        animation: 150,
        onStart: () => {
            if (isUpdatingSocial) {
                sortable.option('disabled', true); // Disable dragging
            }
        },
        onEnd: (event) => {
            if (!isUpdatingSocial) {
                // Get the new order of the items
                const newOrder = Array.from(listWithHandle.children).map((child) => child.getAttribute('data-id'));

                // Set the flag to true to indicate the update is in progress
                isUpdatingSocial = true;

                // Emit the new order to Livewire
                @this.call('updateOrder', newOrder).then(() => {
                    // Re-enable dragging after the update is complete
                    isUpdating = false;
                    sortable.option('disabled', false); // Enable dragging
                }).catch(() => {
                    // Handle errors and re-enable dragging
                    isUpdating = false;
                    sortable.option('disabled', false);
                });
            }
        },
    });

    const sortableQuick = Sortable.create(quickLinklistWithHandle, {
        handle: '.fa-arrows-up-down', // Assuming the same handle class
        animation: 150,
        onStart: () => {
            if (isUpdatingQuick) {
                sortableQuick.option('disabled', true);
            }
        },
        onEnd: (event) => {
            if (!isUpdatingQuick) {
                // Get the order of the items
                const newOrder = Array.from(quickLinklistWithHandle.children).map((child) => child.getAttribute('data-id'));

                // Set the flag to true to indicate update is in progress
                isUpdatingQuick = true;

                @this.call('updateQuickLinksOrder', newOrder).then(() => {
                    isUpdatingQuick = false;
                    sortableQuick.option('disabled', false);
                }).catch(() => {
                    isUpdatingQuick = false;
                    sortableQuick.option('disabled', false);
                });
            }
        },
    });

});
</script>
@endpush
