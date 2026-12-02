
@extends('layouts.app')

@section('title', 'Salary Calculator - Indian Utility Tools')
@section('description', 'Calculate your monthly and annual salary, estimated take-home pay, PF deductions and salary breakdown.')

@section('content')
<section class="tool-page">
    <div class="container">
        <x-breadcrumb :items="[
            ['label' => 'Calculators', 'url' => route('calculators.index')],
            ['label' => 'Salary Calculator'],
        ]" />

        <x-page-heading
            category="Finance Calculator"
            title="Salary Calculator"
            description="Calculate your estimated take-home salary and understand your monthly and annual salary breakdown."
        />

        <div class="salary-calculator-layout">
            <div class="calculator-card">
                <h2>Salary Details</h2>

                <div class="form-group">
                    <label for="salary-period">Salary entered as</label>
                    <select id="salary-period" class="form-control">
                        <option value="monthly">Monthly Salary</option>
                        <option value="annual">Annual Salary (CTC / Gross)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="gross-salary">Gross Salary (₹)</label>
                    <input type="number" id="gross-salary" class="form-control" min="0" step="0.01" value="50000">
                </div>

                <div class="form-group">
                    <label for="basic-percent">Basic Salary (% of gross)</label>
                    <input type="number" id="basic-percent" class="form-control" min="0" max="100" step="0.5" value="40">
                </div>

                <div class="form-group">
                    <label for="hra-percent">HRA (% of basic salary)</label>
                    <input type="number" id="hra-percent" class="form-control" min="0" max="100" step="0.5" value="50">
                </div>

                <div class="form-group">
                    <label for="pf-percent">Employee PF (% of basic salary)</label>
                    <input type="number" id="pf-percent" class="form-control" min="0" max="100" step="0.5" value="12">
                </div>

                <div class="form-group">
                    <label for="professional-tax">Professional Tax (₹ per month)</label>
                    <input type="number" id="professional-tax" class="form-control" min="0" step="1" value="200">
                </div>

                <div class="form-group">
                    <label for="other-deductions">Other Deductions (₹ per month)</label>
                    <input type="number" id="other-deductions" class="form-control" min="0" step="1" value="0">
                </div>

                <button type="button" id="calculate-salary" class="btn btn-primary btn-full">
                    Calculate Salary
                </button>

                <p class="calculator-note">
                    This is an estimate. PF, professional tax and other deductions depend on your employment terms and applicable rules.
                </p>
            </div>

            <div class="salary-result-card">
                <div class="salary-result-header">
                    <span>Estimated Monthly Take-Home Salary</span>
                    <h2 id="take-home">₹0</h2>
                </div>

                <div class="salary-summary-grid">
                    <div class="salary-summary-item">
                        <span>Monthly Gross</span>
                        <strong id="monthly-gross">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Monthly Deductions</span>
                        <strong id="monthly-deductions">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Annual Gross</span>
                        <strong id="annual-gross">₹0</strong>
                    </div>
                    <div class="salary-summary-item">
                        <span>Annual Take-Home</span>
                        <strong id="annual-take-home">₹0</strong>
                    </div>
                </div>

                <h3>Monthly Salary Breakdown</h3>

                <div class="salary-breakdown">
                    <div class="salary-breakdown-row">
                        <span>Basic Salary</span>
                        <strong id="basic-amount">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row">
                        <span>HRA</span>
                        <strong id="hra-amount">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row">
                        <span>Other Allowances</span>
                        <strong id="allowance-amount">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row deduction">
                        <span>Employee PF</span>
                        <strong id="pf-amount">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row deduction">
                        <span>Professional Tax</span>
                        <strong id="pt-amount">₹0</strong>
                    </div>
                    <div class="salary-breakdown-row deduction">
                        <span>Other Deductions</span>
                        <strong id="other-amount">₹0</strong>
                    </div>
                </div>

                <div class="salary-result-actions">
                    <button type="button" id="copy-salary" class="btn btn-outline">Copy Result</button>
                    <button type="button" id="print-salary" class="btn btn-outline">Print</button>
                </div>

                <p class="calculator-note">
                    Income tax is not included in this estimate. Employer PF and other CTC components may also affect actual in-hand salary.
                </p>
            </div>
        </div>

        <section class="tool-content-section">
            <h2>How is take-home salary calculated?</h2>
            <p>Take-home salary is the amount remaining after applicable employee deductions are subtracted from gross monthly salary.</p>

            <div class="formula-box">
                <strong>Estimated Take-Home = Gross Salary − Total Monthly Deductions</strong>
            </div>

            <h3>Salary components</h3>
            <ul>
                <li><strong>Basic Salary:</strong> The basic component of your salary.</li>
                <li><strong>HRA:</strong> House Rent Allowance, calculated here as a percentage of basic salary.</li>
                <li><strong>Other Allowances:</strong> The remaining gross salary after basic and HRA.</li>
                <li><strong>Employee PF:</strong> The employee provident fund deduction entered using the selected percentage.</li>
                <li><strong>Professional Tax:</strong> State-specific employment tax, where applicable.</li>
            </ul>

            <h3>Frequently Asked Questions</h3>

            <div class="faq-item">
                <h4>What is take-home salary?</h4>
                <p>Take-home salary is the amount credited to your bank account after employee deductions.</p>
            </div>

            <div class="faq-item">
                <h4>Is CTC the same as in-hand salary?</h4>
                <p>No. CTC can include employer contributions and other benefits that are not paid directly as monthly take-home salary.</p>
            </div>

            <div class="faq-item">
                <h4>Does this calculator calculate income tax?</h4>
                <p>No. Income tax is excluded. Use a separate income tax calculator for an estimate based on the applicable tax regime.</p>
            </div>
        </section>
    </div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/salary-calculator.js') }}"></script>
@endsection
