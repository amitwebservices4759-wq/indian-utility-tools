
@extends('layouts.app')

@section('title', 'Loan Eligibility Calculator - Indian Utility Tools')

@section('description', 'Estimate your loan eligibility based on monthly income, existing EMIs, interest rate and loan tenure.')

@section('content')
<section class="tool-page">
    <div class="container">

    <x-breadcrumb :items="[
        ['label' => 'Calculators', 'url' => route('calculators.index')],
        ['label' => 'Loan Eligibility Calculator']
    ]" />

    <x-page-heading
        category="Finance Calculator"
        title="Loan Eligibility Calculator"
        description="Estimate your loan eligibility using your monthly income, existing EMIs, interest rate and repayment tenure."
    />

    <div class="loan-eligibility-layout">

        <div class="loan-input-card">
            <h2>Enter Your Financial Details</h2>
            <p class="loan-card-description">Provide your monthly income and loan details.</p>

            <div class="loan-field">
                <label for="loan-income">Monthly net income (₹)</label>
                <input type="number" id="loan-income" min="1" step="100" placeholder="e.g. 50000">
            </div>

            <div class="loan-field">
                <label for="loan-existing-emi">Existing monthly EMIs (₹)</label>
                <input type="number" id="loan-existing-emi" min="0" step="100" value="0">
                <small>Total EMI payments for your existing loans.</small>
            </div>

            <div class="loan-field">
                <label for="loan-foir">Maximum EMI-to-income ratio (%)</label>
                <select id="loan-foir">
                    <option value="40">40%</option>
                    <option value="45">45%</option>
                    <option value="50" selected>50%</option>
                    <option value="55">55%</option>
                    <option value="60">60%</option>
                    <option value="65">65%</option>
                    <option value="70">70%</option>
                </select>
                <small>This is an assumption for estimation. Actual lender limits vary.</small>
            </div>

            <div class="loan-field">
                <label for="loan-interest">Annual interest rate (%)</label>
                <input type="number" id="loan-interest" min="0" max="100" step="0.01" value="9">
            </div>

            <div class="loan-field">
                <label for="loan-tenure">Loan tenure (years)</label>
                <input type="number" id="loan-tenure" min="1" max="40" step="1" value="20">
            </div>

            <div class="loan-field">
                <label for="loan-requested">Loan amount you want (₹) <span>Optional</span></label>
                <input type="number" id="loan-requested" min="0" step="1000" placeholder="e.g. 2500000">
            </div>

            <button type="button" id="loan-calculate" class="loan-calculate-btn">
                Calculate Loan Eligibility
            </button>

            <button type="button" id="loan-reset" class="loan-reset-btn">
                Reset
            </button>

            <p id="loan-error" class="loan-error" role="alert"></p>
        </div>

        <div class="loan-result-card" id="loan-result" aria-live="polite">

            <div class="loan-empty-result">
                <div class="loan-empty-icon">₹</div>
                <h2>Your Loan Eligibility</h2>
                <p>Enter your details to estimate your maximum eligible loan amount.</p>
            </div>

            <div id="loan-result-content" hidden>
                <span class="loan-result-label">Estimated maximum loan amount</span>
                <div class="loan-amount" id="loan-max-amount">₹0</div>
                <span class="loan-result-status" id="loan-status">Estimated eligibility</span>

                <div class="loan-result-grid">
                    <div>
                        <span>Maximum eligible EMI</span>
                        <strong id="loan-max-emi">₹0</strong>
                    </div>
                    <div>
                        <span>Existing EMI</span>
                        <strong id="loan-current-emi">₹0</strong>
                    </div>
                    <div>
                        <span>Remaining EMI capacity</span>
                        <strong id="loan-remaining-emi">₹0</strong>
                    </div>
                    <div>
                        <span>Requested loan EMI</span>
                        <strong id="loan-requested-emi">Not entered</strong>
                    </div>
                </div>

                <div class="loan-request-status" id="loan-request-status" hidden></div>

                <div class="loan-result-summary">
                    <h3>Calculation summary</h3>
                    <div>
                        <span>Monthly net income</span>
                        <strong id="loan-summary-income">₹0</strong>
                    </div>
                    <div>
                        <span>Maximum EMI ratio</span>
                        <strong id="loan-summary-foir">0%</strong>
                    </div>
                    <div>
                        <span>Interest rate</span>
                        <strong id="loan-summary-interest">0%</strong>
                    </div>
                    <div>
                        <span>Loan tenure</span>
                        <strong id="loan-summary-tenure">0 years</strong>
                    </div>
                </div>

                <div class="loan-result-actions">
                    <button type="button" id="loan-copy">Copy Result</button>
                    <button type="button" id="loan-print">Print</button>
                </div>
            </div>
        </div>
    </div>
</section>    

    <section class="loan-information">
        <h2>How is loan eligibility calculated?</h2>
        <p>This calculator uses an assumed Fixed Obligation to Income Ratio (FOIR) to estimate how much of your monthly income can be used for loan repayments.</p>

        <div class="loan-formula">
            <strong>Maximum eligible EMI</strong>
            <span>(Monthly income × FOIR) − Existing EMIs</span>
        </div>

        <p>The estimated loan amount is then calculated using the standard reducing-balance loan formula based on the interest rate and tenure.</p>

        <div class="loan-formula">
            <strong>Loan amount</strong>
            <span>EMI × [1 − (1 + monthly rate)<sup>−number of months</sup>] ÷ monthly rate</span>
        </div>

        <h2>Factors affecting loan eligibility</h2>
        <ul>
            <li>Monthly net income and employment stability.</li>
            <li>Existing loans and monthly EMI commitments.</li>
            <li>Credit history and credit score.</li>
            <li>Interest rate and repayment tenure.</li>
            <li>Age, loan type and lender-specific policies.</li>
        </ul>

        <h2>Frequently asked questions</h2>

        <h3>What is FOIR?</h3>
        <p>FOIR is the proportion of monthly income committed to fixed obligations, including loan EMIs. Lenders may use different limits depending on the applicant and loan product.</p>

        <h3>Does this calculator guarantee loan approval?</h3>
        <p>No. It provides an estimate only. The lender makes the final decision after reviewing documents, credit history and its own eligibility criteria.</p>

        <h3>Can I improve my loan eligibility?</h3>
        <p>Reducing existing debt, improving repayment history, increasing documented income or applying for a suitable tenure may improve the estimated eligibility. The lender's assessment still applies.</p>
    </section>

</div>
@endsection

@section('scripts')
<script src="{{ asset('js/loan-eligibility-calculator.js') }}"></script>
@endsection
