
@extends('layouts.app')

@section('title', 'Age Calculator - Calculate Your Exact Age Online')
@section('description', 'Calculate your exact age in years, months and days. Find total days lived and your next birthday with our free Age Calculator.')

@section('content')

<div class="age-page container">

    <div class="age-breadcrumb">
        <a href="{{ url('/') }}">Home</a> ›
        <a href="{{ url('/categories/calculators') }}">Calculators</a> ›
        Age Calculator
    </div>

    <div class="age-heading">
        <span>🎂 FREE AGE CALCULATOR</span>
        <h1>Age Calculator</h1>
        <p>
            Find your exact age in years, months and days.
            Calculate your age on any date.
        </p>
    </div>

    <div class="age-layout">

        {{-- INPUT CARD --}}
        <div class="age-input-card">

            <h2>Enter Your Date of Birth</h2>

            <div class="age-form-group">
                <label for="dateOfBirth">Date of Birth</label>
                <input
                    type="date"
                    id="dateOfBirth"
                    max="{{ date('Y-m-d') }}"
                    required
                >
            </div>

            <div class="age-form-group">
                <label for="calculateAgeOn">Calculate Age On</label>
                <input
                    type="date"
                    id="calculateAgeOn"
                    value="{{ date('Y-m-d') }}"
                    required
                >
                <small>Choose any date to calculate your age on that day.</small>
            </div>

            <div class="age-form-actions">
                <button type="button" id="calculateAge">
                    Calculate Age
                </button>

                <button type="button" id="resetAge">
                    Reset
                </button>
            </div>

            <p class="age-error" id="ageError" role="alert" hidden></p>

        </div>

        {{-- RESULT CARD --}}
        <div class="age-result-card">

            <div class="age-result-top">
                <span>YOUR EXACT AGE</span>
                <div>🎉</div>
            </div>

            <div class="age-main-result">
                <div>
                    <strong id="ageYears">--</strong>
                    <span>Years</span>
                </div>

                <div>
                    <strong id="ageMonths">--</strong>
                    <span>Months</span>
                </div>

                <div>
                    <strong id="ageDays">--</strong>
                    <span>Days</span>
                </div>
            </div>

            <div class="age-result-divider"></div>

            <div class="age-detail-row">
                <span>Total Days Lived</span>
                <strong id="totalDays">--</strong>
            </div>

            <div class="age-detail-row">
                <span>Next Birthday</span>
                <strong id="nextBirthday">--</strong>
            </div>

            <div class="age-detail-row">
                <span>Days Until Next Birthday</span>
                <strong id="birthdayCountdown">--</strong>
            </div>

            <div class="age-detail-row">
                <span>Day of Birth</span>
                <strong id="birthWeekday">--</strong>
            </div>

            <button type="button" id="copyAgeResult" class="age-copy-button">
                Copy Age Details
            </button>

            <p id="ageCopyStatus" class="age-copy-status" aria-live="polite"></p>

        </div>

    </div>

    {{-- INFORMATION --}}
    <section class="age-information">

        <h2>What is an Age Calculator?</h2>

        <p>
            An age calculator determines the time between your date of birth
            and a selected date. It displays your age in completed years,
            months and days, along with the total number of days.
        </p>

        <h3>How to Calculate Your Age</h3>

        <ol>
            <li>Enter your date of birth.</li>
            <li>Select the date on which you want to calculate your age.</li>
            <li>Click Calculate Age.</li>
            <li>View your exact age and birthday details.</li>
        </ol>

        <h3>Frequently Asked Questions</h3>

        <details>
            <summary>How can I calculate my exact age?</summary>
            <p>Enter your date of birth and the calculation date. The calculator finds your completed years, months and remaining days.</p>
        </details>

        <details>
            <summary>Can I calculate my age on a past date?</summary>
            <p>Yes. Select a date after your birth date to calculate your age on that date.</p>
        </details>

        <details>
            <summary>Does the calculator support leap years?</summary>
            <p>Yes. It accounts for calendar month lengths and leap years when calculating age.</p>
        </details>

        <details>
            <summary>How many days until my next birthday?</summary>
            <p>The calculator finds your next birthday after the selected calculation date and displays the remaining days.</p>
        </details>

    </section>

</div>

@endsection

@section('scripts')
<script src="{{ asset('js/age-calculator.js') }}"></script>
@endsection
