<div class="modal fade" id="masayaPointsConfirmation" tabindex="-1" aria-labelledby="masayaPointsConfirmationLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="masayaPointsConfirmationLabel">{{ $masaya->translate('Insufficient Masaya Points') }}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-dark">
                    {{ $masaya->translate('You don’t have enough points to complete this booking. Your current balance is') }} <b
                        class="theme">{{ number_format(auth()->user()->available_masaya_points ?? 0 )}} Masaya {{ $masaya->translate('Points') }}</b>.
                    <br>
                    <br>
                    {{ $masaya->translate('To continue, please click the button below to buy more points in the Masaya Store, or you may choose to go back and explore other options.') }}
                </p>
            </div>
            <div class="modal-footer">
                <a href="/membership/my-account#masaya-points" target="_blank" class="nir-btn-black">{{ $masaya->translate('Visit Masaya Store') }}</a>
            </div>
        </div>
    </div>
</div>