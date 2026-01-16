<style>
    .voucher-info-box {
        background: linear-gradient(to right, #eef2f3, #f5f7fa);
        border: 1px solid #e1e8ed;
        border-left: 5px solid #1abc9c;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }

    .voucher-info-icon {
        font-size: 24px;
        color: #1abc9c;
        margin-right: 15px;
        margin-top: -2px;
    }

    .voucher-info-text {
        color: #5a6b7c;
        font-size: 15px;
        line-height: 1.6;
    }

    .voucher-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        background: #ffffff;
        overflow: hidden;
        height: 100%;
        position: relative;
    }

    .voucher-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .qr-container {
        position: relative;
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 160px;
        height: 160px;
        border: 2px dashed #e9ecef;
    }

    .restaurant-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
        line-height: 1.2;
    }

    .discount-badge {
        display: inline-block;
        background-color: #fff0f6;
        color: #d63384;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 15px;
    }

    .btn-download {
        border-radius: 50px;
        padding: 8px 15px;
        font-weight: 500;
        transition: all 0.2s;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .btn-download:hover {
        background-color: #1abc9c;
        border-color: #1abc9c;
        color: white;
    }

    .voucher-stat {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        color: #6c757d;
        font-size: 0.95rem;
    }

    .voucher-stat i {
        width: 24px;
        text-align: center;
        margin-right: 8px;
    }
</style>

<div class="row">
    <div class="col-12 mb-5">
        <div class="voucher-info-box">
            <div class="voucher-info-icon">
                <i class="fa fa-info-circle"></i>
            </div>
            <div class="voucher-info-text">
                <strong>How to use:</strong> To use a voucher, present its QR code at the restaurant. Please check the
                booking policy if a prior reservation is needed. Booking details will also be sent to your registered
                email address.
            </div>
        </div>
    </div>

    @if (count($data) > 0)
        @foreach ($data as $voucher)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border rounded p-3 {{ $voucher->is_fully_used ? 'opacity-50' : '' }}"
                    style="border-radius: 12px;">
                    <div class="d-flex">
                        {{-- Left Column: QR & Links --}}
                        <div class="me-4" style="min-width: 180px; max-width: 200px;">
                            <div class="text-left">
                                <div class="ml-2"
                                    style="border: 4px solid #1abc9c; border-radius: 8px; padding: 8px; display: inline-block; width: 140px; height: 140px; display: flex; align-items: center; justify-content: center; background-color: white;">
                                    {!! QrCode::format('svg')->size(124)->generate($voucher->unique_identifier) !!}
                                </div>

                                @if (!$voucher->is_fully_used)
                                    <button
                                        onclick="downloadVoucher('{{ $voucher->id }}', '{{ $voucher->restaurant_name ?? 'Restaurant' }}', '{{ $voucher->discount ?? 'Discount' }}', '{{ $voucher->unique_identifier }}')"
                                        class="btn btn-outline-primary btn-sm mt-2 ml-2" style="width: 140px;">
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
                                <strong
                                    style="font-size: 1.1rem;">{{ $voucher->restaurant_name ?? 'Restaurant N/A' }}</strong><br>
                                <span class="text-muted"
                                    style="font-size: 1rem;">{{ $voucher->discount ?? 'Discount' }}</span>
                            </div>
                            <div class="mb-3">
                                Voucher Name: {{ $voucher->voucherRestaurant->name ?? 'N/A' }}
                            </div>
                            <div class="mb-3">
                                Valid Till: {{ $voucher->voucherRestaurant->validity_to ?? 'N/A' }}
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <div><i class="fa fa-chart-bar me-2 text-primary"></i>Used:
                                    {{ $voucher->usage_count ?? 0 }}/{{ $voucher->usage_limit ?? 1 }}</div>
                                <div><i class="fa fa-clock me-2 text-success"></i>{{ $voucher->remaining_usage ?? 1 }}
                                    Remaining</div>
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

{{-- Use qrious library instead - more reliable --}}
<script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    function downloadVoucher(voucherId, restaurantName, discount, voucherCode) {
        // Debug: Log the parameters to see what's being passed
        console.log('Parameters:', {
            voucherId,
            restaurantName,
            discount,
            voucherCode
        });

        // Check if QRious library is loaded
        if (typeof QRious === 'undefined') {
            console.error('QRious library not loaded');
            alert('QR Code library not loaded. Please refresh the page and try again.');
            return;
        }

        // Check if html2canvas library is loaded
        if (typeof html2canvas === 'undefined') {
            console.error('html2canvas library not loaded');
            alert('Image generation library not loaded. Please refresh the page and try again.');
            return;
        }

        try {
            // Create a temporary container for the voucher design
            const tempContainer = document.createElement('div');
            tempContainer.style.position = 'fixed';
            tempContainer.style.top = '-9999px';
            tempContainer.style.left = '-9999px';
            tempContainer.style.width = '400px';
            tempContainer.style.height = '500px';
            tempContainer.style.backgroundColor = 'white';
            tempContainer.style.fontFamily = 'Arial, sans-serif';

            // Generate QR code using QRious library
            const qr = new QRious({
                value: voucherCode,
                size: 280,
                level: 'M'
            });

            const qrCodeDataUrl = qr.toDataURL();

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
                    <img src="${qrCodeDataUrl}" style="width: 280px; height: 280px;" />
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
                const fileName =
                    `${restaurantName.toLowerCase().replace(/\s+/g, '-')}-voucher-${voucherCode}.png`;
                link.download = fileName;
                link.href = canvas.toDataURL('image/png');

                // Trigger download
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                // Clean up
                document.body.removeChild(tempContainer);

                console.log('Voucher downloaded successfully:', fileName);
            }).catch(error => {
                console.error('Error generating voucher image:', error);
                alert('Error generating voucher image. Please try again.');
                document.body.removeChild(tempContainer);
            });

        } catch (error) {
            console.error('Error in downloadVoucher function:', error);
            alert('Error generating voucher. Please try again.');
        }
    }

    // Wait for libraries to load before allowing downloads
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, checking for libraries...');

        // Check if libraries are loaded
        let checkInterval = setInterval(function() {
            if (typeof QRious !== 'undefined' && typeof html2canvas !== 'undefined') {
                console.log('QRious and html2canvas libraries loaded successfully');
                clearInterval(checkInterval);
            }
        }, 100);

        // Stop checking after 10 seconds
        setTimeout(function() {
            clearInterval(checkInterval);
            if (typeof QRious === 'undefined') {
                console.error('QRious library failed to load');
            }
            if (typeof html2canvas === 'undefined') {
                console.error('html2canvas library failed to load');
            }
        }, 10000);
    });
</script>
