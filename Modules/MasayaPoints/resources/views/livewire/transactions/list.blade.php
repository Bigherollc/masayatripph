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
                    <th>From</th>
                    <th>To</th>
                    <th>Description</th>
                    <th>Transaction Date</th>
                </tr>
                </thead>
                <tbody>
                @if(isset($data))
                    @if(count($data) > 0)
                        @foreach($data as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->user->firstName }} {{ $item->user->lastName }}</td>
                                <td>{{ $item->from }} Points</td>
                                <td>{{ $item->to }} Points</td>
                                <td>{{ $item->description }}</td>
                                <td style="vertical-align: top" class="align-top ">{{ $item->created_at->format('M d, Y h:i A') }}</td>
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
