<div>
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="save">
        @csrf

        <div class="form-group">
            <label>Category Name</label>
            <input type="text" wire:model.defer="name" class="form-control" />
            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Slug</label>
            <input type="text" wire:model.defer="slug" class="form-control" />
            @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">{{ $id ? 'Update' : 'Create' }} Post</button>
            <button type="button" wire:click="cancel" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>
