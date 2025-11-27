<style>
    trix-editor{
        max-height: 300px;
        overflow-y: scroll;
    }
    trix-editor > ul {
        list-style: circle;
    }
</style>

<div class="card p-2">
    <div class="card-body-main">
        <div class="row py-3">
            
            <div class="col-md-12 pb-3">
                <label for="accommodation">Accommodation <small><i>(leave blank if not applicable)</i></small></label>
                @trix(\App\Models\Voucher::class, 'accommodation')
            </div>
            <div class="col-md-12 pb-3">
                <label for="transportation">Tranportation <small><i>(leave blank if not applicable)</i></small></label>
                @trix(\App\Models\Voucher::class, 'transportation')
            </div>
        </div>
    </div>
</div>
