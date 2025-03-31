
<div class="common_QA_section QA_section_heading_custom">
        <div class="QA_table ">
            <!-- table-responsive -->
            <div class="">
                <table class="table Crm_table_active2">
                    <thead>
                    <tr class="font-weight-bold">
                        <th scope="col">SL</th>
                        <th scope="col">Name</th>
                        <th scope="col" class="text-right">Activate</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($gateway_activations as $key => $gateway_activation)
                        <tr wire:key="$key">
                            <td>{{ $key+1 }}</td>
                            <td>
                                {{ strtoupper(str_replace("_"," ",$gateway_activation->method)) }}
                                @if(config('app.sync'))
                                    @if($gateway_activation->method == 'Bkash' || $gateway_activation->method == 'Mercado Pago' || $gateway_activation->method == 'SslCommerz')
                                        <span class="demo_addons">Addon</span>
                                    @endif
                                @endif
                            </td>
                            <td class="text-right">
                                <label class="switch" for="checkbox{{ $gateway_activation->id }}">
                                    <input type="checkbox" id="checkbox{{ $gateway_activation->id }}"
                                           wire:model="activeGateways.{{ $gateway_activation->id }}"
                                           wire:click="activatePaymentMethod({{$gateway_activation->id}})"
                                           @if ($gateway_activation->active_status == 1)
                                               checked
                                           @endif
                                           @if (1===1)
                                               value="{{ $gateway_activation->id }}" class="payment_gateways_activate"
                                           @else
                                               disabled
                                        @endif
                                    >
                                    <div class="slider round"></div>
                                </label>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
