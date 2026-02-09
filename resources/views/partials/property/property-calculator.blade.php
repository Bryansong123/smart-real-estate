  {{-- Mortgage Calculator --}}
           <h5 class="fw-semibold mt-5 mb-3">
    <i class="bi bi-calculator-fill me-2 text-primary"></i>Mortgage Calculator
</h5>



<form id="mortgageCalc" class="row g-4">
    <!-- Row 1: Property Price (readonly) + Loan Amount -->
    <div class="col-md-6">
        <label for="price" class="form-label">Property Price (RM)</label>
        <input type="number" class="form-control" id="price" value="{{ $property->price }}" readonly>
    </div>

    <div class="col-md-6">
        <label for="loan_amount" class="form-label">Loan Amount (RM)</label>
        <input type="number" class="form-control mb-2" id="loan_amount" value="{{ old('loan_amount', $property->price) }}">
        <input type="range" class="form-range" id="loan_slider" min="10000" max="{{ $property->price }}" value="{{ old('loan_amount', $property->price) }}">
    </div>

    <!-- Row 2: Interest Rate + Loan Term -->
    <div class="col-md-6">
        <label for="interest_rate" class="form-label">Interest Rate (%)</label>
        <input type="number" class="form-control mb-2" id="interest_rate" step="0.01" value="4.00" min="0.1" max="10">
        <input type="range" class="form-range" id="interest_slider" min="0.1" max="10" step="0.01" value="4.00">
    </div>

    <div class="col-md-6">
        <label for="loan_term" class="form-label">Loan Term (Years)</label>
        <input type="number" class="form-control mb-2" id="loan_term" value="35" min="1" max="40">
        <input type="range" class="form-range" id="term_slider" min="1" max="40" value="35">
    </div>

    <!-- Output -->
    <div class="col-12">
        <p id="monthlyPayment" class="fw-bold text-primary fs-5 mb-0"></p>
    </div>
</form>

@if(isset($property->url))
    <footer class="sticky-footer bg-light border-top shadow-sm py-2 px-3 d-flex justify-content-between align-items-center">
        <span class="text-muted small">Original Listing:</span>
        <a href="{{ $property->url }}" target="_blank" class="btn btn-primary btn-sm">
            View on EdgeProp
            <i class="bi bi-box-arrow-up-right ms-1"></i>
        </a>
    </footer>
@endif


<script>
document.addEventListener('DOMContentLoaded', () => {
    const priceInput = document.getElementById('price');
    const loanInput = document.getElementById('loan_amount');
    const interestInput = document.getElementById('interest_rate');
    const termInput = document.getElementById('loan_term');

    const loanSlider = document.getElementById('loan_slider');
    const interestSlider = document.getElementById('interest_slider');
    const termSlider = document.getElementById('term_slider');

    const output = document.getElementById('monthlyPayment');

    // Sync sliders with inputs
    loanInput.addEventListener('input', () => loanSlider.value = loanInput.value);
    loanSlider.addEventListener('input', () => loanInput.value = loanSlider.value);

    interestInput.addEventListener('input', () => interestSlider.value = interestInput.value);
    interestSlider.addEventListener('input', () => interestInput.value = interestSlider.value);

    termInput.addEventListener('input', () => termSlider.value = termInput.value);
    termSlider.addEventListener('input', () => termInput.value = termSlider.value);

    // Listen to all changes
    [loanInput, interestInput, termInput, loanSlider, interestSlider, termSlider].forEach(el => {
        el.addEventListener('input', calculate);
    });

    function calculate() {
        const P = parseFloat(loanInput.value);
        const r = parseFloat(interestInput.value) / 100 / 12;
        const n = parseFloat(termInput.value) * 12;

        if (!isNaN(P) && !isNaN(r) && !isNaN(n) && P > 0 && r > 0 && n > 0) {
            const monthly = P * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1);
            output.textContent = 'Monthly Payment: RM ' + monthly.toFixed(2);
        } else {
            output.textContent = '';
        }
    }

    calculate(); // Initial calculation
});
</script>
