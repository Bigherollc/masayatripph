{{-- <style>
    #pageLoader {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background-color: white;
        z-index: 9999;
    }
</style>


<div id="pageLoader">
    <div class="h-100 w-100 d-flex justify-content-center align-items-center">
        <img src="{{ asset('customer/images/loader.gif') }}" alt="{{ __('messages.loading') }}" style="max-width: 20rem;">
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const loader = document.getElementById('pageLoader');
        loader.style.display = "flex"; // Show loader while DOM is loading

        window.addEventListener("load", function() {
            loader.style.display = "none"; // Hide loader when page is fully loaded
        });
    });
</script> --}}
