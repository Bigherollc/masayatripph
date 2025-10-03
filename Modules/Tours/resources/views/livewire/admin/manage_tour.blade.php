<div class="container">
    {{-- Bulk Update Section --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Bulk Update</h5>
            <small>
                <ul>
                    <li>If no days are selected → updates apply to <strong>all dates</strong>.</li>
                    <li>If days are selected → updates apply only to those days (others remain unchanged).</li>
                    <li>Selling price and points auto-calculate when contract price / markup change.</li>
                </ul>
            </small>

            {{-- Flash Messages --}}
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session()->has('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session()->has('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Date Range Picker --}}
            <div class="col d-flex gap-2 mb-3">
                <div class="flex-grow-1">
                    <input type="text" id="dateRange" class="form-control" placeholder="Select Date Range" readonly
                        wire:model="dateRange">
                </div>
                <button class="btn btn-primary" wire:click="changeDateRange" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="changeDateRange">Apply Range</span>
                    <span wire:loading wire:target="changeDateRange">
                        <i class="fa fa-spinner fa-spin"></i> Applying...
                    </span>
                </button>
            </div>

            {{-- Day Buttons --}}
            <div class="row mb-3">
                @foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                    <div class="col">
                        <button type="button"
                            class="btn btn-sm w-100 {{ in_array($day, $selectedDays) ? 'btn-primary' : 'btn-outline-primary' }}"
                            wire:click="toggleDay('{{ $day }}')">
                            {{ $day }}
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- Selected Days Info --}}
            @if (count($selectedDays) > 0)
                <div class="alert alert-info mb-3">
                    <strong>Selected Days:</strong> {{ implode(', ', $selectedDays) }}
                </div>
            @endif

            <div class="row mb-3">
                <div class="col">
                    <select wire:model="currency" class="form-control">
                        <option value="" selected>Currency</option>
                        @foreach ($currencies as $item)
                            <option value="{{ $item->code }}">{{ $item->code }}</option>
                        @endforeach
                    </select>
                    @error('currency')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col">
                    <input type="number" id="contractPrice" wire:model="contractPrice" class="form-control"
                        placeholder="Contract Price">
                </div>

                <div class="col">
                    <input type="number" id="markupPercentage" wire:model="markupPercentage" class="form-control"
                        placeholder="Markup %">
                </div>

                <div class="col">
                    <input type="number" id="sellingPrice" wire:model="sellingPrice" class="form-control"
                        placeholder="Selling Price">
                </div>

                <div class="col">
                    <input type="number" id="points" readonly wire:model="points" class="form-control"
                        placeholder="Points">
                </div>

                <div class="col">
                    <input type="number" wire:model="availability" class="form-control" placeholder="Availability">
                </div>

                <div class="col">
                    <button class="btn btn-primary w-100" wire:click="bulkUpdate" wire:loading.attr="disabled"
                        wire:target="bulkUpdate">
                        <span wire:loading.remove wire:target="bulkUpdate">Update</span>
                        <span wire:loading wire:target="bulkUpdate">
                            <i class="fa fa-spinner fa-spin"></i> Updating...
                        </span>
                    </button>
                </div>
            </div>



        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $tour->voucher->voucherName ?? 'Tour Rates' }}</h5>
            <small>
                <ul>
                    <li>Selling Price should be greater than or equal to the minimum rate.</li>
                    <li>N/A - means price is not yet set.</li>
                    <li>Editing selling price will auto-calculate points and vice versa.</li>
                </ul>
            </small>

            <div class="row mb-2 mt-3 align-items-center">
                <div class="col-6 d-flex gap-2">
                    <span class="form-control">
                        {{ $dateTableStart->format('d M Y') }} - {{ $dateTableEnd->format('d M Y') }}
                    </span>
                </div>
                <div class="col d-flex gap-2 justify-content-end">
                    @if ($editMode)
                        <button class="btn btn-success" wire:click="saveUpdates" wire:loading.attr="disabled"
                            wire:target="saveUpdates">
                            <span wire:loading.remove wire:target="saveUpdates">Save All</span>
                            <span wire:loading wire:target="saveUpdates">
                                <i class="fa fa-spinner fa-spin"></i> Saving...
                            </span>
                        </button>
                        <button class="btn btn-secondary" wire:click="cancelEdit">Cancel</button>
                    @else
                        <button class="btn btn-secondary" wire:click="toggleEdit">Edit Table</button>
                    @endif
                </div>
            </div>

            <div style="overflow:auto;">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:15%">
                                <button class="btn btn-default" wire:click="scrollDates('left')">
                                    <i class="fa fa-chevron-left"></i>
                                </button>
                                <button class="btn btn-default">
                                    <i class="fa fa-calendar"></i>
                                </button>
                                <button class="btn btn-default" wire:click="scrollDates('right')">
                                    <i class="fa fa-chevron-right"></i>
                                </button>
                            </th>
                            @foreach ($dates as $dateItem)
                                <th style="min-width:5rem;">
                                    <div class="text-center">
                                        <small
                                            class="text-muted fw-bold">{{ \Carbon\Carbon::parse($dateItem)->format('D') }}</small>
                                        <p class="fw-bold">{{ \Carbon\Carbon::parse($dateItem)->format('M d') }}</p>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @if ($editMode)
                            {{-- Edit Mode with all fields --}}
                            <tr>
                                <td class="fw-bold bg-light">Currency</td>
                                @foreach ($rates as $index => $rate)
                                    <td class="text-center">
                                        <select wire:model="rates.{{ $index }}.currency"
                                            class="form-control form-control-sm"
                                            wire:change="updateRate({{ $index }})">
                                            <option value="">Select</option>
                                            @foreach ($currencies as $currencyItem)
                                                <option value="{{ $currencyItem->code }}">{{ $currencyItem->code }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Contract Price</td>
                                @foreach ($rates as $index => $rate)
                                    <td class="text-center">
                                        <input type="number" wire:model="rates.{{ $index }}.contract_price"
                                            class="form-control form-control-sm"
                                            wire:change="updateRate({{ $index }})" placeholder="0.00">
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Markup %</td>
                                @foreach ($rates as $index => $rate)
                                    <td class="text-center">
                                        <input type="number"
                                            wire:model="rates.{{ $index }}.markup_percentage"
                                            class="form-control form-control-sm"
                                            wire:change="updateRate({{ $index }})" placeholder="0.00">
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Selling Price</td>
                                @foreach ($rates as $index => $rate)
                                    <td class="text-center">
                                        <input type="number" wire:model="rates.{{ $index }}.selling_price"
                                            class="form-control form-control-sm"
                                            wire:change="updateRate({{ $index }})" placeholder="0.00">
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Points</td>
                                @foreach ($rates as $index => $rate)
                                    <td class="text-center">
                                        <input type="number" wire:model="rates.{{ $index }}.points"
                                            class="form-control form-control-sm" readonly placeholder="0">
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Availability</td>
                                @foreach ($rates as $index => $rate)
                                    <td class="text-center">
                                        <input type="number" wire:model="rates.{{ $index }}.availability"
                                            class="form-control form-control-sm"
                                            wire:change="updateRate({{ $index }})" placeholder="0">
                                    </td>
                                @endforeach
                            </tr>
                        @else
                            {{-- View Mode --}}
                            <tr>
                                <td class="fw-bold bg-light">Currency</td>
                                @foreach ($rates as $rate)
                                    <td class="text-center">
                                        <p class="mb-0">{{ $rate['currency'] ?? 'N/A' }}</p>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Contract Price</td>
                                @foreach ($rates as $rate)
                                    <td class="text-center">
                                        <p class="mb-0">
                                            {{ $rate['contract_price'] ? number_format($rate['contract_price'], 2) : 'N/A' }}
                                        </p>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Markup %</td>
                                @foreach ($rates as $rate)
                                    <td class="text-center">
                                        <p class="mb-0">
                                            {{ $rate['markup_percentage'] ? $rate['markup_percentage'] . '%' : 'N/A' }}
                                        </p>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Selling Price</td>
                                @foreach ($rates as $rate)
                                    <td class="text-center">
                                        <p class="mb-0">
                                            {{ $rate['selling_price'] ? number_format($rate['selling_price'], 2) : 'N/A' }}
                                        </p>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Points</td>
                                @foreach ($rates as $rate)
                                    <td class="text-center">
                                        <p class="mb-0">{{ $rate['points'] ?? 'N/A' }}</p>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold bg-light">Availability</td>
                                @foreach ($rates as $rate)
                                    <td class="text-center">
                                        <p class="mb-0">{{ $rate['availability'] ?? 'N/A' }}</p>
                                    </td>
                                @endforeach
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


@section('customPageCSS')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('customPageJS')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $('#dateRange').daterangepicker({
            autoApply: false,
            showDropdowns: true,
            locale: {
                format: 'DD MMM YYYY',
                cancelLabel: 'Clear'
            },
            opens: 'center',
            drops: 'down'
        });

        $('#dateRange').on('apply.daterangepicker', function(ev, picker) {
            @this.set('dateRange', picker.startDate.format('DD MMM YYYY') + ' - ' + picker.endDate
                .format('DD MMM YYYY'));
            // Auto-apply the range
            setTimeout(() => {
                @this.call('changeDateRange');
            }, 100);
        });

        $('#dateRange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            @this.set('dateRange', '');
        });

        // Cleanup on component unmount
        document.addEventListener('livewire:unload', function() {
            if ($('#dateRange').data('daterangepicker')) {
                $('#dateRange').daterangepicker('destroy');
            }
        });

        function recalculateSellingPriceAndPoints(contractPrice, markupPercentage) {
            contractPrice = parseFloat(contractPrice) || 0;
            markupPercentage = parseFloat(markupPercentage) || 0;

            let sellingPrice = contractPrice;
            let points = null;

            if (markupPercentage > 0) {
                sellingPrice = contractPrice * (1 + markupPercentage / 100);
                sellingPrice = parseFloat(sellingPrice.toFixed(2));
                points = Math.round(sellingPrice / 1.2); // formula for points
            }

            return {
                sellingPrice,
                points
            };
        }

        function setupRecalculation() {
            const contractInput = document.getElementById("contractPrice");
            const markupInput = document.getElementById("markupPercentage");
            const sellingPriceInput = document.getElementById("sellingPrice");
            const pointsInput = document.getElementById("points");

            function updateValues() {
                const contractPrice = contractInput.value;
                const markupPercentage = markupInput.value;

                const result = recalculateSellingPriceAndPoints(contractPrice, markupPercentage);

                sellingPriceInput.value = result.sellingPrice;
                pointsInput.value = result.points;

                // Sync with Livewire properties
                @this.set('sellingPrice', result.sellingPrice);
                @this.set('points', result.points);
            }

            if (contractInput) {
                contractInput.addEventListener("input", updateValues);
            }
            if (markupInput) {
                markupInput.addEventListener("input", updateValues);
            }
        }

        document.addEventListener("DOMContentLoaded", setupRecalculation);
    </script>
    </script>
@endsection
