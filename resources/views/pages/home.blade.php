
@extends('layouts.app')

@section('title', 'Indian Utility Tools - 100+ Free Online Tools for India')
@section('description', 'Explore free online calculators, PDF tools, image tools, developer tools, text converters and Indian utility services. No registration required.')

@section('content')

{{-- HERO SECTION --}}

<section class="home-hero">
    <div class="hero-container">

        <div class="hero-content">

            <span class="hero-tag">
                🇮🇳 Made for Everyday India
            </span>

            <h1>
                Free Online Tools for
                Every <span>Indian</span>
            </h1>

            <p>
                Calculate, convert, compress, generate and solve everyday
                tasks with our 100+ free online tools.
            </p>

            <form class="hero-search" id="heroSearchForm">
                <span class="search-icon">⌕</span>

                <input
                    type="search"
                    id="heroSearchInput"
                    placeholder="Search EMI calculator, PDF compressor, image resizer..."
                    autocomplete="off"
                    aria-label="Search online tools"
                >

                <button type="submit">Search</button>
            </form>

            <div class="hero-benefits">
                <span><i>✓</i> 100+ Free Tools</span>
                <span><i>✓</i> No Registration</span>
                <span><i>✓</i> Fast & Secure</span>
                <span><i>✓</i> Mobile Friendly</span>
            </div>

        </div>

    </div>
</section>


{{-- ADVERTISEMENT --}}
<div class="container">
    <div class="ad-banner">
        <span class="ad-label">Advertisement</span>
        <div class="adsense-symbol">●</div>
        <strong>Google AdSense</strong>
        <span>(728 × 90)</span>
    </div>
</div>

{{-- CATEGORY SECTION --}}
<section class="home-section container">

    <div class="section-heading">
        <div>
            <h2>Explore Tool Categories</h2>
            <span class="heading-underline"></span>
        </div>

        <a href="{{ url('/categories') }}">View All Categories →</a>
    </div>

    @php
        $categories = [
            ['name' => 'Calculators', 'icon' => '▦', 'color' => 'blue', 'description' => 'EMI, GST, SIP, Age, BMI...', 'slug' => 'calculators'],
            ['name' => 'PDF Tools', 'icon' => 'PDF', 'color' => 'red', 'description' => 'Merge, Split, Compress...', 'slug' => 'pdf-tools'],
            ['name' => 'Image Tools', 'icon' => '▧', 'color' => 'teal', 'description' => 'Resize, Compress, Convert...', 'slug' => 'image-tools'],
            ['name' => 'Developer Tools', 'icon' => '</>', 'color' => 'blue', 'description' => 'JSON, HTML, CSS, Base64...', 'slug' => 'developer-tools'],
            ['name' => 'SEO Tools', 'icon' => '⌕', 'color' => 'purple', 'description' => 'Meta, Keyword, Sitemap...', 'slug' => 'seo-tools'],
            ['name' => 'Text Tools', 'icon' => 'T', 'color' => 'teal', 'description' => 'Case Convert, Word Count...', 'slug' => 'text-tools'],
            ['name' => 'Conversion Tools', 'icon' => '⇄', 'color' => 'blue', 'description' => 'Unit, Size, Weight, Temp...', 'slug' => 'converters'],
            ['name' => 'India Utilities', 'icon' => '🇮🇳', 'color' => 'orange', 'description' => 'IFSC, PIN Code, PAN, GST...', 'slug' => 'india-utilities'],
        ];
    @endphp

    <div class="category-grid">
        @foreach($categories as $category)
            <a href="{{ url('/categories/' . $category['slug']) }}"
               class="category-card">

                <span class="category-icon {{ $category['color'] }}">
                    {{ $category['icon'] }}
                </span>

                <span class="category-info">
                    <strong>{{ $category['name'] }}</strong>
                    <small>{{ $category['description'] }}</small>
                </span>

                <span class="category-arrow">›</span>
            </a>
        @endforeach
    </div>

</section>

{{-- POPULAR TOOLS --}}
<section class="home-section container">

    <div class="section-heading">
        <div>
            <h2>🔥 Popular Tools</h2>
            <span class="heading-underline"></span>
        </div>

        <a href="{{ url('/popular-tools') }}">View All Popular Tools →</a>
    </div>

    @php
        $popularTools = [
            ['name' => 'EMI Calculator', 'icon' => '▦', 'color' => 'purple', 'url' => '/all-tools?search=EMI'],
            ['name' => 'GST Calculator', 'icon' => '▤', 'color' => 'orange', 'url' => '/all-tools?search=GST'],
            ['name' => 'Age Calculator', 'icon' => '▣', 'color' => 'blue', 'url' => '/all-tools?search=Age'],
            ['name' => 'PDF Compressor', 'icon' => 'PDF', 'color' => 'pink', 'url' => '/all-tools?search=PDF'],
            ['name' => 'Image Resizer', 'icon' => '▧', 'color' => 'green', 'url' => '/all-tools?search=Image'],
            ['name' => 'IFSC Code Finder', 'icon' => '▥', 'color' => 'blue', 'url' => '/all-tools?search=IFSC'],
            ['name' => 'PIN Code Finder', 'icon' => '●', 'color' => 'pink', 'url' => '/all-tools?search=PIN'],
            ['name' => 'Salary Calculator', 'icon' => '₹', 'color' => 'purple', 'url' => '/all-tools?search=Salary'],
        ];
    @endphp

    <div class="popular-tools-grid">
        @foreach($popularTools as $tool)
            <a href="{{ url($tool['url']) }}" class="popular-tool-card">
                <span class="popular-tool-icon {{ $tool['color'] }}">
                    {{ $tool['icon'] }}
                </span>
                <strong>{{ $tool['name'] }}</strong>
            </a>
        @endforeach
    </div>

