
@extends('layouts.app')

@section('title', 'EMI Calculator - Calculate Monthly Loan EMI')
@section('description', 'Calculate your monthly loan EMI, total interest and repayment amount with our free online EMI calculator.')

@section('content')

<section class="emi-page container">

    <div class="emi-breadcrumb">
        <a href="{{ url('/') }}">Home</a> ›
        <a href="{{ url('/categories/calculators') }}">Calculators</a> ›
        EMI Calculator
    </div>

    <div class="emi-heading">
        <span>🏦 FREE LOAN CALCULATOR</span>
        <h1>EMI Calculator</h1>
        <p>
            Calculate your monthly loan EMI, total interest and total
            repayment amount instantly.
        </p>
    </div>

    <div class="emi-layout">

        {{-- INPUTS --}}
        <div class="emi-input-card">

            <h2>Loan Details</h2>

            <div class="emi-form-group">
                <label for="loanAmount">Loan Amount (₹)</label>

                <div class="emi-input-wrapper">
                    <span>₹</span>
                    <input type="number" id="loanAmount"
                           value="1000000" min="1">
                </div>

                <input type="range" id="loanAmountRange"
                       min="10000" max="10000000" step="10000"
                       value="1000000">

                <div class="emi-range-labels">
                    <span>₹10,000</span>
                    <span>₹1 Crore</span>
                </div>
            </div>

            <div class="emi-form-group">
                <label for="interestRate">Annual Interest Rate (%)</label>

                <div class="emi-input-wrapper">
                    <input type="number" id="interestRate"
                           value="8.5" min="0" max="100" step="0.1">
                    <span>%</span>
                </div>

                <input type="range" id="interestRateRange"
                       min="0" max="30" step="0.1" value="8.5">

                <div class="emi-range-labels">
                    <span>0%</span>
                    <span>30%</span>
                </div>
            </div>

            <div class="emi-form-group">
                <label>Loan Tenure</label>

                <div class="emi-tenure-options">
                    <button type="button" class="active" data-unit="years">
                        Years
                    </button>
                    <button type="button" data-unit="months">
                        Months
                    </button>
                </div>

                <div class="emi-input-wrapper">
                    <input type="number" id="loanTenure"
                           value="20" min="1">
                    <span id="tenureUnit">Years</span>
                </div>

                <input type="range" id="loanTenureRange"
                       min="1" max="30" value="20">

                <div class="emi-range-labels">
                    <span id="tenureMin">1 Year</span>
                    <span id="tenureMax">30 Years</span>
                </div>
            </div>

            <button type="button" id="resetEmi" class="emi-reset">
                Reset Calculator
            </button>

        </div>

        {{-- RESULTS --}}
        <div class="emi-result-card">

            <span class="emi-result-label">Your Monthly EMI</span>

            <h2 id="monthlyEmi">₹0</h2>

            <div class="emi-result-divider"></div>

            <div class="emi-result-row">
                <span>Principal Amount</span>
                <strong id="principalResult">₹0</strong>
            </div>

            <div class="emi-result-row">
                <span>Total Interest</span>
                <strong id="interestResult">₹0</strong>
            </div>

            <div class="emi-result-row">
                <span>Total Payment</span>
                <strong id="totalPayment">₹0</strong>
            </div>

            <div class="emi-chart-heading">
                <h3>Loan Breakdown</h3>
            </div>

            <div class="emi-chart">
                <div class="emi-chart-principal" id="principalBar"></div>
                <div class="emi-chart-interest" id="interestBar"></div>
            </div>

            <div class="emi-chart-legend">
                <span><i class="principal-dot"></i> Principal</span>
                <span><i class="interest-dot"></i> Interest</span>
            </div>

        </div>

    </div>

    {{-- EXPLANATION --}}
    <section class="emi-information">
        <h2>What is an EMI Calculator?</h2>

        <p>
            An EMI (Equated Monthly Instalment) calculator helps you
            estimate the fixed monthly amount payable towards a loan.
            It considers the principal amount, annual interest rate
            and repayment tenure.
        </p>

        <h3>EMI Formula</h3>

        <div class="emi-formula">
            EMI = P × R × (1 + R)<sup>N</sup> /
            ((1 + R)<sup>N</sup> − 1)
        </div>

        <p>
            P = Principal loan amount, R = Monthly interest rate,
            N = Total number of monthly instalments.
        </p>

        <h3>Frequently Asked Questions</h3>

        <details>
            <summary>What does EMI mean?</summary>
            <p>EMI means Equated Monthly Instalment, the amount paid each month towards a loan.</p>
        </details>

        <details>
            <summary>Does the EMI calculator include processing fees?</summary>
            <p>No. This calculator estimates principal and interest repayments. Processing fees and other charges are excluded.</p>
        </details>

        <details>
            <summary>Does a longer loan tenure reduce EMI?</summary>
            <p>Generally, a longer tenure reduces monthly EMI but can increase the total interest payable.</p>
        </details>

        <details>
            <summary>Is this EMI calculation exact?</summary>
            <p>It is an estimate using a standard reducing-balance loan formula. Your lender's actual repayment schedule may differ.</p>
        </details>

    </section>

</section>

@endsection

@section('scripts')
<script src="{{ asset('js/emi-calculator.js') }}"></script>
@endsection
