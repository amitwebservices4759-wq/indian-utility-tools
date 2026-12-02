@extends('layouts.app')

@section('title', 'Discount Calculator - Indian Utility Tools')
@section('description', 'Calculate discount amount, savings and final price instantly.')

@section('content')
<section class="tool-page">
    <div class="container">
        <x-breadcrumb :items="[
            ['label' => 'Calculators', 'url' => route('calculators.index')],
            ['label' => 'Discount Calculator'],
        ]" />
        <x-page-heading
            category="Shopping Calculator"
            title="Discount Calculator"
            description="Calculate your discount amount, savings and final price."
        />

        <div class="salary-calculator-layout">
            <div class="calculator-card">
                <h2>Enter Price Details</h2>
                <div class="form-group">
                    <label for="discount-price">Original Price (₹)</label>
                    <input class="form-control" type="number" id="discount-price" min="0" step="0.01" value="2000">
                </div>
                <div class="form-group">
                    <label for="discount-percent">Discount (%)</label>
                    <input class="form-control" type="number" id="discount-percent" min="0" max="100" step="0.01" value="20">
                </div>
                <div class="form-group">
                    <label for="discount-extra">Additional Discount (%) – optional</label>
                    <input class="form-control" type="number" id="discount-extra" min="0" max="100" step="0.01" value="0">
                </div>
                <button type="button" class="btn btn-primary btn-full" id="calculate-discount">Calculate Discount</button>
            </div>

            <div class="salary-result-card">
                <div class="salary-result-header">
                    <span>Final Price</span>
                    <h2 id="discount-final">₹1,600.00</h2>
                </div>
                <div class="salary-summary-grid">
                    <div class="salary-summary-item"><span>Original Price</span><strong id="discount-original">₹2,000.00</strong></div>
                    <div class="salary-summary-item"><span>Total Savings</span><strong id="discount-saving">₹400.00</strong></div>
                    <div class="salary-summary-item"><span>Total Discount</span><strong id="discount-total-percent">20%</strong></div>
                    <div class="salary-summary-item"><span>You Pay</span><strong id="discount-pay">₹1,600.00</strong></div>
                </div>
                <div class="salary-result-actions">
                    <button type="button" class="btn btn-outline" id="copy-discount">Copy Result</button>
                    <button type="button" class="btn btn-outline" id="print-discount">Print</button>
                </div>
                <p class="calculator-note">For successive discounts, the second discount is applied to the price after the first discount.</p>
            </div>
        </div>

        <section class="tool-content-section">
            <h2>Discount formula</h2>
            <p>Discount amount = Original price × Discount percentage ÷ 100. The final price is the original price minus the total savings.</p>
        </section>
    </div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/discount-calculator.js') }}"></script>
@endsection
