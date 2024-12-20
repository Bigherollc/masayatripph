
@inject('masaya', 'App\Services\MasayaServices')
<div class="container-fluid py-6 my-6 d-flex flex-column align-items-center justify-content-center">
    <img src="{{ asset('images/comingsoon.svg') }}" style="width: 18rem;" alt="">
    <div class="fs-1 text-uppercase fw-bold text-dark">{{ $masaya->translate('Coming Soon') }}</div>
    <p class="text-center" style="max-width: 560px">{{ $masaya->translate("Stay tuned! We're working on some amazing new features to enhance your experience. Check back soon to see what's new!") }}</p>
    <a href="/" class="bg-theme px-5 py-2 text-white rounded mb-4 mt-3">{{ $masaya->translate('Home') }}</a>
</div>
