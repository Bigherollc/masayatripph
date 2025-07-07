@section('customPageCSS')
    @vite(['Modules/Hotels/resources/assets/sass/app.scss'], 'build-hotel')
@endsection

<div >
    <div class="card">
        <div class="card-header">
            <h5>Filter Hotel</h5>
            <small>Select filter button to view results.</small>
        </div>
        <div class="card-body" wire:key="{{now()}}">
            <div class="row">
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label>Search</label>
                        <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control" label="Search" >
                    </div>
                </div>
                <div class="col-md-2">
                    <x-form.selectinput name="status" :options="$statuses" label="Status" />
                </div>
                <div class="col-md-2">
                    <x-form.selectinput name="featured" :options="$featured_statuses" label="Featured" />
                </div>
                <div class="col-md-2">
                    <x-form.selectinput name="perPage" :options="$perPages"  label="Per Page"/>
                </div>
                <div class="col-md-4 d-flex justify-content-center align-items-center">
                    <div class="w-100 mr-2">
                        <x-form.selectinput name="propertyType" :options="$propertyTypes" label="Property Type"  />
                    </div>
                    <div class="d-flex justify-content-center align-items-center">
                        <button wire:click="resetFilter" style="width: 7rem;" class="btn btn-primary">Clear Filter</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-error alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>
    <div class="card">
        <div class="card-header">
            <h5>{{$status ? 'Active' : 'Inactive'}} Hotels</h5>
            <small>Below are the list of hotels.</small>
        </div>
        <div class="card-body">
            <div id="app-hotels">
                <hotel-table 
                    :user="{{ json_encode(Auth::user()) }}" 
                    :hotels="{{ json_encode($data) }}"
                    :columns="{{ json_encode($columns) }}"
                    :user-permissions="{{ json_encode(Auth::user()->userType->userPermission->first()) }}"
                />
            </div>
            {{-- <div>
                {{ $data->links() }}
            </div> --}}
        </div>
    </div>
</div>

@section('customPageJS')
    @vite(['Modules/Hotels/resources/assets/js/app.js'], 'build-hotel')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementsByClassName('close');
            if (button) {
                setTimeout(() => {
                    $(button).click();
                }, 3000);
            }
        });
    </script>
@endsection
