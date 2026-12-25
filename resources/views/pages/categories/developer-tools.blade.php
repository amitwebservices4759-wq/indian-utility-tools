
@extends('layouts.app')

@section('title', 'Free Online Developer Tools - Indian Utility Tools')

@section('description', 'Explore free online developer tools to format JSON, encode HTML, minify CSS and JavaScript, generate hashes, test regex and more.')

@section('content')

@php
    $developerTools = [
        [
            'name' => 'JSON Formatter',
            'icon' => '{ }',
            'description' => 'Format, beautify and validate JSON data with readable indentation.',
            'url' => '/json-formatter',
            'popular' => true,
        ],
        [
            'name' => 'HTML Encoder & Decoder',
            'icon' => '</>',
            'description' => 'Encode and decode HTML special characters and entities.',
            'url' => '/html-encoder-decoder',
        ],
        [
            'name' => 'CSS Minifier',
            'icon' => '🎨',
            'description' => 'Minify CSS code by removing comments and unnecessary spaces.',
            'url' => '/css-minifier',
        ],
        [
            'name' => 'JavaScript Minifier',
            'icon' => 'JS',
            'description' => 'Compress JavaScript code to reduce file size.',
            'url' => '/javascript-minifier',
        ],
        [
            'name' => 'JavaScript Beautifier',
            'icon' => '✨',
            'description' => 'Format messy JavaScript code into a clean readable structure.',
            'url' => '/javascript-beautifier',
        ],
        [
            'name' => 'Base64 Encoder & Decoder',
            'icon' => '🔐',
            'description' => 'Encode text into Base64 or decode Base64 into readable text.',
            'url' => '/base64-encoder-decoder',
            'popular' => true,
        ],
        [
            'name' => 'URL Encoder & Decoder',
            'icon' => '🔗',
            'description' => 'Encode and decode URLs and special characters.',
            'url' => '/url-encoder-decoder',
        ],
        [
            'name' => 'HTML Formatter',
            'icon' => '🌐',
            'description' => 'Beautify HTML code with proper indentation and formatting.',
            'url' => '/html-formatter',
        ],
        [
            'name' => 'CSS Formatter',
            'icon' => '🖌️',
            'description' => 'Format and organize CSS code for better readability.',
            'url' => '/css-formatter',
        ],
        [
            'name' => 'SQL Formatter',
            'icon' => '🗄️',
            'description' => 'Format SQL queries with clean indentation and keywords.',
            'url' => '/sql-formatter',
        ],
        [
            'name' => 'UUID Generator',
            'icon' => '🆔',
            'description' => 'Generate unique UUID identifiers for your applications.',
            'url' => '/uuid-generator',
        ],
        [
            'name' => 'Hash Generator',
            'icon' => '#',
            'description' => 'Generate MD5, SHA-1 and SHA-256 hashes from text.',
            'url' => '/hash-generator',
        ],
        [
            'name' => 'Regex Tester',
            'icon' => '.*',
            'description' => 'Test regular expressions against sample text.',
            'url' => '/regex-tester',
        ],
        [
            'name' => 'Color Code Converter',
            'icon' => '🌈',
            'description' => 'Convert HEX, RGB and HSL color values.',
            'url' => '/color-converter',
        ],
        [
            'name' => 'Timestamp Converter',
            'icon' => '⏱️',
            'description' => 'Convert Unix timestamps into readable date and time.',
            'url' => '/timestamp-converter',
        ],
    ];
@endphp

<section class="category-page-hero developer-tools-hero">
    <div class="container category-banner-content">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ url('/all-tools') }}">All Tools</a>
            <span>›</span>
            <span>Developer Tools</span>
        </div>

        <div class="category-banner-text">
            <span class="category-hero-label">FREE ONLINE DEVELOPER TOOLS</span>

            <h1>Developer Tools</h1>

            <p>
                Format, encode, convert and optimize your code with free online
                developer utilities. Simple tools for everyday development tasks.
            </p>

            <div class="category-page-search">
                <span>⌕</span>
                <input
                    type="search"
                    id="developerToolSearch"
                    placeholder="Search developer tools..."
                    autocomplete="off"
                >
            </div>
        </div>
    </div>
</section>

<section class="container category-page-section">

    <div class="category-page-heading">
        <div>
            <h2>All Developer Tools</h2>
            <p>
                <span id="developerToolCount">{{ count($developerTools) }}</span>
                tools available
            </p>
        </div>

        <a href="{{ url('/all-tools') }}">← Explore All Tools</a>
    </div>

    {{-- Popular Tools --}}
    <div class="calculator-popular-section">
        <h3>🔥 Popular Developer Tools</h3>

        <div class="calculator-popular-grid">

            @foreach($developerTools as $tool)
                @if(!empty($tool['popular']))
                    <a href="{{ url($tool['url']) }}" class="calculator-popular-card">
                        <span>{{ $tool['icon'] }}</span>
                        <strong>{{ $tool['name'] }}</strong>
                        <small>Open tool →</small>
                    </a>
                @endif
            @endforeach

        </div>
    </div>

    {{-- All Tools --}}
    <div class="calculator-list-heading">
        <h3>Browse Developer Tools</h3>
        <span>Free online tools</span>
    </div>

    <div class="developer-category-grid" id="developerToolGrid">

        @foreach($developerTools as $tool)
            <a
                href="{{ url($tool['url']) }}"
                class="developer-category-card"
                data-name="{{ strtolower($tool['name']) }}"
                data-description="{{ strtolower($tool['description']) }}"
            >
                <div class="developer-category-icon">
                    {{ $tool['icon'] }}
                </div>

                <div class="developer-category-content">
                    <h3>{{ $tool['name'] }}</h3>
                    <p>{{ $tool['description'] }}</p>
                </div>

                <div class="developer-category-link">
                    Open Tool <span>→</span>
                </div>
            </a>
        @endforeach

    </div>

    {{-- No Results --}}
    <div class="calculator-no-results" id="developerToolNoResults" hidden>
        <span>🔎</span>
        <h3>No developer tools found</h3>
        <p>Try a different search term.</p>
    </div>

</section>

@endsection

@push('scripts')
<script src="{{ asset('js/developer-tools-category.js') }}"></script>
@endpush
