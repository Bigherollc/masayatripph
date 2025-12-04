<style>
    /* Overlay */
    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        transition: opacity 0.3s ease;
        opacity: 1;
        z-index: 9999;
    }

    /* Popup Box */
    .popup {
        background-color: white;
        /* max-width: 30rem; */
        /* height: 30rem; */
        /* border-radius: 8px; */
        padding: 1rem;
        position: relative;
        text-align: center;
        z-index: 9999;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Close Button */
    .close-btn {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: none;
        border: none;
        font-size: 1.2rem;
        cursor: pointer;
    }

    /* Fade-out Animation */
    .fade-out {
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .Construction {
        max-height: 15rem;
        width: auto;
    }
</style>

<div class="overlay" id="popupOverlay">
    <div class="popup">
        <button class="close-btn" onclick="closePopup()">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>

        </button>
        <a href="/register">

            <div class="">
                <img src="{{ asset('images/landingAssets/SIGN_UP_POP_UP.png') }}" alt="Construction"
                    class="Construction">.
                {{-- <p class="mt-2 fs-4 text-dark">We are currently building your next travel vacation. <b class="theme">Visit us again</b> for the latest updates.</p> --}}
            </div>
        </a>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const overlay = document.getElementById("popupOverlay");

        // ✅ Check if we are on the homepage
        if (window.location.pathname === "/" || window.location.pathname === "/home") {

            // ✅ Show popup only if not closed before
            if (localStorage.getItem("popupClosed") === "true") {
                overlay.style.display = "none";
            } else {
                overlay.style.display = "flex"; // Ensure it's visible
            }
        } else {
            // Hide popup on all other pages
            overlay.style.display = "none";
        }
    });

    function closePopup() {
        const overlay = document.getElementById("popupOverlay");
        overlay.classList.add("fade-out");
        setTimeout(() => {
            overlay.style.display = "none";

            // ✅ Remember user closed popup
            localStorage.setItem("popupClosed", "true");
        }, 300);
    }
</script>
