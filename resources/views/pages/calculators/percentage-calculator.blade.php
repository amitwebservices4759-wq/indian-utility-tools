
@extends('layouts.app')

@section('title', 'Percentage Calculator - Calculate Percentages Online')
@section('description', 'Free online percentage calculator. Calculate percentages, percentage increase, decrease and original values instantly.')

@section('content')

<div class="percentage-page container">

    <div class="percentage-breadcrumb">
        <a href="{{ url('/') }}">Home</a> ›
        <a href="{{ url('/categories/calculators') }}">Calculators</a> ›
        Percentage Calculator
    </div>

    <div class="percentage-heading">
        <span>📊 FREE ONLINE CALCULATOR</span>
        <h1>Percentage Calculator</h1>
        <p>Calculate percentages, increases, decreases and more in seconds.</p>
    </div>

    <div class="percentage-layout">

        {{-- CALCULATOR --}}
        <div class="percentage-input-card">

            <h2>Choose Calculation</h2>

            <div class="percentage-tabs">
                <button type="button" class="active" data-mode="of">
                    X% of Y
                </button>
                <button type="button" data-mode="what">
                    X is what %?
                </button>
                <button type="button" data-mode="increase">
                    Increase
                </button>
                <button type="button" data-mode="decrease">
                    Decrease
                </button>
                <button type="button" data-mode="original">
                    Original Value
                </button>
            </div>

            <div class="percentage-fields" id="percentageFields">

                <div class="percentage-field" data-field="percent">
                    <label for="percentValue" id="percentLabel">Percentage (%)</label>
                    <input type="number" id="percentValue"
                           value="20" step="any" placeholder="Enter percentage">
                </div>

                <div class="percentage-field" data-field="number">
                    <label for="numberValue" id="numberLabel">Number</label>
                    <input type="number" id="numberValue"
                           value="1000" step="any" placeholder="Enter number">
                </div>

                <div class="percentage-field" data-field="value1" hidden>
                    <label for="value1" id="value1Label">First Value</label>
                    <input type="number" id="value1" step="any">
                </div>

                <div class="percentage-field" data-field="value2" hidden>
                    <label for="value2" id="value2Label">Second Value</label>
                    <input type="number" id="value2" step="any">
                </div>

            </div>

            <div class="percentage-actions">
                <button type="button" id="calculatePercentage">
                    Calculate Now
                </button>
                <button type="button" id="resetPercentage">
                    Reset
                </button>
            </div>

            <p class="percentage-error" id="percentageError"
               role="alert" hidden></p>

        </div>

        {{-- RESULT --}}
        <div class="percentage-result-card">

            <span class="percentage-result-label">YOUR RESULT</span>

            <div class="percentage-result-value" id="percentageResult">
                200
            </div>

            <p id="percentageResultDescription">
                20% of 1,000 is 200.
            </p>

            <div class="percentage-result-divider"></div>

            <div class="percentage-detail">
                <span>Calculation</span>
                <strong id="percentageFormula">20 × 1000 ÷ 100</strong>
            </div>

            <div class="percentage-detail">
                <span>Result Type</span>
                <strong id="percentageType">Percentage</strong>
            </div>

            <button type="button" id="copyPercentageResult">
                Copy Result
            </button>

            <p id="percentageCopyStatus" aria-live="polite"></p>

        </div>

    </div>

    {{-- INFORMATION --}}
    <section class="percentage-information">

        <h2>What is a Percentage?</h2>

        <p>
            A percentage represents a number as a fraction of 100.
            It is commonly used for discounts, marks, interest rates,
            business calculations and financial comparisons.
        </p>

        <h3>Percentage Formula</h3>

        <div class="percentage-formula">
            Percentage = (Value ÷ Total Value) × 100
        </div>

        <h3>Frequently Asked Questions</h3>

        <details>
            <summary>How do I calculate X% of Y?</summary>
            <p>Multiply Y by X and divide the result by 100.</p>
        </details>

        <details>
            <summary>How do I calculate percentage increase?</summary>
            <p>Subtract the original value from the new value, divide by the original value and multiply by 100.</p>
        </details>

        <details>
            <summary>How do I calculate percentage decrease?</summary>
            <p>Subtract the new value from the original value, divide by the original value and multiply by 100.</p>
        </details>

        <details>
            <summary>Can a percentage be more than 100?</summary>
            <p>Yes. A percentage can exceed 100 when a value is greater than its reference amount.</p>
        </details>

    </section>

</div>

@endsection

@section('scripts')
<script src="{{ asset('js/percentage-calculator.js') }}"></script>
@endsection
