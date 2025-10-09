<div>
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save">
        @csrf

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
            <label>Description</label>
            <div wire:ignore>
                <textarea id="post_description" wire:model.defer="description" class="form-control"></textarea>
            </div>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>



        <div class="form-group">
            <label>Featured</label>
            <input type="checkbox" wire:model.defer="is_featured" />
        </div>

        <div class="form-group">
            <label>Upload Media (Image)</label>
            <input type="file" wire:model="media_file" class="form-control" />
            @error('media_file')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        @if (!empty($media))
            <div class="mt-2">
                <label>Existing Media</label>
                <div class="row">
                    @foreach ($media as $m)
                        <div class="col-md-3">
                            {{-- @if (str_contains($m->media_type, 'image')) --}}
                                <img src="{{ getImageResource($blog->media->first()->file_path) }}" class="img-fluid" />
                            {{-- @else
                                <video controls class="w-100">
                                    <source src="{{ asset('storage/' . $m->file_path) }}" type="{{ $m->media_type }}">
                                </video>
                            @endif --}}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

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
            <button type="submit" class="btn btn-primary">{{ $id ? 'Update' : 'Create' }} Post</button>
            <button type="button" wire:click="cancel" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>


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
                // Fires when typing or changing
                editor.on('change keyup', function() {
                    console.log('✍️ User typing');
                    @this.set('description', editor.getContent());
                });
            },

            // Fires once editor is fully ready
            init_instance_callback: function(editor) {
                console.log('✅ TinyMCE ready');
                editor.setContent(@this.get('description') || '');
            }
        });
    </script>
@endsection
