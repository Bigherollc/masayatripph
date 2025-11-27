<style>
    .language-container {
        max-width: 320px;
        position: fixed;
        bottom: 12px;
        right: 12px;
        z-index: 100;
    }

    .custom-font-h6 {
        font-size: 14px;
    }

    .btn-close {
        width: 10px;
        font-size: 10px;
    }
</style>
<div class="language-container" id="languageContainer">
    <div class="d-flex flex-column bg-white shadow-lg text-dark rounded p-3 border">
        <button type="button" class="ms-auto btn-close" aria-label="Close" onclick="hideContainer()"></button>
        <div class="mt-1">
            <p class="custom-font-h6">Do you prefer to use this language: <strong class="theme" id="userLanguage"></strong>{{' '}}?</p>
            <button class="nir-btn-black" onclick="confirmLanguage()">Yes</button>
        </div>
    </div>
</div>

<script>
    const languageMap = {
        'en': 'English',
        'en-US': 'English (United States)',
        'en-GB': 'English (United Kingdom)',
        'en-PH': 'English (Philippines)',
        'fil': 'Filipino',
        'es': 'Spanish',
        'fr': 'French',
        'de': 'German',
        'it': 'Italian',
        'ja': 'Japanese',
        'ko': 'Korean',
        'zh': 'Chinese',
        'pt': 'Portuguese',
        'ar': 'Arabic',
        'ru': 'Russian',
        'nl': 'Dutch',
        'sv': 'Swedish',
        'no': 'Norwegian',
        'fi': 'Finnish',
        'da': 'Danish',
        'pl': 'Polish',
        'th': 'Thai',
        'vi': 'Vietnamese',
        'tr': 'Turkish',
        'ms': 'Malay',
        'id': 'Indonesian',
        'ro': 'Romanian',
        'cs': 'Czech',
        'bg': 'Bulgarian',
        'hu': 'Hungarian',
        'uk': 'Ukrainian',
        'el': 'Greek',
        // Add more as needed
    };

    // Check if language preference is already saved in sessionStorage
    if (sessionStorage.getItem('languageConfirmed')) {
        document.getElementById("languageContainer").style.display = 'none';
    } else {
        // Get the browser language
        const userLanguageCode = navigator.language || navigator.userLanguage;

        // Get the full language name, falling back to English if not found
        const userLanguageFull = languageMap[userLanguageCode] || languageMap[userLanguageCode.split('-')[0]] || userLanguageCode;

        // Display the language name
        document.getElementById("userLanguage").textContent = userLanguageFull;
    }

    function confirmLanguage() {
        const userLanguageCode = navigator.language || navigator.userLanguage; // Get user language code again

        fetch(`/set-language`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    language: userLanguageCode
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    hideContainer();
                    location.reload();
                } else {
                    alert('Failed to set language');
                }
            })
            .catch(error => console.error('Error:', error));
    }

    function hideContainer() {
        // Hide the container
        document.getElementById("languageContainer").style.display = 'none';
        // Save state in session storage-setting
        sessionStorage.setItem('languageConfirmed', 'true');
    }
</script>
