<div class="row">
    <?php if(count($data) > 0): ?>
        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border rounded p-3 <?php echo e($voucher->is_fully_used ? 'opacity-50' : ''); ?>" style="border-radius: 12px;">
                    <div class="d-flex">
                        
                        <div class="me-4" style="min-width: 180px; max-width: 200px;">
                            <div class="text-left">
                                <div class="ml-2" style="border: 4px solid #1abc9c; border-radius: 8px; padding: 8px; display: inline-block; width: 140px; height: 140px; display: flex; align-items: center; justify-content: center; background-color: white;">
                                    <?php echo QrCode::format('svg')->size(124)->generate($voucher->unique_identifier); ?>

                                </div>

                                <?php if(!$voucher->is_fully_used): ?>
                                    <button onclick="downloadVoucher('<?php echo e($voucher->id); ?>', '<?php echo e($voucher->restaurant_name ?? 'Restaurant'); ?>', '<?php echo e($voucher->discount ?? 'Discount'); ?>', '<?php echo e($voucher->unique_identifier); ?>')" 
                                       class="btn btn-outline-primary btn-sm mt-2 ml-2" 
                                       style="width: 140px;">
                                        <i class="fa fa-download me-1"></i>Download
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm mt-2 ml-2" disabled style="width: 140px;">
                                        <i class="fa fa-ban me-1"></i>Fully Used
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="flex-grow-1 d-flex flex-column justify-content-start ps-2">
                            <div class="mb-3">
                                <strong style="font-size: 1.1rem;"><?php echo e($voucher->restaurant_name ?? 'Restaurant N/A'); ?></strong><br>
                                <span class="text-muted" style="font-size: 1rem;"><?php echo e($voucher->discount ?? 'Discount'); ?></span>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <div><i class="fa fa-chart-bar me-2 text-primary"></i>Used: <?php echo e($voucher->usage_count ?? 0); ?>/<?php echo e($voucher->usage_limit ?? 1); ?></div>
                                <div><i class="fa fa-clock me-2 text-success"></i><?php echo e($voucher->remaining_usage ?? 1); ?> Remaining</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <div class="col-12 d-flex justify-content-center align-items-center p-5">
            No dining vouchers available.
        </div>
    <?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadVoucher(voucherId, restaurantName, discount, voucherCode) {
    // Debug: Log the parameters to see what's being passed
    console.log('Parameters:', { voucherId, restaurantName, discount, voucherCode });
    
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
            const fileName = `${restaurantName.toLowerCase().replace(/\s+/g, '-')}-voucher-${voucherCode}.png`;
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
</script><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/components/user-dining-vouchers.blade.php ENDPATH**/ ?>