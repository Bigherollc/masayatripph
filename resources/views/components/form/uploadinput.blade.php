<style>
    .upload-box {
        border: 2px dashed #007bff;
        text-align: center;
        position: relative;
        cursor: pointer;
        transition: background-color 0.3s;
        display: flex;
        min-height: 150px;
        padding: 2px;
        width: 100%;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        background-size: contain;
        background-position: center;
        background-repeat: no-repeat;
    }
    .upload-box:hover {
        background-color: rgba(0, 123, 255, 0.1);
    }
    .upload-box input[type="file"] {
        display: none;
    }
    .upload-box i {
        font-size: 20px;
        color: #007bff;
    }
    .upload-box p {
        font-size: 16px;
    }
    .error-message {
        color: red;
        font-size: 14px;
        margin-top: 10px;
    }
</style>

<div class="pb-3">
    @if(isset($label))
        <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif
    <div class="upload-box" id="upload-box"
         onclick="document.getElementById('fileInput').click();"
         style="background-image: url('{{ isset($path) && !empty($path) ? asset('storage-setting/'.$path) : ($image ? $image->temporaryUrl() : '') }}');">
        @if (!$image && empty($path))
            <div id="upload-label">
                <i class="fas fa-plus"></i>
                <p>Click to Upload Image</p>
            </div>
        @endif
        <input type="file" id="fileInput" accept="image/*" wire:model="image" style="display: none;">
    </div>


    @error('image')
    <div class="error-message">{{ $message }}</div>
    @enderror

</div>
