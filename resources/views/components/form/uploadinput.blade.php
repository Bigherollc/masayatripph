<style>
    .upload-box {
        border: 2px dashed #007bff;
        text-align: center;
        position: relative;
        cursor: pointer;
        transition: background-color 0.3s;
        display: flex;
        height: 150px;
        padding: 2px;
        width: 250px;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        background-size: contain; /* Ensure the image covers the box */
        background-position: center; /* Center the background image */
    }
    .upload-box:hover {
        background-color: rgba(0, 123, 255, 0.1); /* Slight hover effect */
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

<div class="upload-box" id="upload-box" onclick="document.getElementById('fileInput').click();">
   <div id="upload-label">
       <i class="fas fa-plus"></i>
       <p>{{ $placeholder ?? 'Click to Upload Image' }}</p>
   </div>
    <input type="file" id="fileInput" accept="image/*"
           name="{{ $name }}"
           wire:model="{{ $name }}" onchange="validateFile(event)">
</div>
<div class="error-message" id="errorMessage"></div>

<script>
    const maxSize = 2 * 1024 * 1024;

    function validateFile(event) {
        const file = event.target.files[0];
        const errorMessageElement = document.getElementById('errorMessage');
        const uploadBox = document.getElementById('upload-box');
        const uploadLabel = document.getElementById('upload-label');

        // Clear previous error messages
        errorMessageElement.textContent = '';

        if (file) {
            if (file.size > maxSize) {
                errorMessageElement.textContent = "File size exceeds 2MB limit.";
                event.target.value = '';  // Clear the input if file is too large
                uploadBox.style.backgroundImage = ''; // Remove background image
            } else {
                // File is valid, set the background image
                const reader = new FileReader();
                reader.onload = function(e) {
                    uploadLabel.style.display = 'none'
                    uploadBox.style.backgroundImage = `url(${e.target.result})`; // Set the background image
                };
                reader.readAsDataURL(file);
            }
        }
    }
</script>
