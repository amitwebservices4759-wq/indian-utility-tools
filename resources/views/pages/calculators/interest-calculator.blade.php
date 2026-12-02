
@extends('layouts.app')

@section('title', 'Simple & Compound Interest Calculator - Indian Utility Tools')
@section('description', 'Calculate simple interest and compound interest with maturity amount and yearly growth breakdown.')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'Calculators', 'url' => route('calculators.index')],
            ['label' => 'Interest Calculator'],
        ]" />

        <x-page-heading
            category="Finance Calculator"
            title="Simple & Compound Interest Calculator"
            description="Calculate interest earned, total maturity amount and year-wise investment growth."
        />

        <div class="salary-calculator-layout">

            <div class="calculator-card">
                <h2>Investment Details</h2>

                <div class="form-group">
                    <label for="interest-type">Interest Type</label>
                    <select id="interest-type" class="form-control">
                        <option value="simple">Simple Interest</option>
                        <option value="compound">Compound Interest</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="principal">Principal Amount (₹)</label>
                    <input type="number" id="principal" class="form-control" value="100000" min="0" step="0.01">
                </div>

                <div class="form-group">
                    <label for="interest-rate">Annual Interest Rate (%)</label>
                    <input type="number" id="interest-rate" class="form-control" value="8" min="0" step="0.01">
                </div>

                <div class="form-group">
                    <label for="interest-time">Time Period (Years)</label>
                    <input type="number" id="interest-time" class="form-control" value="5" min="0" step="0.25">
                </div>

                <div class="form-group" id="frequency-group">
                    <label for="compound-frequency">Compounding Frequency</label>
                    <select id="compound-frequency" class="form-control">
                        <option value="1">Yearly</option>
                        <option value="2">Half-Yearly</option>
                        <option value="4">Quarterly</option>
                        <option value="12" selected>Monthly</option>
                        <option value="365">Daily</option>
                    </select>
                </div>

                <button type="button" id="calculate-interest" class="btn btn-primary btn-full">
                    Calculate Interest
                </button>
            </div>

            <div class="salary-result-card">
                <div class="salary-result-header">
                    <span>Maturity Amount</span>
                    <h2 id="maturity-amount">₹0</h2>
                </div>

                <div class="salary-summary-grid">
                    <div class="salary-summary-item">
                        <span>Principal Amount</span>
                        <strong id="result-principal">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Total Interest</span>
                        <strong id="result-interest">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Interest Rate</span>
                        <strong id="result-rate">0%</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Time Period</span>
                        <strong id="result-time">0 Years</strong>
                    </div>
                </div>

                <h3>Investment Summary</h3>
                <div class="salary-breakdown">
                    <div class="salary-breakdown-row">
                        <span>Invested Amount</span>
                        <strong id="summary-invested">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row">
                        <span>Interest Earned</span>
                        <strong id="summary-earned">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row">
                        <span>Total Value</span>
                        <strong id="summary-total">₹0</strong>
                    </div>
                </div>

                <div class="salary-result-actions">
                    <button type="button" id="copy-interest" class="btn btn-outline">Copy Result</button>
                    <button type="button" id="print-interest" class="btn btn-outline">Print</button>
                </div>
            </div>
        </div>

        <section class="tool-content-section">
            <h2>Year-wise Interest Growth</h2>
            <div class="table-responsive">
                <table class="salary-growth-table">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Opening Amount</th>
                            <th>Interest Earned</th>
                            <th>Closing Amount</th>
                        </tr>
                    </thead>
                    <tbody id="interest-schedule">
                        <tr>
                            <td colspan="4">Enter investment details to calculate growth.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="tool-content-section">
            <h2>Simple Interest vs Compound Interest</h2>
            <p><strong>Simple Interest:</strong> Interest is calculated only on the original principal amount.</p>
            <p><strong>Compound Interest:</strong> Interest is calculated on the principal plus previously accumulated interest.</p>

            <div class="formula-box">
                <strong>Simple Interest = (Principal × Rate × Time) ÷ 100</strong>
            </div>

            <div class="formula-box">
                <strong>Compound Amount = P × (1 + R / (100 × N))<sup>N × T</sup></strong>
            </div>

            <h3>Frequently Asked Questions</h3>

            <div class="faq-item">
                <h4>Which is better: simple or compound interest?</h4>
                <p>Compound interest generally produces higher returns when interest is reinvested over time.</p>
            </div>

            <div class="faq-item">
                <h4>What does compounding frequency mean?</h4>
                <p>It indicates how often interest is added to the principal, such as monthly, quarterly or yearly.</p>
            </div>

            <div class="faq-item">
                <h4>Does this calculator include tax?</h4>
                <p>No. Tax, fees and inflation are not included in these calculations.</p>
            </div>
        </section>
    </div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/interest-calculator.js') }}"></script>
@endsection
