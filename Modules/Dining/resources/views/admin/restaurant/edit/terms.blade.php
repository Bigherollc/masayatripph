<!-- Include Bootstrap Fileinput CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.0.8/css/fileinput.min.css" rel="stylesheet">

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
                <h5>Terms and Conditions</h5>
                {{-- <small>Items with (<span style="color:red">*</span>) are required.</small> --}}
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="card" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="termsAndConditions" class="form-label">Terms and Conditions</label>
                                <div id="editor-container-termsAndConditions" style="height: 300px;">
                                    {!! old('termsAndConditions', $restaurant->termsAndConditions) !!}</div>
                                <textarea name="termsAndConditions" class="form-control required-field d-none" id="termsAndConditions" rows="6">{{ old('termsAndConditions', $restaurant->termsAndConditions) }}</textarea>
                                @error('termsAndConditions')
                                    <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
