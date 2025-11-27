<div class="row">
    <div class="col-md-4 col-12">
        <div class="form-group">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
    </div>
    <div class="col-md-8 col-12">
        <div class="form-group text-right">
            <button class="btn btn-success" wire:click="fetchExchangeRates" wire:loading.attr="disabled">
                <span wire:loading.remove>Fetch Exchange Rates</span>
                <span wire:loading>Fetching...</span>
            </button>
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('error') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('warning') }}
            </div>
        @endif
    </div>
    <div class="col-12">
        <x-table.datatable
            edit="/preference/currencies/"
            :delete="true"
            :columns="$columns"
            :data="$data"/>
    </div>
    <div class="col-12 d-flex justify-content-between align-items-center mt-3">
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted">Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} results</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per page:</label>
                <select id="perPage" class="form-control form-control-sm" wire:model.live="perPage" style="width: auto;">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            {{ $data->links('livewire::bootstrap') }}
        </div>
    </div>
</div>
