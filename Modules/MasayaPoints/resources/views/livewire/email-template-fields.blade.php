@push('css')
<style>
    select {
        font-family: 'FontAwesome', sans-serif;
    }
</style>
@endpush

        <div class="card-body">
            <div class="container">
                <!-- Success Message -->
                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                <!-- Add Field Button -->
                <button 
                    wire:click="addField" 
                    class="btn btn-success my-4"
                >
                    <i class="fas fa-plus"></i> Add New Field
                </button>

                <!-- Fields Repeater -->
                <form wire:submit.prevent="save">
                    <div id="fieldsListWithHandle" class="list-group">
                        @foreach ($fields as $index => $field)
                            <div class="form-group d-flex align-items-center flex-wrap border-bottom pb-3 mb-3" wire:key="field-{{ $index }}" data-id="{{ $index }}">
                                <!-- Drag Handle -->
                                <div class="col-auto d-flex align-items-center px-2">
                                    <i class="fa-solid fa-arrows-up-down" style="cursor: grab; margin-right: 5px;"></i>
                                </div>

                                <!-- Field Name -->
                                <div class="col-sm-12 col-md-4">
                                    <label for="field-name-{{ $index }}">Field Name*</label>
                                    <input
                                        type="text"
                                        id="field-name-{{ $index }}"
                                        wire:model.defer="fields.{{ $index }}.field_name"
                                        placeholder="e.g. Customer Name"
                                        class="form-control"
                                        required
                                    >
                                    @error('fields.'.$index.'.field_name') 
                                        <span class="text-danger">{{ $message }}</span> 
                                    @enderror
                                </div>

                                <!-- Default Value -->
                                <div class="col-sm-12 col-md-4">
                                    <label for="field-default-{{ $index }}">Default Value</label>
                                    <input
                                        type="text"
                                        id="field-default-{{ $index }}"
                                        wire:model.defer="fields.{{ $index }}.default_value"
                                        placeholder="Optional default value"
                                        class="form-control"
                                    >
                                </div>

                                <!-- Shortcode Preview -->
                                <div class="col-sm-12 col-md-3">
                                    <label>Shortcode</label>
                                    <div class="p-2 bg-gray-100 rounded-md text-sm font-mono">
                                        [{{ strtoupper(str_replace(' ', '_', $fields[$index]['field_name'] ?? 'FIELD')) }}]
                                    </div>
                                </div>

                                <!-- Delete Button -->
                                <div class="col-auto">
                                    <label>&nbsp;</label>
                                    <button
                                        type="button"
                                        wire:click="removeField({{ $index }})"
                                        class="btn btn-danger btn-sm"
                                        title="Remove field"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Save Button -->
                    <div class="mt-4">
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Save All Fields
                        </button>
                    </div>
                </form>
            </div>
        </div>

@push('js')
<script src="https://raw.githack.com/SortableJS/Sortable/master/Sortable.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fieldsListWithHandle = document.getElementById('fieldsListWithHandle');
    let isUpdatingFields = false;

    const sortableFields = Sortable.create(fieldsListWithHandle, {
        handle: '.fa-arrows-up-down', // Drag handle
        animation: 150,
        onStart: () => {
            if (isUpdatingFields) {
                sortableFields.option('disabled', true); // Disable dragging
            }
        },
        onEnd: (event) => {
            if (!isUpdatingFields) {
                // Get the new order of the items
                const newOrder = Array.from(fieldsListWithHandle.children).map((child) => child.getAttribute('data-id'));

                // Set the flag to true to indicate the update is in progress
                isUpdatingFields = true;

                // Emit the new order to Livewire
                @this.call('updateFieldsOrder', newOrder).then(() => {
                    // Re-enable dragging after the update is complete
                    isUpdatingFields = false;
                    sortableFields.option('disabled', false); // Enable dragging
                }).catch(() => {
                    // Handle errors and re-enable dragging
                    isUpdatingFields = false;
                    sortableFields.option('disabled', false);
                });
            }
        },
    });
});
</script>
@endpush