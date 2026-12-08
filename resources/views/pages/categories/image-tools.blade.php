
@extends('layouts.app')

@section('title', 'Free Online Image Tools - Indian Utility Tools')

@section('description', 'Explore free online image tools to resize, compress, convert, crop, rotate and edit images.')

@section('content')

@php
    $imageTools = [
        [
            'name' => 'Image Resizer',
            'icon' => '📐',
            'description' => 'Resize images by custom width, height or percentage.',
            'tag' => 'Popular',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image Compressor',
            'icon' => '🗜️',
            'description' => 'Reduce image file size while maintaining quality.',
            'tag' => 'Popular',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image Converter',
            'icon' => '🔄',
            'description' => 'Convert JPG, PNG and WebP image formats.',
            'tag' => 'Popular',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image Cropper',
            'icon' => '✂️',
            'description' => 'Crop images using custom dimensions and aspect ratios.',
            'tag' => 'Popular',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Rotate Image',
            'icon' => '🔃',
            'description' => 'Rotate and flip images in different directions.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image Watermark',
            'icon' => '💧',
            'description' => 'Add text or logo watermarks to your images.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image to PDF',
            'icon' => '📄',
            'description' => 'Convert multiple images into a single PDF document.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image Filters',
            'icon' => '🎨',
            'description' => 'Apply grayscale, sepia, brightness and contrast effects.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Blur Image',
            'icon' => '🌫️',
            'description' => 'Apply blur effects to your images.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image Metadata Viewer',
            'icon' => '🔍',
            'description' => 'View image dimensions, format, file size and metadata.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Pixelate Image',
            'icon' => '🟪',
            'description' => 'Create pixelated and mosaic effects.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
        [
            'name' => 'Image Collage Maker',
            'icon' => '🖼️',
            'description' => 'Combine multiple images into a beautiful collage.',
            'tag' => '',
            'status' => 'Coming Soon'
        ],
    ];
@endphp

{{-- IMAGE TOOLS CATEGORY HERO --}}
<section class="category-page-hero image-tool-category-page-hero">
    <div class="container category-banner-content">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ url('/all-tools') }}">All Tools</a>
            <span>›</span>
            <span>Image Tools</span>
        </div>

        <div class="category-banner-text">

            <span class="category-hero-label">
                FREE ONLINE IMAGE TOOLS
            </span>

            <h1>Image Tools</h1>

            <p>
                Edit, resize, compress and convert your images
                with simple free online tools.
            </p>

            <div class="category-page-search">
                <span>⌕</span>
                <input
                    type="search"
                    id="imageToolSearch"
                    placeholder="Search image tools..."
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
            <h2>All Image Tools</h2>
            <p>
                <span id="imageToolCount">{{ count($imageTools) }}</span>
                Image tools available
            </p>
        </div>

        <a href="{{ url('/all-tools') }}">← Explore All Tools</a>
    </div>

    {{-- POPULAR IMAGE TOOLS --}}
    <div class="calculator-popular-section">
        <h3>🔥 Popular Image Tools</h3>

        <div class="calculator-popular-grid">

            @foreach(collect($imageTools)->where('tag', 'Popular') as $tool)

                <div class="calculator-popular-card coming-soon-card">

                    <span>{{ $tool['icon'] }}</span>

                    <strong>{{ $tool['name'] }}</strong>

                    <small>Coming Soon</small>

                </div>

            @endforeach

        </div>
    </div>

    {{-- ALL IMAGE TOOLS --}}
    <div class="calculator-list-heading">
        <h3>Browse All Image Tools</h3>
        <span>Find the right tool for your images</span>
    </div>

    <div class="category-calculator-grid" id="imageToolGrid">

        @foreach($imageTools as $tool)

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
                            <span class="calculator-popular-tag">
                                Popular
                            </span>
                        @endif

                    </div>

                    <p>{{ $tool['description'] }}</p>

                    <span class="image-tool-status">
                        {{ $tool['status'] }}
                    </span>

                </div>

            </article>

        @endforeach

    </div>

    {{-- NO SEARCH RESULTS --}}
    <div class="calculator-no-results" id="imageToolNoResults" hidden>

        <span>🔎</span>

        <h3>No Image tools found</h3>

        <p>Try searching with another tool name.</p>

    </div>

</section>

@endsection

@push('scripts')
<script src="{{ asset('js/image-tools-category.js') }}"></script>
@endpush
