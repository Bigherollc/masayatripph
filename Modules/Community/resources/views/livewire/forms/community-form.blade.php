<div>
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save">
        @csrf

        <div class="form-group">
            <label>Title</label>
            <input type="text" wire:model.defer="title" class="form-control" />
            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <div wire:ignore>
                <textarea id="post_description" wire:model.defer="description" class="form-control"></textarea>
            </div>
            @error('description') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Category</label>
            <select wire:model.defer="category_id" class="form-control">
                <option value="">Select Category</option>
                @foreach($category_list as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Status</label>
            <select wire:model.defer="status" class="form-control">
                @foreach($status_list as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>City</label>
            <input type="text" wire:model.defer="city" class="form-control" />
            @error('city') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Country</label>
            <input type="text" wire:model.defer="country" class="form-control" />
            @error('country') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Featured</label>
            <input type="checkbox" wire:model.defer="is_featured" />
        </div>

        <div class="form-group">
            <label>Upload Media (Images/Videos)</label>
            <input type="file" wire:model="media_files" multiple class="form-control" />
            @error('media_files.*') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        @if(!empty($media))
            <div class="mt-2">
                <label>Existing Media</label>
                <div class="row">
                    @foreach($media as $m)
                        <div class="col-md-3">
                            @if(str_contains($m->media_type, 'image'))
                                <img src="{{ asset('storage/'.$m->file_path) }}" class="img-fluid" />
                            @else
                                <video controls class="w-100">
                                    <source src="{{ asset('storage/'.$m->file_path) }}" type="{{ $m->media_type }}">
                                </video>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">{{ $id ? 'Update' : 'Create' }} Post</button>
            <button type="button" wire:click="cancel" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>


@section('customPageJS')
<script src="https://cdn.tiny.cloud/1/hvvv2mtmnqxowef9qd9wtof7y2pakpckzv6jrthi7m74t45x/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    tinymce.init({
        selector: 'textarea#post_description',
        // other TinyMCE configurations
        setup: function (editor) {
            editor.on('init', function () {
                // Manually set the initial content from the Livewire property
                // This is crucial for both create and edit scenarios
                editor.setContent(@this.get('description') || '');
            });

            editor.on('change', function () {
                // Sync the editor's content back to the Livewire property on change
                @this.set('description', editor.getContent());
            });
        }
    });
</script>
@endsection
