<div class="row">
    <div class="col">
        <div class="row">
            <div class="col d-flex justify-content-end">
                <form class="d-flex " action="/dashboard/hotels" method="get" id="filterForm">
                    <input type="text" name="dates" id="dates" class="form-control dates rates-filter" value="{{ $dateRange }}">
                </form>
            </div>
        </div>
        <x-dashboard::stat-cards :data="$data['stat_cards']"/>
        <x-dashboard::report-cards :data="$data['report_cards']"/>
        <x-dashboard::sale-card/>
    </div>
</div>