</section>

{{-- PROMOTIONAL BANNER --}}
<section class="container">
    <div class="all-tools-banner">

        <div class="banner-illustration">🛠️</div>

        <div class="banner-content">
            <h2>All Essential Tools in One Place</h2>
            <p>
                From daily calculations to file conversions, get everything
                you need for study, work and business — absolutely free!
            </p>
        </div>

        <a href="{{ url('/all-tools') }}" class="banner-button">
            Explore All Tools →
        </a>

    </div>
</section>

{{-- INDIA UTILITIES --}}
<section class="home-section container">

    <div class="section-heading">
        <div>
            <h2>🇮🇳 India Special Utilities</h2>
            <span class="heading-underline"></span>
        </div>

        <a href="{{ url('/categories/india-utilities') }}">View All India Tools →</a>
    </div>

    @php
        $indiaTools = [
            ['name' => 'IFSC Code Finder', 'icon' => '▥', 'color' => 'blue'],
            ['name' => 'PIN Code Finder', 'icon' => '●', 'color' => 'pink'],
            ['name' => 'PAN Photo Resizer', 'icon' => '▤', 'color' => 'blue'],
            ['name' => 'GST Calculator', 'icon' => 'GST', 'color' => 'orange'],
            ['name' => 'Salary Calculator', 'icon' => '₹', 'color' => 'purple'],
            ['name' => 'Income Tax Calculator', 'icon' => '%', 'color' => 'orange'],
            ['name' => 'EPF Calculator', 'icon' => '♟', 'color' => 'purple'],
            ['name' => 'Gratuity Calculator', 'icon' => '✦', 'color' => 'orange'],
        ];
    @endphp

    <div class="india-tools-grid">
        @foreach($indiaTools as $tool)
            <a href="{{ url('/all-tools?search=' . urlencode($tool['name'])) }}"
               class="india-tool-card">

                <span class="india-tool-icon {{ $tool['color'] }}">
                    {{ $tool['icon'] }}
                </span>

                <strong>{{ $tool['name'] }}</strong>
            </a>
        @endforeach
    </div>

</section>

{{-- WHY CHOOSE US --}}
<section class="why-choose-section">
    <div class="container why-choose-container">

        <div class="why-heading">
            <h2>Why Choose<br>Indian Utility Tools?</h2>
            <span></span>
        </div>

        <div class="why-item">
            <span>⚡</span>
            <div>
                <strong>Fast & Reliable</strong>
                <small>Get results instantly</small>
            </div>
        </div>

        <div class="why-item">
            <span>🛡️</span>
            <div>
                <strong>100% Free</strong>
                <small>No hidden charges</small>
            </div>
        </div>

        <div class="why-item">
            <span>🔒</span>
            <div>
                <strong>Secure & Private</strong>
                <small>Your data stays safe</small>
            </div>
        </div>

        <div class="why-item">
            <span>▯</span>
            <div>
                <strong>Mobile Friendly</strong>
                <small>Works on all devices</small>
            </div>
        </div>

    </div>
</section>

{{-- FAQ AND ADVERTISEMENT --}}
<section class="container faq-ad-section">

    <div class="faq-ad-box">
        <div class="ad-square">
            <span class="ad-label">Advertisement</span>
            <div class="adsense-symbol">●</div>
            <strong>Google AdSense</strong>
            <span>(300 × 250)</span>
        </div>
    </div>

    <div class="faq-section">

        <div class="section-heading">
            <div>
                <h2>Frequently Asked Questions</h2>
                <span class="heading-underline"></span>
            </div>
        </div>

        <div class="faq-list">

            <details class="faq-item">
                <summary>Are these tools really free to use?</summary>
                <p>Yes. Our online tools are designed to be free to use without subscription charges.</p>
            </details>

            <details class="faq-item">
                <summary>Do I need to create an account?</summary>
                <p>No account is required for the basic tools available on this platform.</p>
            </details>

            <details class="faq-item">
                <summary>Is my data safe and private?</summary>
                <p>Where tools process files or information locally in your browser, that data stays on your device. Check each tool's instructions for its processing method.</p>
            </details>

            <details class="faq-item">
                <summary>Can I use these tools on my mobile?</summary>
                <p>Yes. The website is designed to work on desktop, tablet and mobile devices.</p>
            </details>

        </div>

    </div>

</section>

@endsection
