<div class="row">
    @if(count($data) > 0)
        @foreach($data as $voucher)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border rounded p-3 {{ $voucher->is_fully_used ? 'opacity-50' : '' }}" style="border-radius: 12px;">
                    <div class="d-flex">
                        {{-- Left Column: QR & Links --}}
                        <div class="me-4" style="min-width: 180px; max-width: 200px;">
                            <div class="text-left">
                                <div class="ml-2" style="border: 4px solid #1abc9c; border-radius: 8px; padding: 8px; display: inline-block; width: 140px; height: 140px; display: flex; align-items: center; justify-content: center; background-color: white;">
                                    {!! QrCode::format('svg')->size(124)->generate($voucher->unique_identifier) !!}
                                </div>

                                @if(!$voucher->is_fully_used)
                                    <button onclick="downloadVoucher('{{ $voucher->id }}', '{{ $voucher->restaurant_name ?? 'Restaurant' }}', '{{ $voucher->discount ?? 'Discount' }}', '{{ $voucher->unique_identifier }}')" 
                                       class="btn btn-outline-primary btn-sm mt-2 ml-2" 
                                       style="width: 140px;">
                                        <i class="fa fa-download me-1"></i>Download
                                    </button>
                                @else
                                    <button class="btn btn-secondary btn-sm mt-2 ml-2" disabled style="width: 140px;">
                                        <i class="fa fa-ban me-1"></i>Fully Used
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Right Column: Voucher Info --}}
                        <div class="flex-grow-1 d-flex flex-column justify-content-start ps-2">
                            <div class="mb-3">
                                <strong style="font-size: 1.1rem;">{{ $voucher->restaurant_name ?? 'Restaurant N/A' }}</strong><br>
                                <span class="text-muted" style="font-size: 1rem;">{{ $voucher->discount ?? 'Discount' }}</span>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <div><i class="fa fa-chart-bar me-2 text-primary"></i>Used: {{ $voucher->usage_count ?? 0 }}/{{ $voucher->usage_limit ?? 1 }}</div>
                                <div><i class="fa fa-clock me-2 text-success"></i>{{ $voucher->remaining_usage ?? 1 }} Remaining</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12 d-flex justify-content-center align-items-center p-5">
            No dining vouchers available.
        </div>
    @endif
</div>

{{-- Add this script at the bottom of the file --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadVoucher(voucherId, restaurantName, discount, voucherCode) {
    // Debug: Log the parameters to see what's being passed
    console.log('Parameters:', { voucherId, restaurantName, discount, voucherCode });
    
    // Create a temporary container for the voucher design
    const tempContainer = document.createElement('div');
    tempContainer.style.position = 'fixed';
    tempContainer.style.top = '-9999px';
    tempContainer.style.left = '-9999px';
    tempContainer.style.width = '400px';
    tempContainer.style.height = '500px';
    tempContainer.style.backgroundColor = 'white';
    tempContainer.style.fontFamily = 'Arial, sans-serif';
    
    // Generate QR code SVG
    const qrCodeSvg = `{!! QrCode::format('svg')->size(280)->generate('PLACEHOLDER_CODE') !!}`.replace('PLACEHOLDER_CODE', voucherCode);
    
    tempContainer.innerHTML = `
        <div style="
            width: 400px;
            height: 500px;
            background: white;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 15px;
        ">
            <div style="
                width: 280px;
                height: 280px;
                margin-bottom: 30px;
                padding: 10px;
                background: white;
                display: flex;
                align-items: center;
                justify-content: center;
            ">
                ${qrCodeSvg}
            </div>
            
            <div style="text-align: center; width: 100%;">
                <div style="
                    font-size: 24px; 
                    font-weight: bold; 
                    color: #212529; 
                    margin-bottom: 10px;
                    line-height: 1.2;
                    word-wrap: break-word;
                ">
                    ${restaurantName || 'Restaurant Name'}
                </div>
                <div style="
                    font-size: 18px; 
                    color: #6c757d; 
                    font-weight: 500;
                    word-wrap: break-word;
                ">
                    ${discount || 'No Discount'}
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(tempContainer);
    
    // Generate and download the image
    html2canvas(tempContainer, {
        backgroundColor: '#ffffff',
        scale: 2,
        useCORS: true,
        allowTaint: true,
        width: 400,
        height: 500
    }).then(canvas => {
        // Create download link
        const link = document.createElement('a');
        link.download = `${restaurantName.toLowerCase().replace(/\s+/g, '-')}-voucher-${voucherCode}.png`;
        link.href = canvas.toDataURL('image/png');
        
        // Trigger download
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Clean up
        document.body.removeChild(tempContainer);
    }).catch(error => {
        console.error('Error generating voucher image:', error);
        alert('Error generating voucher image. Please try again.');
        document.body.removeChild(tempContainer);
    });
}
</script>