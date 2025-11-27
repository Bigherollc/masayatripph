<style>
    .label.bg-blue {
        background-color: #007bff;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-green {
        background-color: #28a745;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-yellow {
        background-color: #ffc107;
        color: black;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-red {
        background-color: #dc3545;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Contract Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="contract_expiration" class="form-label required">Contract Expiration</label>
                        <input type="date" name="contract_expiration" class="form-control required-field"
                            id="contract_expiration"
                            value="{{ old('contract_expiration', $restaurant->contract_expiration) }}">
                        @error('contract_expiration')
                        <small style="color:red">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label for="contract_file" class="form-label required">Contract File</label>
                        <input type="file" name="contract_file" class="form-control required-field" id="contract_file">
                        @error('contract_file')
                        <small style="color:red">{{ $message }}</small>
                        @enderror
                        <div id="filePreview" class="mt-2">
                            @if($restaurant->contract_file)
                            <strong>Current File:</strong> <a
                                href="{{ asset('storage-setting/' . $restaurant->contract_file) }}" target="_blank">{{
                                $restaurant->contract_file }}</a>
                            @endif
                        </div>
                    </div>
                </div>

                <script>
                    document.getElementById('contract_file').addEventListener('change', function(event) {
                        const file = event.target.files[0];
                        const filePreview = document.getElementById('filePreview');
                        filePreview.innerHTML = '';

                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const preview = document.createElement('div');
                                preview.innerHTML = `<strong>File Preview:</strong> ${file.name}`;
                                filePreview.appendChild(preview);
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                </script>
            </div>
            {{-- <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="contactBack" class="btn btn-primary m-1">
                        <i class="fa fa-arrow-left"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div> --}}
        </div>
    </div>
</div>
