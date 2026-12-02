
@extends('layouts.app')

@section('title', 'SIP Calculator - Indian Utility Tools')
@section('description', 'Calculate your SIP investment returns, total invested amount and estimated mutual fund maturity value.')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'Calculators', 'url' => route('calculators.index')],
            ['label' => 'SIP Calculator'],
        ]" />

        <x-page-heading
            category="Investment Calculator"
            title="SIP Calculator"
            description="Estimate how your monthly mutual fund investment may grow over time with the power of compounding."
        />

        <div class="salary-calculator-layout sip-calculator-layout">

            <div class="calculator-card">
                <h2>Investment Details</h2>

                <div class="form-group">
                    <label for="sip-monthly">Monthly Investment (₹)</label>
                    <input type="number" id="sip-monthly" class="form-control"
                           min="1" step="500" value="5000">
                </div>

                <div class="form-group">
                    <label for="sip-return">Expected Annual Return (%)</label>
                    <input type="number" id="sip-return" class="form-control"
                           min="0" max="100" step="0.5" value="12">
                </div>

                <div class="form-group">
                    <label for="sip-years">Investment Duration (Years)</label>
                    <input type="number" id="sip-years" class="form-control"
                           min="1" max="50" step="1" value="10">
                </div>

                <button type="button" id="calculate-sip" class="btn btn-primary btn-full">
                    Calculate SIP Returns
                </button>

                <p class="calculator-note">
                    This is an illustration based on a fixed assumed return. Mutual fund returns are market-linked and not guaranteed.
                </p>
            </div>

            <div class="salary-result-card">
                <div class="salary-result-header sip-result-header">
                    <span>Estimated Maturity Value</span>
                    <h2 id="sip-maturity">₹0</h2>
                </div>

                <div class="salary-summary-grid">
                    <div class="salary-summary-item">
                        <span>Total Invested</span>
                        <strong id="sip-invested">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Estimated Returns</span>
                        <strong id="sip-returns">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Monthly SIP</span>
                        <strong id="sip-monthly-result">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Investment Period</span>
                        <strong id="sip-duration">0 Years</strong>
                    </div>
                </div>

                <h3>Investment Breakdown</h3>

                <div class="sip-breakdown-bar">
                    <div class="sip-invested-bar" id="sip-invested-bar"></div>
                    <div class="sip-return-bar" id="sip-return-bar"></div>
                </div>

                <div class="sip-legend">
                    <span><i class="sip-dot invested-dot"></i> Invested Amount</span>
                    <span><i class="sip-dot returns-dot"></i> Estimated Returns</span>
                </div>

                <div class="salary-breakdown">
                    <div class="salary-breakdown-row">
                        <span>Total Investment</span>
                        <strong id="sip-summary-invested">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row">
                        <span>Wealth Gained</span>
                        <strong id="sip-summary-returns">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row">
                        <span>Total Value</span>
                        <strong id="sip-summary-total">₹0</strong>
                    </div>
                </div>

                <div class="salary-result-actions">
                    <button type="button" id="copy-sip" class="btn btn-outline">Copy Result</button>
                    <button type="button" id="print-sip" class="btn btn-outline">Print</button>
                </div>
            </div>
        </div>

        <section class="tool-content-section">
            <h2>Year-wise SIP Growth</h2>

            <div class="table-responsive">
                <table class="salary-growth-table">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Invested Amount</th>
                            <th>Estimated Returns</th>
                            <th>Total Value</th>
                        </tr>
                    </thead>
                    <tbody id="sip-schedule">
                        <tr>
                            <td colspan="4">Enter your investment details to see the growth schedule.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="tool-content-section">
            <h2>How does a SIP calculator work?</h2>
            <p>A Systematic Investment Plan (SIP) allows you to invest a fixed amount at regular intervals, usually monthly, into a mutual fund.</p>

            <div class="formula-box">
                <strong>FV = P × [((1 + r)<sup>n</sup> − 1) / r] × (1 + r)</strong>
            </div>

            <p>Where:</p>
            <ul>
                <li><strong>FV:</strong> Estimated future value.</li>
                <li><strong>P:</strong> Monthly investment amount.</li>
                <li><strong>r:</strong> Monthly rate of return (annual rate divided by 12).</li>
                <li><strong>n:</strong> Total number of monthly investments.</li>
            </ul>

            <h3>Frequently Asked Questions</h3>

            <div class="faq-item">
                <h4>What is a SIP?</h4>
                <p>A SIP is a method of investing a fixed amount regularly in a mutual fund scheme.</p>
            </div>

            <div class="faq-item">
                <h4>Are SIP returns guaranteed?</h4>
                <p>No. Mutual fund returns depend on market performance. The calculator shows an illustration, not a guaranteed return.</p>
            </div>

            <div class="faq-item">
                <h4>Can I use this calculator for a 20-year SIP?</h4>
                <p>Yes. You can calculate an investment period of up to 50 years.</p>
            </div>

            <div class="faq-item">
                <h4>Does this calculator include mutual fund expenses and tax?</h4>
                <p>No. Fund expenses, exit loads, taxes and inflation are not included.</p>
            </div>
        </section>

    </div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/sip-calculator.js') }}"></script>
@endsection
