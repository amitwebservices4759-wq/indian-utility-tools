
@extends('layouts.app')

@section('title', 'All Online Tools - Indian Utility Tools')
@section('description', 'Explore free online calculators, PDF tools, image tools, developer tools, text tools and Indian utility tools.')

@section('content')

@php
    $tools = [
        ['name' => 'EMI Calculator', 'category' => 'Calculators', 'icon' => '🧮', 'description' => 'Calculate monthly loan EMI, interest and total payment.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'GST Calculator', 'category' => 'Calculators', 'icon' => '📊', 'description' => 'Calculate GST, CGST, SGST and inclusive or exclusive prices.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'Age Calculator', 'category' => 'Calculators', 'icon' => '🎂', 'description' => 'Calculate your age in years, months and days.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'Percentage Calculator', 'category' => 'Calculators', 'icon' => '％', 'description' => 'Calculate percentages quickly and easily.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'Salary Calculator', 'category' => 'Calculators', 'icon' => '💰', 'description' => 'Estimate monthly salary and take-home pay.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'Discount Calculator', 'category' => 'Calculators', 'icon' => '🏷️', 'description' => 'Calculate discounts, savings and final prices.', 'popular' => false, 'status' => 'coming'],

        ['name' => 'PDF Compressor', 'category' => 'PDF Tools', 'icon' => '📕', 'description' => 'Reduce the file size of PDF documents.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'PDF Merger', 'category' => 'PDF Tools', 'icon' => '📚', 'description' => 'Combine multiple PDF files into one document.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'PDF Splitter', 'category' => 'PDF Tools', 'icon' => '✂️', 'description' => 'Extract pages from a PDF document.', 'popular' => false, 'status' => 'coming'],

        ['name' => 'Image Resizer', 'category' => 'Image Tools', 'icon' => '🖼️', 'description' => 'Resize images to custom dimensions.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'Image Compressor', 'category' => 'Image Tools', 'icon' => '📷', 'description' => 'Compress images while managing quality.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'Image to JPG', 'category' => 'Image Tools', 'icon' => '🌄', 'description' => 'Convert supported images to JPG format.', 'popular' => false, 'status' => 'coming'],

        ['name' => 'JSON Formatter', 'category' => 'Developer Tools', 'icon' => '{ }', 'description' => 'Format, validate and minify JSON data.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'HTML Encoder & Decoder', 'category' => 'Developer Tools', 'icon' => '</>', 'description' => 'Encode and decode HTML entities.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'CSS Minifier', 'category' => 'Developer Tools', 'icon' => '🎨', 'description' => 'Minify and format CSS code.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'Base64 Encoder & Decoder', 'category' => 'Developer Tools', 'icon' => '🔐', 'description' => 'Encode and decode Base64 text.', 'popular' => false, 'status' => 'coming'],

        ['name' => 'Word Counter', 'category' => 'Text Tools', 'icon' => '📝', 'description' => 'Count words, characters, sentences and paragraphs.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'Case Converter', 'category' => 'Text Tools', 'icon' => '🔠', 'description' => 'Convert text to uppercase, lowercase and title case.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'Text Reverser', 'category' => 'Text Tools', 'icon' => '🔄', 'description' => 'Reverse text, words or word order.', 'popular' => false, 'status' => 'coming'],

        ['name' => 'Length Converter', 'category' => 'Conversion Tools', 'icon' => '📏', 'description' => 'Convert metres, kilometres, feet, inches and more.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'Weight Converter', 'category' => 'Conversion Tools', 'icon' => '⚖️', 'description' => 'Convert kilograms, grams, pounds and ounces.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'Temperature Converter', 'category' => 'Conversion Tools', 'icon' => '🌡️', 'description' => 'Convert Celsius, Fahrenheit and Kelvin.', 'popular' => false, 'status' => 'coming'],

        ['name' => 'IFSC Code Finder', 'category' => 'India Utilities', 'icon' => '🏦', 'description' => 'Find Indian bank branch IFSC information.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'PIN Code Finder', 'category' => 'India Utilities', 'icon' => '📍', 'description' => 'Find Indian postal PIN code information.', 'popular' => true, 'status' => 'coming'],
        ['name' => 'PAN Photo Resizer', 'category' => 'India Utilities', 'icon' => '🪪', 'description' => 'Prepare photos for PAN-related applications.', 'popular' => false, 'status' => 'coming'],
        ['name' => 'EPF Calculator', 'category' => 'India Utilities', 'icon' => '💼', 'description' => 'Estimate employee provident fund contributions.', 'popular' => false, 'status' => 'coming'],
    ];

    $categories = [
        'All Tools',
        'Calculators',
        'PDF Tools',
        'Image Tools',
        'Developer Tools',
        'Text Tools',
        'Conversion Tools',
        'India Utilities'
    ];
@endphp

<section class="directory-hero">
    <div class="container">
        <span>🇮🇳 Your everyday digital toolkit</span>
        <h1>Explore All Online Tools</h1>
        <p>Find the right tool for calculations, conversions, documents and everyday tasks.</p>

        <div class="directory-search">
            <span>⌕</span>
            <input type="search" id="toolSearch"
                   placeholder="Search tools by name or keyword..."
                   autocomplete="off">
            <button type="button" id="clearToolSearch">Clear</button>
        </div>

        <div class="directory-summary">
            <span><strong id="totalTools">{{ count($tools) }}</strong> Tools</span>
            <span>Free to explore</span>
            <span>No registration required for basic tools</span>
        </div>
    </div>
</section>

<section class="container directory-section">

    <div class="directory-toolbar">
        <div>
            <h2>All Tools</h2>
            <p><span id="visibleToolCount">{{ count($tools) }}</span> tools found</p>
        </div>

        <div class="directory-sort">
            <label for="toolSort">Sort by</label>
            <select id="toolSort">
                <option value="popular">Popular first</option>
                <option value="az">Name: A to Z</option>
                <option value="za">Name: Z to A</option>
            </select>
        </div>
    </div>

    <div class="directory-layout">

        <aside class="directory-sidebar">
            <h3>Categories</h3>

            <div class="category-filters" id="categoryFilters">
                @foreach($categories as $category)
                    <button
                        type="button"
                        class="category-filter {{ $loop->first ? 'active' : '' }}"
                        data-category="{{ $category }}">
                        <span>{{ $category }}</span>
                        <span class="filter-count">
                            @if($loop->first)
                                {{ count($tools) }}
                            @else
                                {{ collect($tools)->where('category', $category)->count() }}
                            @endif
                        </span>
                    </button>
                @endforeach
            </div>
        </aside>

        <div class="directory-results">

            <div class="directory-results-heading">
                <h3 id="selectedCategoryTitle">All Tools</h3>
                <span>Choose a tool to get started</span>
            </div>

            <div class="directory-tools-grid" id="directoryToolsGrid">

                @foreach($tools as $tool)
                    <article
                        class="directory-tool-card"
                        data-name="{{ strtolower($tool['name']) }}"
                        data-category="{{ $tool['category'] }}"
                        data-popular="{{ $tool['popular'] ? '1' : '0' }}"
                        data-status="{{ $tool['status'] }}">

                        <div class="directory-tool-top">
                            <span class="directory-tool-icon">
                                {{ $tool['icon'] }}
                            </span>

                            @if($tool['popular'])
                                <span class="tool-popular-badge">Popular</span>
                            @endif
                        </div>

                        <h4>{{ $tool['name'] }}</h4>

                        <p>{{ $tool['description'] }}</p>

                        <div class="directory-tool-bottom">
                            <span>{{ $tool['category'] }}</span>
                            <span class="coming-soon-label">Coming Soon</span>
                        </div>

                    </article>
                @endforeach

            </div>

            <div class="directory-empty" id="directoryEmpty" hidden>
                <div>🔎</div>
                <h3>No tools found</h3>
                <p>Try another search term or select a different category.</p>
                <button type="button" id="resetDirectory">Show All Tools</button>
            </div>

        </div>

    </div>

</section>

<div class="container">
    <div class="directory-bottom-ad">
        <span>Advertisement</span>
        <strong>Google AdSense</strong>
        <small>728 × 90</small>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/all-tools.js') }}"></script>
@endsection
