@push('css')
<style>
    select {
        font-family: 'FontAwesome', sans-serif;
    }
</style>
@endpush

<div class="card-body">
    <div class="container">
        <!-- Error Message -->
        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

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
            <div id="fieldsList" class="list-group">
                @foreach ($fields as $index => $field)
                    <div class="form-group d-flex align-items-center flex-wrap border-bottom pb-3 mb-3" wire:key="field-{{ $index }}">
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
                                [{{ strtoupper(str_replace(' ', '_', $field['field_name'] ?? 'FIELD')) }}]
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
@endpush