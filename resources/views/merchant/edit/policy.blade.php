<style>
    trix-editor{
        max-height: 300px;
        overflow-y: scroll;
    }
    trix-editor > ul {
        list-style: circle;
    }
</style>
<div class="row">
    <div class="col-sm-12 ">
        <div class="card p-2">
            <div class="card-body-main">
                <div class="row py-3">
                <div class="col-md-12 pb-3">
                    <label for="">Terms and Condtitions</label>
                    @trix(\App\Models\Merchant::class, 'termsAndConditions')
                    @error('termsAndConditions')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
