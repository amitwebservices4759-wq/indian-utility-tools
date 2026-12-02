
@extends('layouts.app')

@section('title', 'Online Calculators - Indian Utility Tools')
@section('description', 'Explore free online calculators for EMI, GST, age, percentage, salary, discounts and more.')

@section('content')

@php
    $calculators = [
        [
            'name' => 'EMI Calculator',
            'icon' => '🏦',
            'description' => 'Calculate monthly loan EMI, total interest and repayment amount.',
            'tag' => 'Popular',
            'url' => '/calculators/emi-calculator'
        ],
        [
            'name' => 'GST Calculator',
            'icon' => '📊',
            'description' => 'Calculate GST amounts, including CGST, SGST and IGST.',
            'tag' => 'Popular',
            'url' => '/calculators/gst-calculator'
        ],
        [
            'name' => 'Age Calculator',
            'icon' => '🎂',
            'description' => 'Calculate your exact age in years, months and days.',
            'tag' => 'Popular',
            'url' => '/calculators/age-calculator'
        ],
        [
            'name' => 'Percentage Calculator',
            'icon' => '％',
            'description' => 'Calculate percentages, increases and decreases.',
            'tag' => '',
            'url' => '/calculators/percentage-calculator'
        ],
        [
            'name' => 'Salary Calculator',
            'icon' => '💰',
            'description' => 'Estimate your monthly salary and take-home pay.',
            'tag' => '',
            'url' => '/calculators/salary-calculator'
        ],
        [
            'name' => 'Discount Calculator',
            'icon' => '🏷️',
            'description' => 'Calculate discounts, savings and final selling prices.',
            'tag' => '',
            'url' => '/calculators/discount-calculator'
        ],
        [
            'name' => 'SIP Calculator',
            'icon' => '📈',
            'description' => 'Estimate the future value of regular monthly investments.',
            'tag' => '',
            'url' => '/calculators/sip-calculator'
        ],
        [
            'name' => 'BMI Calculator',
            'icon' => '⚖️',
            'description' => 'Calculate Body Mass Index using height and weight.',
            'tag' => '',
            'url' => '/calculators/bmi-calculator'
        ],
        [
            'name' => 'Income Tax Calculator',
            'icon' => '🧾',
            'description' => 'Estimate income tax using applicable tax slabs.',
            'tag' => '',
            'url' => 'calculators/income-tax-calculator'
        ],
        [
            'name' => 'Simple Interest Calculator',
            'icon' => '➗',
            'description' => 'Calculate simple interest on a principal amount.',
            'tag' => '',
            'url' => "/calculators/interest-calculator"
        ],
        [
            'name' => 'Compound Interest Calculator',
            'icon' => '📉',
            'description' => 'Calculate compound interest and maturity value.',
            'tag' => '',
            'url' => "/calculators/interest-calculator"
        ],
        [
            'name' => 'Loan Eligibility Calculator',
            'icon' => '🏠',
            'description' => 'Estimate loan eligibility based on income and obligations.',
            'tag' => '',
            'url' => "/calculators/loan-eligibility-calculator"
        ],
    ];
@endphp


{{-- CALCULATORS CATEGORY HERO --}}
<section class="category-page-hero">

    <div class="container category-banner-content">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ url('/all-tools') }}">All Tools</a>
            <span>›</span>
            <span>Calculators</span>
        </div>

        <div class="category-banner-text">

            <span class="category-hero-label">
                FREE ONLINE CALCULATORS
            </span>

            <h1>Online Calculators</h1>

            <p>
                Calculate, plan and make informed decisions with our
                collection of easy-to-use online calculators.
            </p>

            <div class="category-page-search">
                <span>⌕</span>
                <input
                    type="search"
                    id="calculatorSearch"
                    placeholder="Search calculators..."
                    autocomplete="off"
                >
            </div>

        </div>

    </div>

</section>



{{-- MAIN CONTENT --}}
<section class="container category-page-section">

    <div class="category-page-heading">
        <div>
            <h2>All Calculators</h2>
            <p>
                <span id="calculatorCount">{{ count($calculators) }}</span>
                calculators available
            </p>
        </div>

        <a href="{{ url('/all-tools') }}">← Explore All Tools</a>
    </div>

    {{-- POPULAR CALCULATORS --}}
    <div class="calculator-popular-section">
        <h3>🔥 Popular Calculators</h3>

        <div class="calculator-popular-grid">
            @foreach(collect($calculators)->where('tag', 'Popular') as $calculator)
                <a href="{{ $calculator['url'] }}"
                   class="calculator-popular-card">

                    <span>{{ $calculator['icon'] }}</span>
                    <strong>{{ $calculator['name'] }}</strong>
                    <small>Calculate Now →</small>

                </a>
            @endforeach
        </div>
    </div>

    {{-- ALL CALCULATORS --}}
    <div class="calculator-list-heading">
        <h3>Browse All Calculators</h3>
        <span>Find the right calculator for your needs</span>
    </div>

    <div class="category-calculator-grid" id="calculatorGrid">

        @foreach($calculators as $calculator)
            <article
                class="category-calculator-card"
                data-name="{{ strtolower($calculator['name']) }}"
                data-description="{{ strtolower($calculator['description']) }}">

                <div class="category-calculator-icon">
                    {{ $calculator['icon'] }}
                </div>

                <div class="category-calculator-info">
                    <div class="calculator-title-row">
                        <h4>{{ $calculator['name'] }}</h4>

                        @if($calculator['tag'] === 'Popular')
                            <span class="calculator-popular-tag">Popular</span>
                        @elseif($calculator['tag'] === 'Coming Soon')
                            <span class="calculator-coming-tag">Coming Soon</span>
                        @endif
                    </div>

                    <p>{{ $calculator['description'] }}</p>

                    @if($calculator['url'])
                        <a href="{{ url($calculator['url']) }}">
                            Open Calculator →
                        </a>
                    @else
                        <span class="calculator-unavailable">
                            Coming Soon
                        </span>
                    @endif
                </div>

            </article>
        @endforeach

    </div>

    <div class="calculator-no-results" id="calculatorNoResults" hidden>
        <span>🔎</span>
        <h3>No calculators found</h3>
        <p>Try searching with another calculator name.</p>
    </div>

</section>

@endsection

@section('scripts')
<script src="{{ asset('js/calculators-category.js') }}"></script>
@endsection
