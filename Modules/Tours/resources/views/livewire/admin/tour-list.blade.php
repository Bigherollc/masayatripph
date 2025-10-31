<div class="row">
    <div class="col-md-4 col-12">
        <div class="form-group">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    @php
        $edit = '/admin/tours' .
            ($category ? '/' . $category : '/all-type') .
            ($subCategory ? '/' . $subCategory : '/all-subtype') .
            ($touristType ? '/' . $touristType : '/all-tourist-type');
    @endphp


    <div class="col-12">
        <x-table.datatable
            :edit="$edit.'/'"
            :delete="true"
            :columns="$columns"
            :featured="$featured"
            :manage="'/admin/tours/manage-tour/'"
            :data="$data"/>
    </div>
    <div class="col-12 d-flex justify-content-start mt-3">
        {{ $data->links('livewire::bootstrap') }}
    </div>
</div>
