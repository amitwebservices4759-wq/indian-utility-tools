
@extends('layouts.app')

@section('title', 'Income Tax Calculator FY 2026-27 - Indian Utility Tools')
@section('description', 'Compare estimated Indian income tax under the Old and New Tax Regimes for tax year 2026-27.')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'Calculators', 'url' => route('calculators.index')],
            ['label' => 'Income Tax Calculator'],
        ]" />

        <x-page-heading
            category="Indian Tax Calculator"
            title="Income Tax Calculator FY 2026-27"
            description="Estimate your income tax liability and compare the Old and New Tax Regimes."
        />

        <div class="tax-calculator-layout">
            <div class="calculator-card">
                <h2>Your Income Details</h2>

                <div class="form-group">
                    <label for="tax-income">Annual Salary Income (₹)</label>
                    <input type="number" id="tax-income" class="form-control" value="1200000" min="0" step="1000">
                </div>

                <div class="form-group">
                    <label for="other-income">Other Normal Income (₹)</label>
                    <input type="number" id="other-income" class="form-control" value="0" min="0" step="1000">
                    <small>For example, taxable interest or other income taxable at normal slab rates.</small>
                </div>

                <div class="form-group">
                    <label for="tax-age">Age Category</label>
                    <select id="tax-age" class="form-control">
                        <option value="below60">Below 60 years</option>
                        <option value="senior">60 to below 80 years</option>
                        <option value="superSenior">80 years or above</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tax-resident">Residential Status</label>
                    <select id="tax-resident" class="form-control">
                        <option value="resident">Resident Individual</option>
                        <option value="nonresident">Non-Resident Individual</option>
                    </select>
                </div>

                <div class="tax-old-inputs">
                    <h3>Old Regime Deductions</h3>
                    <p>Enter your eligible total deductions and exemptions. Do not enter the standard deduction here.</p>

                    <div class="form-group">
                        <label for="old-deductions">Eligible Deductions / Exemptions (₹)</label>
                        <input type="number" id="old-deductions" class="form-control" value="150000" min="0" step="1000">
                    </div>
                </div>

                <button type="button" id="calculate-tax" class="btn btn-primary btn-full">
                    Calculate Income Tax
                </button>

                <p class="calculator-note">
                    This calculator provides an estimate for ordinary slab-rate income. It does not calculate special-rate income, surcharge, advance tax or TDS.
                </p>
            </div>

            <div class="tax-results">
                <div class="tax-result-card">
                    <div class="tax-result-heading">
                        <span>New Tax Regime</span>
                        <strong id="new-tax-total">₹0</strong>
                        <small>Estimated annual tax including 4% cess</small>
                    </div>
                    <div class="tax-result-details">
                        <div><span>Taxable Income</span><strong id="new-taxable">₹0</strong></div>
                        <div><span>Income Tax</span><strong id="new-base-tax">₹0</strong></div>
                        <div><span>Rebate / Marginal Relief</span><strong id="new-rebate">₹0</strong></div>
                        <div><span>Health & Education Cess</span><strong id="new-cess">₹0</strong></div>
                        <div><span>Monthly Tax Estimate</span><strong id="new-monthly">₹0</strong></div>
                    </div>
                </div>

                <div class="tax-result-card">
                    <div class="tax-result-heading old-regime-heading">
                        <span>Old Tax Regime</span>
                        <strong id="old-tax-total">₹0</strong>
                        <small>Estimated annual tax including 4% cess</small>
                    </div>
                    <div class="tax-result-details">
                        <div><span>Taxable Income</span><strong id="old-taxable">₹0</strong></div>
                        <div><span>Income Tax</span><strong id="old-base-tax">₹0</strong></div>
                        <div><span>Rebate</span><strong id="old-rebate">₹0</strong></div>
                        <div><span>Health & Education Cess</span><strong id="old-cess">₹0</strong></div>
                        <div><span>Monthly Tax Estimate</span><strong id="old-monthly">₹0</strong></div>
                    </div>
                </div>

                <div class="tax-recommendation">
                    <span>Lower estimated tax</span>
                    <h3 id="tax-better-regime">Calculate to compare</h3>
                    <p id="tax-savings">Enter your details to compare both regimes.</p>
                </div>

                <div class="salary-result-actions">
                    <button type="button" id="copy-tax" class="btn btn-outline">Copy Result</button>
                    <button type="button" id="print-tax" class="btn btn-outline">Print</button>
                </div>
            </div>
        </div>

        <section class="tool-content-section">
            <h2>New Tax Regime Slabs – Tax Year 2026-27</h2>
            <div class="table-responsive">
                <table class="salary-growth-table">
                    <thead>
                        <tr><th>Taxable Income</th><th>Tax Rate</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Up to ₹4,00,000</td><td>Nil</td></tr>
                        <tr><td>₹4,00,001 – ₹8,00,000</td><td>5%</td></tr>
                        <tr><td>₹8,00,001 – ₹12,00,000</td><td>10%</td></tr>
                        <tr><td>₹12,00,001 – ₹16,00,000</td><td>15%</td></tr>
                        <tr><td>₹16,00,001 – ₹20,00,000</td><td>20%</td></tr>
                        <tr><td>₹20,00,001 – ₹24,00,000</td><td>25%</td></tr>
                        <tr><td>Above ₹24,00,000</td><td>30%</td></tr>
                    </tbody>
                </table>
            </div>

            <h2>Important Notes</h2>
            <ul>
                <li>New Regime standard deduction used: ₹75,000 for salary income.</li>
                <li>Old Regime standard deduction used: ₹50,000 for salary income.</li>
                <li>Old Regime deductions are entered manually and are subject to eligibility and statutory limits.</li>
                <li>New Regime does not use the Old Regime deductions field.</li>
                <li>Eligible resident individuals may receive a rebate and marginal relief under the New Regime.</li>
                <li>Health and Education Cess is calculated at 4% of tax after rebate.</li>
            </ul>

            <h2>Frequently Asked Questions</h2>
            <div class="faq-item">
                <h4>Which tax regime is better?</h4>
                <p>It depends on your salary, eligible deductions and exemptions. Compare both estimates before choosing.</p>
            </div>
            <div class="faq-item">
                <h4>What is standard deduction?</h4>
                <p>It is a fixed deduction from eligible salary income before calculating taxable income.</p>
            </div>
            <div class="faq-item">
                <h4>Does this calculate capital gains tax?</h4>
                <p>No. Capital gains, lottery winnings and other special-rate income are not included in this version.</p>
            </div>
        </section>
    </div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/income-tax-calculator.js') }}"></script>
@endsection
