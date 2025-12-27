
Route::get('/test-success-transportation', function () {
    $transaction = new \App\Models\Transaction();
    $transaction->id = 999;
    $transaction->transactionNumber = 'TEST-TRANS-001';
    $transaction->amountPaid = 1500;
    $transaction->currency = 'PHP';
    $transaction->paymentMethod = 'Credit Card';
    // Use the exact string 'Transportation' if that matches the logic
    $transaction->transactionType = 'Transportation'; 
    $transaction->transportationName = 'Test Van Transfer';
    $transaction->transportationCity = 'Manila';
    $transaction->transportationCountry = 'Philippines';
    $transaction->transportationDate = now();
    $transaction->transportationPax = 2;
    $transaction->hotelId = null; 
    
    $transaction->hotelName = null;
    $transaction->checkIn = null;
    $transaction->desiredDate = null;
    
    // We also need to mock or handle cancellationPolicy if view uses it
    $cancellationPolicy = null;

    return view('checkout::payment-success', compact('transaction', 'cancellationPolicy'));
});
