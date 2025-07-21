@extends(Auth::guard('partner') ? 'dining::layouts.partner-layout' : 'layout')

@section('title', config('app.name') . ' - Restaurant Personnel Management')

@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="{{ Auth::guard('partner') ? 'container' : 'container-fluid' }}">
                @livewire('restaurant-managers::admin.restaurant-personnel-manager')
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Auto-hide flash messages after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endpush
