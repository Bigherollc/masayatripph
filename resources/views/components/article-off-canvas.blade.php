<div class="offcanvas offcanvas-end custom-offcanvas" data-bs-scroll="false" tabindex="-1" id="article{{ $articleID }}" aria-labelledby="article{{ $articleID }}Label">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="article{{ $articleID }}Label">{{ $title }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <p class="custom-font-h6 mb-3 text-dark">{{ $description }}</p>
        {{ $slot }}
    </div>
</div>
