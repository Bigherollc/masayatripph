    <div class="container">
        <h1 class="text-2xl font-bold mb-4">Please select the place of origin</h1>
        <form id="visa-appointment-form" method="POST" action="{{ route('visa.appointment.step') }}">
            @csrf
            <div id="step-content">
                <!-- Step 1 content -->
                <div class="form-group">
                    <label for="origin">Place of Origin</label>
                    <select name="data[origin]" id="origin" class="form-control" required>
                        <option value="PH">Philippines</option>
                        <option value="Bali">Bali</option>
                        <option value="HK">Hong Kong</option>
                    </select>
                </div>
              
            </div>
            <button type="submit" class="btn btn-primary mt-4">Next</button>
        </form>
    </div>