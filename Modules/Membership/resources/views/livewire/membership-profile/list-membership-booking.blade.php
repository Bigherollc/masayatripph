<div class="row">
    <div class="col-12 mb-8">
        <div class="fs-5  text-dark">
           Manage Bookings
        </div>
        <p style="max-width: 50rem">Manage your hotel reservations and tour bookings all in one place for a seamless experience.</p>
    </div>
    <div class="col-md-4 col-12 mb-4">
        <div class="form-group">
            <x-form.textinput  name="search" placeholder="Serach"/>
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
            edit="/admin/membership/plan/"
            id_key="membership_plan.id"
            :delete="true"
            :columns="$columns"
            :data="$data"/>

    </div>
</div>
