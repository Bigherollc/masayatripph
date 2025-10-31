<div>
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save">

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>User</label>
                    <select wire:model.defer="user_id" class="form-control">
                        <option value="">Select User</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->firstName }} {{ $user->lastName }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Country</label>
                    <select wire:model.defer="country" class="form-control">
                        <option value="">Select country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->name }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                    @error('country')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" wire:model.defer="city" class="form-control" />
                    @error('city')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Category</label>
                    <select wire:model.defer="category_id" class="form-control">
                        <option value="">Select Category</option>
                        @foreach ($category_list as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Title</label>
            <input type="text" wire:model.defer="title" class="form-control" />
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Points Shared</label>
            <input type="text" wire:model.defer="share_points" class="form-control" />
            @error('share_points')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <div wire:ignore>
                <textarea id="post_description" wire:model.defer="description" class="form-control"></textarea>
            </div>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Featured Post</label>
            <input type="checkbox" wire:model.defer="is_featured" />
        </div>

        <div class="form-group">
            <label>Featured Image</label>
            <div class="file-upload-container">
                <input type="file" wire:model="featured_image" id="featured_image" class="file-input"
                    accept="image/*">

                <label for="featured_image" class="upload-box">
                    <div class="upload-content">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="upload-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span class="upload-text">Click to upload featured image</span>
                    </div>
                </label>

                @if ($featured_image)
                    <div class="image-preview">
                        <img src="{{ $featured_image->temporaryUrl() }}" class="preview-image">
                        <button type="button" wire:click="$set('featured_image', null)"
                            class="remove-btn">&times;</button>
                    </div>
                @elseif(count($featuredImageUrls) > 0)
                    <div class="image-preview">
                        <img src="{{ getImageResource($featuredImageUrls[0]['imagePath']) }}" class="preview-image">
                        <button type="button" wire:click="removeFeaturedImage({{ $featuredImageUrls[0]['id'] }})"
                            class="remove-btn">&times;</button>
                    </div>
                @endif
            </div>
            @error('featured_image')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Additional Images</label>
            <div class="file-upload-container">
                <input type="file" wire:model="additional_images" id="additional_images" class="file-input"
                    accept="image/*" multiple>

                <label for="additional_images" class="upload-box">
                    <div class="upload-content">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="upload-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span class="upload-text">Click to upload additional images</span>
                    </div>
                </label>

                <div class="preview-grid">
                    @if ($additional_images)
                        @foreach ($additional_images as $index => $image)
                            <div class="image-preview">
                                <img src="{{ $image->temporaryUrl() }}" class="preview-image">
                                <button type="button" wire:click="removeAdditionalImage({{ $index }})"
                                    class="remove-btn">&times;</button>
                            </div>
                        @endforeach
                    @endif

                    @if (count($additionalImageUrls) > 0)
                        @foreach ($additionalImageUrls as $image)
                            <div class="image-preview">
                                <img src="{{ getImageResource($image['imagePath']) }}" class="preview-image">
                                <button type="button" wire:click="removeAdditionalImage({{ $image['id'] }})"
                                    class="remove-btn">&times;</button>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            @error('additional_images.*')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Status</label>
            <select wire:model.defer="status" class="form-control">
                @foreach ($status_list as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary px-4" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">
                    <i class="fas fa-save me-2"></i>
                    {{ $id ? 'Update Post' : 'Create Post' }}
                </span>
                <span wire:loading wire:target="save">
                    <i class="fas fa-spinner fa-spin me-2"></i>
                    Processing...
                </span>
            </button>

            <button type="button" wire:click="cancel" class="btn btn-secondary" wire:loading.attr="disabled">
                Cancel
            </button>
        </div>

    </form>
</div>

@section('customPageCSS')
    <style>

         .spinner-border {
            width: 1rem;
            height: 1rem;
            border-width: 0.15em;
        }
        .file-upload-container {
            position: relative;
            /* Added max-width to constrain the container */
            max-width: 300px;
        }

        .file-input {
            display: none;
        }

        .upload-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            /* Reduced height for a smaller box */
            height: 80px;
            border: 2px dashed #d1d5db;
            border-radius: 0.375rem;
            background-color: #f9fafb;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-box:hover {
            border-color: #3b82f6;
            background-color: #f0f9ff;
        }

        .upload-content {
            text-align: center;
            color: #9ca3af;
        }

        .upload-icon {
            /* Reduced icon size */
            width: 1.5rem;
            height: 1.5rem;
            margin: 0 auto 0.25rem;
            /* Adjusted margin */
        }

        .upload-text {
            /* Reduced font size */
            font-size: 0.75rem;
        }

        .preview-grid {
            display: flex;
            /* Changed to flex for simpler small layout */
            flex-wrap: wrap;
            gap: 0.5rem;
            /* Reduced gap */
            margin-top: 0.5rem;
            /* Reduced margin */
        }

        .image-preview {
            position: relative;
            /* Reduced size for smaller preview */
            width: 80px;
            height: 80px;
            border-radius: 0.375rem;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .preview-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .remove-btn {
            position: absolute;
            top: 0.1rem;
            /* Adjusted position */
            right: 0.1rem;
            /* Adjusted position */
            /* Reduced button size */
            width: 1rem;
            height: 1rem;
            background-color: #ef4444;
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Reduced font size */
            font-size: 0.7rem;
            font-weight: bold;
            cursor: pointer;
            opacity: 0.9;
            transition: opacity 0.3s;
        }

        .remove-btn:hover {
            opacity: 1;
        }
    </style>
@endsection

@section('customPageJS')
    <script src="https://cdn.tiny.cloud/1/hvvv2mtmnqxowef9qd9wtof7y2pakpckzv6jrthi7m74t45x/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>

    <script>
        tinymce.init({
            selector: '#post_description',
            menubar: false,
            plugins: 'link lists code',
            toolbar: 'undo redo | bold italic | bullist numlist | link | code',

            setup: function(editor) {
                editor.on('change keyup', function() {
                    @this.set('description', editor.getContent());
                });
            },

            init_instance_callback: function(editor) {
                editor.setContent(@this.get('description') || '');
            }
        });
    </script>
@endsection
