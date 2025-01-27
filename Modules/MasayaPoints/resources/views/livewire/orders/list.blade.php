<div class="row">
    
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-12">
        <div class="table-responsive dash-social">
            <table id="hotelTable" class="table">
                <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Points</th>
                    <th>Extra Points</th>
                    <th>Amount Paid</th>
                    <th>Payment Status</th>
                    <th>Order Date</th>
                    <th style="width: 10%">Actions</th>
                </tr>
                </thead>
                <tbody>
                @if(isset($data))
                    @if(count($data) > 0)
                        @foreach($data as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->user->firstName }} {{ $item->user->lastName }}</td>
                                <td>{{ $item->points }}</td>
                                <td>{{ $item->extra_points }}</td>
                                <td>{{ $item->currency.' '.number_format( $item->price, 2) }}</td>
                                <td>{{ $item->status }}</td>
                                <td style="vertical-align: top" class="align-top ">{{ $item->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    <a href="{{'/admin/masaya-points/orders/'.$item[isset($id_key) ? $id_key : 'id'].'/edit'}}">
                                        <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                    </a>
                                    <a href="javascript:void(0);" wire:confirm wire:click="destroy({{ $item['id'] }})">
                                        <i class="fas fa-trash-alt text-danger font-16" title="Delete"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="99" class="py-4 text-center">No data</td>
                        </tr>
                    @endif
                @endif
                </tbody>
            </table>
            <div>
                {{ $data->links() }}
            </div>
        </div>
    </div>
</div>
