<div class="row align-items-center mb-2">
    <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="form-group mb-2" style="flex:1; min-width:220px; max-width:350px;">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
        <div class="form-group mb-2" style="min-width:120px;">
            <select class="form-control" wire:model.lazy="perPage">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-12">
        <x-table.datatable
            edit="/admin/membership/users/"
            :delete="true"
            :columns="$columns"
            :data="$data"/>
    </div>
    <div class="col-12 d-flex justify-content-start mt-3">
        {{ $data->links('livewire::bootstrap') }}
    </div>
</div>
