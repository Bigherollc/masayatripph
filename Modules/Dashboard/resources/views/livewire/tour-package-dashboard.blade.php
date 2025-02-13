<div class="row">
    <div class="col">
        <x-dashboard::stat-cards :data="$data['stat_cards']"/>
        <x-dashboard::report-cards :data="$data['report_cards']"/>
        <x-dashboard::sale-card/>
    </div>
</div>

