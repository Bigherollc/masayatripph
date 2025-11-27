<style>
    trix-editor{
        max-height: 300px;
        overflow-y: scroll;
    }
    trix-editor > ul {
        list-style: circle;
    }
</style>

<div class="card">
    <div class="card-body">
        <div class="row py-3">
            <!-- Accommodation -->
            <div class="col-md-12 pb-3">
                <div class="col-md-12 pb-3">
                    <x-form.tinymce
                        wire:model.lazy="accommodation"
                        id="accommodation"
                        :value="$accommodation"
                        label="Accommodation"
                        />
                </div>
            </div>

            <!-- Transportation -->
            <div class="col-md-12 pb-3">
                <div class="col-md-12 pb-3">
                    <x-form.tinymce
                        wire:model.lazy="transportation"
                        id="transportation"
                        :value="$transportation"
                        label="Transportation"
                    />
                </div>
            </div>

        </div>
    </div>
    <div class="card-footer">
        <div class="mb-0 float-left">
            <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"><i class="fa fa-arrow-left mr-2"></i><span>
                            Back</span></button>
        </div>
        <div class="mb-0 float-right">
            <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                    class="fa fa-arrow-right ml-2"></i></button>
        </div>
    </div>
</div>

