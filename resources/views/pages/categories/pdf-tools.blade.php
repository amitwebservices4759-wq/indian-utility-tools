
@extends('layouts.app')

@section('title', 'Free Online PDF Tools - Indian Utility Tools')

@section('description', 'Explore free online PDF tools to merge, split, compress, convert, rotate and manage PDF documents.')

@section('content')

@php
    $pdfTools = [
        [
            'name' => 'Merge PDF',
            'icon' => '📑',
            'description' => 'Combine multiple PDF files into one document.',
            'tag' => 'Popular',
            'url' => route('pdf.merge')
        ],
        [
            'name' => 'Split PDF',
            'icon' => '✂️',
            'description' => 'Split a PDF into separate pages or smaller files.',
            'tag' => 'Popular',
            'url' => route('pdf.split')
        ],
        [
            'name' => 'Compress PDF',
            'icon' => '🗜️',
            'description' => 'Reduce PDF file size for easier sharing and storage.',
            'tag' => 'Popular',
            'url' => route('pdf.compress')
        ],
        [
            'name' => 'PDF to Word',
            'icon' => '📝',
            'description' => 'Convert PDF documents into editable Word files.',
            'tag' => 'Popular',
            'url' => route('pdf.to-word')
        ],
        [
            'name' => 'Word to PDF',
            'icon' => '📄',
            'description' => 'Convert Word documents into PDF format.',
            'tag' => '',
            'url' => route('pdf.word-to-pdf')
        ],
        [
            'name' => 'PDF to JPG',
            'icon' => '🖼️',
            'description' => 'Convert PDF pages into JPG images.',
            'tag' => '',
            'url' => route('pdf.to-jpg')
        ],
        [
            'name' => 'JPG to PDF',
            'icon' => '🌄',
            'description' => 'Convert one or more images into a PDF document.',
            'tag' => '',
            'url' => route('pdf.jpg-to-pdf')
        ],
        [
            'name' => 'Rotate PDF',
            'icon' => '🔄',
            'description' => 'Rotate PDF pages to the correct orientation.',
            'tag' => '',
            'url' => route('pdf.rotate')
        ],
        [
            'name' => 'Protect PDF',
            'icon' => '🔒',
            'description' => 'Add password protection to a PDF document.',
            'tag' => '',
            'url' => route('pdf.protect')
        ],
        [
            'name' => 'Unlock PDF',
            'icon' => '🔓',
            'description' => 'Remove PDF restrictions when you are authorised to do so.',
            'tag' => '',
            'url' => route('pdf.unlock')
        ],
        [
            'name' => 'Add Watermark to PDF',
            'icon' => '💧',
            'description' => 'Add text watermarks to PDF pages.',
            'tag' => '',
            'url' => route('pdf.watermark')
        ],
        [
            'name' => 'Add Page Numbers',
            'icon' => '🔢',
            'description' => 'Insert page numbers into your PDF documents.',
            'tag' => '',
            'url' => route('pdf.page-numbers')
        ],
        [
            'name' => 'Organize PDF',
            'icon' => '📚',
            'description' => 'Reorder, delete and organize PDF pages.',
            'tag' => '',
            'url' => route('pdf.organize')
        ],
        [
            'name' => 'Extract PDF Pages',
            'icon' => '📃',
            'description' => 'Extract selected pages into a separate PDF.',
            'tag' => '',
            'url' => route('pdf.extract-pages')
        ],
        [
            'name' => 'PDF Metadata Viewer',
            'icon' => '🔍',
            'description' => 'View document properties and PDF metadata.',
            'tag' => '',
            'url' => route('pdf.metadata')
        ],
        [
            'name' => 'PDF Repair',
            'icon' => '🛠️',
            'description' => 'Try to recover content from damaged PDF documents.',
            'tag' => '',
            'url' => route('pdf.repair')
        ],
    ];
@endphp

{{-- PDF TOOLS CATEGORY HERO --}}
<section class="category-page-hero">
    <div class="container category-banner-content">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ url('/all-tools') }}">All Tools</a>
            <span>›</span>
            <span>PDF Tools</span>
        </div>

        <div class="category-banner-text">

            <span class="category-hero-label">
                FREE ONLINE PDF TOOLS
            </span>

            <h1>PDF Tools</h1>

            <p>
                Manage your PDF documents with simple online tools.
                Merge, split, compress, convert and organize PDF files.
            </p>

            <div class="category-page-search">
                <span>⌕</span>
                <input
                    type="search"
                    id="pdfToolSearch"
                    placeholder="Search PDF tools..."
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
            <h2>All PDF Tools</h2>
            <p>
                <span id="pdfToolCount">{{ count($pdfTools) }}</span>
                PDF tools available
            </p>
        </div>

        <a href="{{ url('/all-tools') }}">← Explore All Tools</a>
    </div>

    {{-- POPULAR PDF TOOLS --}}
    <div class="calculator-popular-section">
        <h3>🔥 Popular PDF Tools</h3>

        <div class="calculator-popular-grid">
            @foreach(collect($pdfTools)->where('tag', 'Popular') as $tool)
                <a href="{{ $tool['url'] }}" class="calculator-popular-card">

                    <span>{{ $tool['icon'] }}</span>
                    <strong>{{ $tool['name'] }}</strong>
                    <small>Open Tool →</small>

                </a>
            @endforeach
        </div>
    </div>

    {{-- ALL PDF TOOLS --}}
    <div class="calculator-list-heading">
        <h3>Browse All PDF Tools</h3>
        <span>Find the right tool for your PDF documents</span>
    </div>

    <div class="category-calculator-grid" id="pdfToolGrid">

        @foreach($pdfTools as $tool)
            <article
                class="category-calculator-card"
                data-name="{{ strtolower($tool['name']) }}"
                data-description="{{ strtolower($tool['description']) }}">

                <div class="category-calculator-icon">
                    {{ $tool['icon'] }}
                </div>

                <div class="category-calculator-info">

                    <div class="calculator-title-row">
                        <h4>{{ $tool['name'] }}</h4>

                        @if($tool['tag'] === 'Popular')
                            <span class="calculator-popular-tag">Popular</span>
                        @endif
                    </div>

                    <p>{{ $tool['description'] }}</p>

                    <a href="{{ $tool['url'] }}">
                        Open Tool →
                    </a>

                </div>
            </article>
        @endforeach

    </div>

    <div class="calculator-no-results" id="pdfToolNoResults" hidden>
        <span>🔎</span>
        <h3>No PDF tools found</h3>
        <p>Try searching with another tool name.</p>
    </div>

</section>

@endsection

@push('scripts')
<script src="{{ asset('js/pdf-tools-category.js') }}"></script>
@endpush
