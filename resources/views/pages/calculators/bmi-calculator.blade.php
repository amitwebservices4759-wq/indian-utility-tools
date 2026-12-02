
@extends('layouts.app')

@section('title', 'BMI Calculator - Indian Utility Tools')

@section('description', 'Calculate your Body Mass Index (BMI) online using your height and weight. View your BMI category and healthy weight range.')

@section('content')
<section class="tool-page">
    <div class="container">

    <x-breadcrumb :items="[
        ['label' => 'Calculators', 'url' => route('calculators.index')],
        ['label' => 'BMI Calculator']
    ]" />

    <x-page-heading
        category="Health Calculator"
        title="BMI Calculator"
        description="Calculate your Body Mass Index using your height and weight. Check your BMI category and estimated healthy weight range."
    />

    <div class="bmi-layout">

        <div class="bmi-calculator-card">
            <h2>Calculate Your BMI</h2>
            <p class="bmi-card-description">Enter your details below to calculate your BMI.</p>

            <div class="bmi-field">
                <label for="bmi-unit">Height unit</label>
                <select id="bmi-unit">
                    <option value="cm">Centimetres (cm)</option>
                    <option value="ft">Feet and inches</option>
                </select>
            </div>

            <div class="bmi-field" id="bmi-cm-field">
                <label for="bmi-height-cm">Height (cm)</label>
                <input type="number" id="bmi-height-cm" min="1" step="0.1" placeholder="e.g. 170">
            </div>

            <div class="bmi-height-row" id="bmi-ft-fields" hidden>
                <div class="bmi-field">
                    <label for="bmi-height-ft">Feet</label>
                    <input type="number" id="bmi-height-ft" min="0" step="1" placeholder="5">
                </div>
                <div class="bmi-field">
                    <label for="bmi-height-in">Inches</label>
                    <input type="number" id="bmi-height-in" min="0" max="11.9" step="0.1" placeholder="7">
                </div>
            </div>

            <div class="bmi-field">
                <label for="bmi-weight">Weight (kg)</label>
                <input type="number" id="bmi-weight" min="1" step="0.1" placeholder="e.g. 70">
            </div>

            <button type="button" class="bmi-calculate-btn" id="bmi-calculate">
                Calculate BMI
            </button>

            <button type="button" class="bmi-reset-btn" id="bmi-reset">
                Reset
            </button>

            <p class="bmi-error" id="bmi-error" role="alert"></p>
        </div>

        <div class="bmi-result-card" id="bmi-result" aria-live="polite">
            <div class="bmi-result-empty">
                <div class="bmi-result-icon">⚖</div>
                <h2>Your BMI Result</h2>
                <p>Enter your height and weight to see your BMI result.</p>
            </div>

            <div id="bmi-result-content" hidden>
                <span class="bmi-result-label">Your BMI</span>
                <div class="bmi-score" id="bmi-score">0.0</div>
                <span class="bmi-category" id="bmi-category">Normal</span>

                <div class="bmi-scale">
                    <div class="bmi-scale-track">
                        <span class="bmi-scale-under"></span>
                        <span class="bmi-scale-normal"></span>
                        <span class="bmi-scale-over"></span>
                        <span class="bmi-scale-obese"></span>
                    </div>
                    <div class="bmi-scale-pointer" id="bmi-pointer"></div>
                    <div class="bmi-scale-labels">
                        <span>Underweight</span>
                        <span>Normal</span>
                        <span>Overweight</span>
                        <span>Obese</span>
                    </div>
                </div>

                <div class="bmi-result-details">
                    <div>
                        <span>Healthy weight range</span>
                        <strong id="bmi-healthy-range">--</strong>
                    </div>
                    <div>
                        <span>Your weight</span>
                        <strong id="bmi-current-weight">--</strong>
                    </div>
                </div>

                <p class="bmi-advice" id="bmi-advice"></p>

                <div class="bmi-result-actions">
                    <button type="button" id="bmi-copy">Copy Result</button>
                    <button type="button" id="bmi-print">Print</button>
                </div>
            </div>
        </div>

    </div>
</section>

    <section class="bmi-information">
        <h2>BMI Categories for Adults</h2>
        <p>BMI is a screening measure based on weight relative to height. These commonly used adult categories are not a diagnosis.</p>

        <div class="bmi-category-table">
            <div><strong>Category</strong><strong>BMI range</strong></div>
            <div><span>Underweight</span><span>Below 18.5</span></div>
            <div><span>Normal weight</span><span>18.5 – 24.9</span></div>
            <div><span>Overweight</span><span>25.0 – 29.9</span></div>
            <div><span>Obesity</span><span>30.0 or above</span></div>
        </div>

        <h2>How is BMI calculated?</h2>
        <p>BMI is calculated by dividing weight in kilograms by the square of height in metres.</p>
        <div class="bmi-formula">BMI = Weight (kg) ÷ Height (m)²</div>

        <h2>Important note</h2>
        <p>BMI is a general screening tool and does not directly measure body fat or distinguish muscle from fat. Adult categories should not be used for children and teenagers, who need age- and sex-specific BMI assessment. Pregnancy and some other circumstances also require different interpretation. Speak with a healthcare professional for individual advice.</p>
    </section>

</div>
@endsection

@section('scripts')
<script src="{{ asset('js/bmi-calculator.js') }}"></script>
@endsection
